<?php

use App\Http\Controllers\InstagramController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\EditorialController;
use App\Http\Controllers\FacebookPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');



// ==== Verify User Route Start
// ==== Add Instragram Account
Route::middleware(['auth', 'verified'])->group(function () {
    // User Dashboard Route
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    // Active last account - user select last time
    Route::post('/set-active-account', function (\Illuminate\Http\Request $request) {
        session([
            'active_account_id' => $request->account_id,
            'active_account_type' => $request->account_type,
        ]);

        return response()->json(['success' => true]);
    })->name('set.active.account');

    Route::post('/editorial/generate', [EditorialController::class, 'generate'])
    ->name('editorial.generate');

    // Instagram OAuth routes
    Route::get('instagram/connect', [InstagramController::class, 'redirectToInstagram'])->name('instagram.connect');
    Route::get('instagram/callback', [InstagramController::class, 'handleCallback'])->name('instagram.callback');
    Route::post('instagram/disconnect', [InstagramController::class, 'disconnect'])->name('instagram.disconnect');

    // Facebook Page Add
    Route::get('/facebook/pages/connect', [FacebookPageController::class, 'redirect'])
        ->name('facebook.pages.connect');

    Route::get('/facebook/pages/callback', [FacebookPageController::class, 'callback'])
        ->name('facebook.pages.callback');

    Route::post('/facebook/pages/select', [FacebookPageController::class, 'selectPages'])
        ->name('facebook.pages.select');
});




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
