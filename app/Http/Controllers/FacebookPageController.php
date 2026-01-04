<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\FacebookPage;

class FacebookPageController extends Controller
{
    /* =====================================================
       STEP 1: Redirect to Facebook OAuth
    ===================================================== */
    public function redirect(Request $request)
    {
        $clientId = config('services.facebook.client_id');
        $redirectUri = config('services.facebook.redirect');

        if (!$clientId || !$redirectUri) {
            abort(500, 'Facebook OAuth is not configured.');
        }

        $state = Str::random(40);
        $request->session()->put('fb_state', $state);

        $scope = implode(',', [
            'public_profile',
            'pages_show_list',
            'pages_read_engagement',
        ]);

        $url = 'https://www.facebook.com/v24.0/dialog/oauth'
            . '?client_id=' . urlencode($clientId)
            . '&redirect_uri=' . urlencode($redirectUri)
            . '&state=' . urlencode($state)
            . '&scope=' . urlencode($scope);

        return redirect()->away($url);
    }

    /* =====================================================
       STEP 2: OAuth Callback (ALL LOGIC HERE)
    ===================================================== */
    public function callback(Request $request)
    {
        /* ---------- Validate OAuth state ---------- */
        if ($request->state !== session()->pull('fb_state')) {
            return redirect('/dashboard')
                ->with('error', 'Invalid OAuth state. Please try again.');
        }

        if (!$request->code) {
            return redirect('/dashboard')
                ->with('error', 'Facebook authorization failed. No authorization code received.');
        }

        /* ---------- Exchange code → access token ---------- */
        $tokenResponse = Http::asForm()->post(
            'https://graph.facebook.com/v24.0/oauth/access_token',
            [
                'client_id'     => config('services.facebook.client_id'),
                'client_secret' => config('services.facebook.client_secret'),
                'redirect_uri'  => config('services.facebook.redirect'),
                'code'          => $request->code,
            ]
        );

        if ($tokenResponse->failed()) {
            return redirect('/dashboard')
                ->with('error', 'Failed to exchange authorization code for Facebook access token.');
        }

        $accessToken = $tokenResponse->json()['access_token'] ?? null;

        if (!$accessToken) {
            return redirect('/dashboard')
                ->with('error', 'Failed to obtain Facebook access token.');
        }

        /* ---------- Fetch Pages where user is ADMIN ---------- */
        $pagesResponse = Http::get(
            'https://graph.facebook.com/v24.0/me/accounts',
            [
                'access_token' => $accessToken,
                'fields' => 'id,name,access_token,category,picture{url}',
            ]
        );

        if ($pagesResponse->failed()) {
            return redirect('/dashboard')->with(
                'error',
                'Unable to fetch Facebook Pages. Please verify your Page role permissions.'
            );
        }

        $pages = $pagesResponse->json()['data'] ?? [];

        /* ---------- IMPORTANT: Facebook rule handling ---------- */
        if (empty($pages)) {
            return redirect('/dashboard')->with(
                'error',
                'Facebook did not return any Pages. You must be an ADMIN of the Page. '
                . 'Editor, Analyst, or other roles are not supported by Facebook API.'
            );
        }

        /* =====================================================
           AUTO STORE LOGIC (NO UI, NO POPUP)
        ===================================================== */

        // Deactivate all existing pages for this user first
        FacebookPage::where('user_id', auth()->id())
            ->update(['is_active' => false]);

        // Store ONLY pages returned by Facebook (ADMIN pages)
        foreach ($pages as $page) {
            FacebookPage::updateOrCreate(
                [
                    'page_id' => $page['id'],
                ],
                [
                    'user_id'           => auth()->id(),
                    'page_name'         => $page['name'],
                    'page_access_token' => $page['access_token'],
                    'category'          => $page['category'] ?? null,
                    'profile_image_url' => $page['picture']['data']['url'] ?? null,
                    'is_active'         => true, // all returned pages are active
                    'raw_response'      => $page,
                ]
            );
        }

        /* ---------- Success messages ---------- */
        if (count($pages) === 1) {
            return redirect('/dashboard')
                ->with('success', 'Facebook Page connected successfully.');
        }

        return redirect('/dashboard')
            ->with('success', count($pages) . ' Facebook Pages connected successfully.');
    }
}
