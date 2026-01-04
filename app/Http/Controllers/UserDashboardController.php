<?php

namespace App\Http\Controllers;

use App\Models\InstagramAccount;
use App\Models\FacebookPage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    // Dashboard view
    public function index()
    {
        $instagramAccounts = InstagramAccount::where('user_id', Auth::id())->get();
        $facebookPages = FacebookPage::where('user_id', Auth::id())->get();

        // 🔥 READ FROM SESSION
        $activeAccountId = session('active_account_id');
        $activeAccountType = session('active_account_type');

        // 🔁 Fallback: first available account
        if (!$activeAccountId) {
            if ($instagramAccounts->isNotEmpty()) {
                $activeAccountId = $instagramAccounts->first()->id;
                $activeAccountType = 'instagram';
            } elseif ($facebookPages->isNotEmpty()) {
                $activeAccountId = $facebookPages->first()->id;
                $activeAccountType = 'facebook';
            }

            // Save fallback to session
            session([
                'active_account_id' => $activeAccountId,
                'active_account_type' => $activeAccountType,
            ]);
        }

        return view('dashboard', compact(
            'instagramAccounts',
            'facebookPages',
            'activeAccountId',
            'activeAccountType'
        ));
    }

    // Select Last Account active
    public function setActiveAccount(Request $request)
    {
        session(['active_instagram_account_id' => $request->account_id]);

        return response()->json(['status' => 'success']);
    }
}
