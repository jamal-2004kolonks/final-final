<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\BeneficiaryController;
use App\Http\Controllers\Admin\AidRecordController;
use App\Http\Controllers\Admin\NotificationsController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Donor\DonorController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckRole;

// dd(bcrypt(111111111));

Route::get('/', function () {
    return view('front.index');
})->name('home');


Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware(['auth', 'check.role:admin'])->group(function ()  {
        Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::resource('benefictiary', BeneficiaryController::class);
        Route::resource('aid-record', AidRecordController::class);
        Route::resource('reports', ReportsController::class);
        Route::get('activities', [ActivityController::class, 'index'])->name('activities.index');

        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('notifications', [NotificationsController::class, 'index'])->name('notifications.index');
        Route::post('notifications/markAllRead', [NotificationsController::class, 'markAllRead'])->name('notifications.markAllRead');

        Route::get('aid-requests', [\App\Http\Controllers\Admin\AidRequestController::class, 'index'])->name('aid-requests.index');
        Route::patch('aid-requests/{id}/status', [\App\Http\Controllers\Admin\AidRequestController::class, 'updateStatus'])->name('aid-requests.update-status');
    });
});

Route::prefix('donor')->name('donor.')->group(function () {

    Route::middleware(['auth', 'check.role:donor'])->group(function () {
        Route::get('dashboard', [DonorController::class, 'index'])->name('dashboard');
        Route::get('donations/create', [DonorController::class, 'create'])->name('donations.create');
        Route::post('donations', [DonorController::class, 'store'])->name('donations.store');
    });
});


Route::middleware(['auth', 'check.role:user'])->name('user.')->group(function () {
    Route::get('dashboard', [UserController::class, 'index'])->name('dashboard');
    Route::get('profile', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::post('profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('requests/create', [UserController::class, 'createRequest'])->name('requests.create');
    Route::post('requests', [UserController::class, 'storeRequest'])->name('requests.store');
});


require __DIR__.'/auth.php';
