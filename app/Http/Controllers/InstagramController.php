<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\InstagramAccount;

class InstagramController extends Controller
{
    public function redirectToInstagram(Request $request)
    {
        $clientId = config('services.instagram.client_id');
        $redirect = config('services.instagram.redirect');

        if (!$clientId || !$redirect) {
            abort(500, 'Instagram OAuth is not configured.');
        }

        $state = Str::random(40);
        $request->session()->put('instagram_oauth_state', $state);

        $scope = implode(',', [
            'instagram_basic',
            'pages_show_list',
        ]);

        $url = 'https://www.facebook.com/v24.0/dialog/oauth?client_id=' . urlencode($clientId)
            . '&redirect_uri=' . urlencode($redirect)
            . '&state=' . urlencode($state)
            . '&scope=' . urlencode($scope);

        return redirect()->away($url);
    }

    public function handleCallback(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('dashboard')->with('error', 'Not authenticated');
        }

        $state = $request->input('state');
        if ($state !== $request->session()->pull('instagram_oauth_state')) {
            return redirect()->route('dashboard')->with('error', 'Invalid OAuth state');
        }

        $code = $request->input('code');
        if (!$code) {
            return redirect()->route('dashboard')->with('error', 'No authorization code returned');
        }

        try {
            $tokenResp = Http::asForm()->post('https://graph.facebook.com/v24.0/oauth/access_token', [
                'client_id' => config('services.instagram.client_id'),
                'client_secret' => config('services.instagram.client_secret'),
                'redirect_uri' => config('services.instagram.redirect'),
                'code' => $code,
            ]);

            if ($tokenResp->failed()) {
                return redirect()->route('dashboard')->with('error', 'Failed to exchange code for access token');
            }

            $tokenData = $tokenResp->json();
            $accessToken = $tokenData['access_token'] ?? null;

           if ($accessToken) {
                $account = $this->connectMetaAccount($user, $accessToken, $code);
            } else {
                return redirect()->route('dashboard')->with('error', 'No access token received');
            }

            return redirect()->route('dashboard')->with('success', 'Instagram account connected');
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Connection failed: ' . $e->getMessage());
        }
    }

    public function connectMetaAccount($user, $accessToken, $code)
    {
        $raw = [];

        $pageId = null;
        $instagramUserId = null;
        $accountName = null;
        $username = null;
        $profileImage = null;
        $accountType = 'FACEBOOK';

      
        $pagesResp = Http::get('https://graph.facebook.com/v24.0/me/accounts', [
            'access_token' => $accessToken,
            'fields' => 'id,name,instagram_business_account',
        ]);

        if ($pagesResp->ok()) {
            $pages = $pagesResp->json();
            $raw['pages'] = $pages;


            foreach ($pages['data'] ?? [] as $page) {
                if (!empty($page['instagram_business_account']['id'])) {
                    $pageId = $page['id'];
                    $instagramUserId = $page['instagram_business_account']['id'];
                    $accountName = $page['name'];
                    $accountType = 'INSTAGRAM';
                    break;
                }
            }
        }

        if ($instagramUserId) {
            $instaResp = Http::get("https://graph.facebook.com/v24.0/{$instagramUserId}", [
                'access_token' => $accessToken,
                'fields' => 'id,username,name,profile_picture_url,account_type',
            ]);

            if ($instaResp->ok()) {
                $insta = $instaResp->json();
                $raw['instagram'] = $insta;

                $username = $insta['username'] ?? null;
                $profileImage = $insta['profile_picture_url'] ?? null;
                $accountType = $insta['account_type'] ?? 'INSTAGRAM';
            }
        }

        if (!$profileImage || !$username) {
            $fbResp = Http::get('https://graph.facebook.com/v24.0/me', [
                'access_token' => $accessToken,
                'fields' => 'id,name,picture.type(large)',
            ]);

            if (!$fbResp->ok()) {
                throw new \Exception('Failed to fetch Facebook profile');
            }

            $fb = $fbResp->json();
            $raw['facebook'] = $fb;

            $username = $fb['name'] ?? null;
            $profileImage = $fb['picture']['data']['url'] ?? null;
            $accountName = $fb['name'] ?? $accountName;
            $accountType = 'FACEBOOK';

        }

        $metaUserId = $instagramUserId ?? $fb['id'];

        // Check if this Meta account is already connected to another user
        $existingAccount = InstagramAccount::where('meta_user_id', $metaUserId)
            ->where('user_id', '!=', $user->id)
            ->first();

        if ($existingAccount) {
            throw new \Exception('This Meta account is already connected to another user');
        }

       
        $account = InstagramAccount::updateOrCreate(
            [
                'user_id' => $user->id,
                'meta_user_id' => $metaUserId,
            ],
            [
                'access_token' => $accessToken,
                'authorization_code' => $code,
                'page_id' => $pageId,
                'account_name' => $accountName,
                'profile_image_url' => $profileImage,
                'username' => $username,
                'account_type' => $accountType,
                'raw_response' => $raw,
            ]
        );

        return $account;
    }

    public function disconnect(Request $request)
    {
        $user = $request->user();

        $account = InstagramAccount::where('user_id', $user->id)->first();

        if ($account) {
            $account->delete();
            return redirect()->route('dashboard')->with('success', 'Instagram account disconnected');
        }

        return redirect()->route('dashboard')->with('error', 'No Instagram account found');
    }
}
