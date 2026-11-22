<?php

use App\Enums\Permission;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\AttendeeImportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsurePasswordIsChanged;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::middleware(EnsurePasswordIsChanged::class)->group(function () {
        Route::inertia('dashboard', 'Dashboard')->name('dashboard');

        Route::get('attendees', [AttendeeController::class, 'index'])
            ->name('attendees.index')
            ->middleware('can:'.Permission::ViewAttendees->value);
        Route::post('attendees/import', [AttendeeImportController::class, 'store'])
            ->name('attendees.import')
            ->middleware('can:'.Permission::ImportAttendees->value);
        Route::resource('attendees', AttendeeController::class)
            ->only(['store', 'update'])
            ->middleware('can:'.Permission::EditAttendees->value);
        Route::resource('attendees', AttendeeController::class)
            ->only(['destroy'])
            ->middleware('can:'.Permission::DeleteAttendees->value);

        Route::middleware('can:'.Permission::CheckIn->value)->group(function () {
            Route::get('check-in', [CheckInController::class, 'index'])->name('check-in.index');
            Route::post('attendees/{attendee}/check-in', [CheckInController::class, 'store'])->name('check-in.store');
            Route::delete('attendees/{attendee}/check-in', [CheckInController::class, 'destroy'])->name('check-in.destroy');
            Route::post('check-in/walk-ins', [CheckInController::class, 'storeWalkIn'])
                ->name('check-in.walk-ins.store')
                ->middleware('can:'.Permission::EditAttendees->value);
        });

        Route::resource('users', UserController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->middleware('can:'.Permission::ManageUsers->value);
    });
});
