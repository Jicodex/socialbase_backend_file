<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\InstagramAccount;
use App\Models\FacebookPage;

class EditorialController extends Controller
{
    /* =========================
       GENERATE EDITORIAL
    ========================== */
    public function generate(Request $request)
    {
        $type = $request->input('editorial_type', 'post_list');

        $accountId   = session('active_account_id');
        $accountType = session('active_account_type');

        if (!$accountId || !$accountType) {
            return response()->json(['error' => 'No active account selected.']);
        }

        /* =========================
           Fetch LAST 5 posts
        ========================== */
        if ($accountType === 'instagram') {
            $account = InstagramAccount::where('id', $accountId)
                ->where('user_id', auth()->id())
                ->first();

            if (!$account) {
                return response()->json(['error' => 'Instagram account not found.']);
            }

            $contentText = $this->fetchLastInstagramPosts($account);
        } else {
            $page = FacebookPage::where('id', $accountId)
                ->where('user_id', auth()->id())
                ->first();

            if (!$page) {
                return response()->json(['error' => 'Facebook page not found.']);
            }

            $contentText = $this->fetchLastFacebookPosts($page);
        }

        if (!$contentText) {
            return response()->json(['error' => 'No posts found to analyze.']);
        }

        /* =========================
           Build GPT prompt
        ========================== */
        $prompt = $this->buildPrompt($type, $contentText);

        /* =========================
           Call ChatGPT
        ========================== */
        $response = Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.6,
            ]);

        if ($response->failed()) {
            return response()->json(['error' => 'AI request failed.']);
        }

        $raw = $response->json('choices.0.message.content');

        /* =========================
           CLEAN + PARSE JSON
        ========================== */
        $clean = trim($raw);
        $clean = preg_replace('/```(json)?/i', '', $clean);

        $start = strpos($clean, '[');
        $end   = strrpos($clean, ']');

        if ($start === false || $end === false) {
            return response()->json(['error' => 'Invalid AI response format.']);
        }

        $json = substr($clean, $start, $end - $start + 1);
        $rows = json_decode($json, true);

        if (!is_array($rows)) {
            return response()->json(['error' => 'Failed to parse AI response.']);
        }

        return response()->json(['rows' => $rows]);
    }

    /* =========================
       INSTAGRAM: LAST 5 POSTS
    ========================== */
    private function fetchLastInstagramPosts(InstagramAccount $account): string
    {
        $response = Http::get(
            "https://graph.facebook.com/v24.0/{$account->meta_user_id}/media",
            [
                'access_token' => $account->access_token,
                'fields' => 'caption',
                'limit' => 5
            ]
        );

        if ($response->failed()) {
            return '';
        }

        $texts = collect($response->json('data', []))
            ->pluck('caption')
            ->filter()
            ->implode("\n\n");

        return $texts;
    }

    /* =========================
       FACEBOOK: LAST 5 POSTS
    ========================== */
    private function fetchLastFacebookPosts(FacebookPage $page): string
    {
        $response = Http::get(
            "https://graph.facebook.com/v24.0/{$page->page_id}/posts",
            [
                'access_token' => $page->page_access_token,
                'fields' => 'message',
                'limit' => 5
            ]
        );

        if ($response->failed()) {
            return '';
        }

        $texts = collect($response->json('data', []))
            ->pluck('message')
            ->filter()
            ->implode("\n\n");

        return $texts;
    }

    /* =========================
       GPT PROMPT
    ========================== */
    private function buildPrompt(string $type, string $content): string
    {
        return <<<PROMPT
Analyze the following social media posts.

Editorial type: {$type}

RULES:
- Detect the language automatically
- Respond in the SAME language
- Return ONLY valid JSON array
- No markdown
- No explanations

JSON format:
[
  {
    "date": "YYYY-MM-DD",
    "trend": "Short trend summary",
    "hashtags": "#tag1 #tag2 #tag3"
  }
]

Posts (last 5):
{$content}
PROMPT;
    }
}
