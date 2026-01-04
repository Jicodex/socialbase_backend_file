<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenAIService
{
    public function analyze(array $posts): array
    {
        $prompt = "
You are a social media content analyst.

Below are posts from a social media account.
Tasks:
1. Automatically detect the language of the content.
2. Respond ONLY in the same language.
3. Analyze the content strategy.
4. Suggest 5 future content ideas.

IMPORTANT:
- Return ONLY a valid JSON array
- No markdown
- No explanation text

Posts:
" . json_encode($posts, JSON_UNESCAPED_UNICODE);

        $response = Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'You detect language automatically.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.3,
            ]);

        if ($response->failed()) {
            throw new \Exception($response->body());
        }

        $content = trim($response->json()['choices'][0]['message']['content'] ?? '');

        // 🔥 Clean accidental markdown
        $content = preg_replace('/^```json|```$/m', '', $content);
        $content = trim($content);

        $decoded = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('GPT returned invalid JSON: ' . $content);
        }

        return $decoded;
    }
}


