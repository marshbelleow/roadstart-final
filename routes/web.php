<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\{
    WebAuthController,
    BookingController,
    SchoolPriceController,
    AdminDashboardController
};

// ======================================================
// ROOT REDIRECT
// ======================================================
Route::get('/', fn() => redirect()->route('login'));

// ======================================================
// AUTHENTICATION ROUTES
// ======================================================
Route::controller(WebAuthController::class)->group(function () {
    Route::view('/register', 'auth.register')->name('register.view');
    Route::view('/login', 'auth.login')->name('login.view');

    Route::post('/register', 'register')->name('register');
    Route::post('/login', 'login')->name('login');
    Route::post('/logout', 'logout')->name('logout');
});

// ======================================================
// EMAIL VERIFICATION
// ======================================================
Route::middleware('auth')->group(function () {
    Route::view('/email/verify', 'auth.verify-email')->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/login')->with('success', 'Email verified successfully!');
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware('throttle:6,1')->name('verification.send');
});

// ======================================================
// PASSWORD RESET SYSTEM
// ======================================================

// Forgot Password
Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    $status = Password::sendResetLink($request->only('email'));
    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', fn($token) => view('auth.reset-password', ['token' => $token]))
    ->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill(['password' => Hash::make($password)])->save();
            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->name('password.update');

// ======================================================
// ADMIN DASHBOARD
// ======================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/user-management', [AdminDashboardController::class, 'userManagement'])->name('user-management');

    // ✅ Add here
    Route::get('/users/{id}', [AdminDashboardController::class, 'viewUser'])->name('user.view');
Route::delete('/users/{id}', [AdminDashboardController::class, 'deleteUser'])->name('user.delete');



    // Booking Management
    Route::get('/booking-management', [AdminDashboardController::class, 'bookingManagement'])->name('booking-management');
    Route::get('/bookings/{id}/details', [BookingController::class, 'getDetails'])->name('booking.details');

    // ✅ Add this missing route
    Route::patch('/bookings/{id}/update-status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    
    // KPIs (AJAX)
    Route::get('/booking-kpis', [AdminDashboardController::class, 'getBookingKPIs'])->name('booking-kpis');

    // ======================================================
    // SCHOOL PRICE ROUTES
    // ======================================================
    
    // This is the main route for displaying the page and handling tab clicks
    Route::get('/school-prices/{school?}', [SchoolPriceController::class, 'showPrices'])
           ->name('school-prices');
    Route::post('/update-price', [App\Http\Controllers\SchoolPriceController::class, 'updatePrice'])
            ->name('update-school-price');

    // ==== ADMIN NOTIFICATIONS ====
    Route::middleware('auth')->group(function () {
    Route::get('/notifications/data', [NotificationController::class, 'getNotifications']);
}); 
    Route::get('/notifications/count', [NotificationController::class, 'getUnreadCount'])->name('notifications.count');
    Route::post('/notifications/clear', [NotificationController::class, 'clearAdminNotifications'])->name('notifications.clear');
    Route::post('/notifications/mark-read/{id}', [NotificationController::class, 'ajaxMarkAsRead'])
    ->name('notifications.markRead');

    Route::delete('/notifications/delete/{id}', [AdminDashboardController::class, 'deleteNotification'])->name('notifications.delete');

    Route::middleware('auth')->get('/notifications/data', [NotificationController::class, 'getUserNotifications'])
    ->name('notifications.data');
});

// ======================================================
// USER DASHBOARD
// ======================================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/user/home', 'user.home')->name('user.home');
});

// ======================================================
// BOOKING STEPS (Frontend Navigation)
// ======================================================
Route::prefix('booking')->group(function () {
    Route::view('/step-1', 'user.booking-step1')->name('booking-step1');
    Route::view('/step-2', 'user.booking-step2')->name('booking-step2');
    Route::view('/step-3', 'user.booking-step3')->name('booking-step3');
    Route::view('/step-4', 'user.booking-step4')->name('booking-step4');
    Route::view('/step-5', 'user.booking-step5')->name('booking-step5');
    Route::view('/step-6', 'user.booking-step6')->name('booking-step6');
    Route::view('/success', 'user.booking-success')->name('booking-success');
});

// ======================================================
// PRICING, NOTIFICATIONS & HISTORY
// ======================================================
Route::get('/pricing', fn() => view('user.pricing'))->name('pricing');
Route::get('/school-prices', [SchoolPriceController::class, 'getPrices']);
Route::get('/school-prices/{school}', [SchoolPriceController::class, 'show']);
Route::get('/api/school-prices/{schoolName}', function($schoolName) {
    return App\Models\SchoolPrice::where('school_name', $schoolName)->first();
});

// ==== USER NOTIFICATIONS ====
Route::get('/notifications', [NotificationController::class, 'userIndex'])->name('notifications');
Route::post('/notifications/read/{id}', [NotificationController::class, 'markUserAsRead'])->name('notifications.read');
Route::post('/notifications/clear', [NotificationController::class, 'clearUserNotifications'])->name('notifications.clear');
Route::patch('/notifications/{id}/read', [NotificationController::class, 'ajaxMarkAsRead'])->name('notifications.ajaxRead');
Route::delete('/notifications/{id}', [NotificationController::class, 'ajaxDelete'])->name('notifications.ajaxDelete');
// ✅ ADD THIS HERE
Route::middleware('auth')->get('/notifications/data', [NotificationController::class, 'getNotifications'])
    ->name('notifications.data');


// ======================================================
// BOOKING FUNCTIONALITY (Requires Auth)
// ======================================================
Route::middleware(['auth'])->group(function () {
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/history', [BookingController::class, 'history'])->name('history');
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('booking.delete');
    Route::patch('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
});
