<?php

use App\Http\Controllers\Admin\InvitationManagementController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvitationController::class, 'show'])->name('invitation.show');
Route::post('/wishes', [InvitationController::class, 'storeWish'])->name('invitation.wishes.store');
Route::get('/calendar.ics', [InvitationController::class, 'downloadCalendar'])->name('invitation.calendar');

Route::prefix('admin')->name('admin.invitation.')->group(function () {
    Route::get('/', [InvitationManagementController::class, 'index'])->name('index');
    Route::put('/', [InvitationManagementController::class, 'update'])->name('update');
    Route::delete('/media/{slot}', [InvitationManagementController::class, 'resetMedia'])->name('media.reset');
    Route::delete('/wishes/{wish}', [InvitationManagementController::class, 'destroyWish'])->name('wishes.destroy');
});
