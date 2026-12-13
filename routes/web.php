<?php

use App\Http\Controllers\ConcertSettingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestbookController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Company Landing Page (hoomansdigital.com)
|--------------------------------------------------------------------------
*/
Route::view('/', 'home')->name('home');

/*
|--------------------------------------------------------------------------
| Public Musical Concert Invitation Routes (HAMDA — Harmonious Academy)
|--------------------------------------------------------------------------
*/
Route::get('/HAMDA', [InvitationController::class, 'general'])->name('invitation.general');
Route::get('/HAMDA/print', [InvitationController::class, 'printCard'])->name('invitation.hamda.print');
Route::post('/HAMDA/wish', [InvitationController::class, 'generalWish'])->name('invitation.general.wish');
Route::get('/HAMDA/{slug}/print', [InvitationController::class, 'printCard'])->name('invitation.guest.print');
Route::post('/HAMDA/{slug}/rsvp', [InvitationController::class, 'rsvp'])->name('invitation.rsvp');
Route::post('/HAMDA/{slug}/wish', [InvitationController::class, 'wish'])->name('invitation.wish');
Route::get('/HAMDA/{slug}', [InvitationController::class, 'show'])->name('invitation.show');

// Case-insensitive /hamda convenience aliases
Route::get('/hamda', [InvitationController::class, 'general']);
Route::get('/hamda/print', [InvitationController::class, 'printCard']);
Route::post('/hamda/wish', [InvitationController::class, 'generalWish']);
Route::get('/hamda/{slug}/print', [InvitationController::class, 'printCard']);
Route::post('/hamda/{slug}/rsvp', [InvitationController::class, 'rsvp']);
Route::post('/hamda/{slug}/wish', [InvitationController::class, 'wish']);
Route::get('/hamda/{slug}', [InvitationController::class, 'show']);

// Admin Preview, Print Card & Legacy /invite Backward Compatibility
Route::get('/preview', [InvitationController::class, 'preview'])->name('invitation.preview');
Route::get('/print/card', [InvitationController::class, 'printCard'])->name('invitation.print');
Route::redirect('/invite', '/HAMDA');
Route::get('/invite/{slug}/print', [InvitationController::class, 'printCard']);
Route::post('/invite/{slug}/rsvp', [InvitationController::class, 'rsvp']);
Route::post('/invite/{slug}/wish', [InvitationController::class, 'wish']);
Route::get('/invite/{slug}', [InvitationController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Authenticated Academy Admin Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::delete('/wishes/{wish}', [DashboardController::class, 'destroyWish'])->name('wishes.destroy');

    // Guest & Invitee Management
    Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
    Route::get('/guests/export', [GuestController::class, 'export'])->name('guests.export');
    Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::post('/guests/bulk', [GuestController::class, 'bulkStore'])->name('guests.bulk');
    Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');

    // Guestbook & Private Feedbacks
    Route::get('/guestbook', [GuestbookController::class, 'index'])->name('guestbook.index');
    Route::get('/guestbook/export', [GuestbookController::class, 'export'])->name('guestbook.export');
    Route::delete('/guestbook/{wish}', [GuestbookController::class, 'destroy'])->name('guestbook.destroy');

    // Concert Settings & Music Upload
    Route::get('/settings', [ConcertSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [ConcertSettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/music', [ConcertSettingController::class, 'uploadMusic'])->name('settings.music.upload');
    Route::delete('/settings/music', [ConcertSettingController::class, 'resetMusic'])->name('settings.music.reset');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
