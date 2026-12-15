<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\InvitationManagementController;
use App\Http\Controllers\Admin\LoveStoryPhotoController;
use App\Http\Controllers\InvitationController;
use App\Http\Middleware\EnsureAdminAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvitationController::class, 'show'])->name('invitation.show');
Route::post('/wishes', [InvitationController::class, 'storeWish'])->name('invitation.wishes.store');
Route::get('/calendar.ics', [InvitationController::class, 'downloadCalendar'])->name('invitation.calendar');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('admin.login.store');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(EnsureAdminAuthenticated::class)
        ->name('admin.invitation.')
        ->group(function () {
            Route::get('/', [InvitationManagementController::class, 'index'])->name('index');
            Route::put('/', [InvitationManagementController::class, 'update'])->name('update');
            Route::delete('/media/{slot}', [InvitationManagementController::class, 'resetMedia'])->name('media.reset');
            Route::post('/love-story/photos', [LoveStoryPhotoController::class, 'store'])->name('love-story.photos.store');
            Route::patch('/love-story/photos/{photoId}', [LoveStoryPhotoController::class, 'update'])->name('love-story.photos.update');
            Route::delete('/love-story/photos/{photoId}', [LoveStoryPhotoController::class, 'destroy'])->name('love-story.photos.destroy');
            Route::get('/guests/template', [InvitationManagementController::class, 'downloadGuestTemplate'])->name('guests.template');
            Route::post('/guests/import', [InvitationManagementController::class, 'importGuests'])->name('guests.import');
            Route::put('/guests/whatsapp-template', [InvitationManagementController::class, 'updateWhatsAppTemplate'])->name('guests.whatsapp-template');
            Route::post('/guests', [InvitationManagementController::class, 'storeGuests'])->name('guests.store');
            Route::patch('/guests/{guest}/toggle-sent', [InvitationManagementController::class, 'toggleGuestSent'])->name('guests.toggle-sent');
            Route::delete('/guests/{guest}', [InvitationManagementController::class, 'destroyGuest'])->name('guests.destroy');
            Route::delete('/wishes/{wish}', [InvitationManagementController::class, 'destroyWish'])->name('wishes.destroy');
        });
});
