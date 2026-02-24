<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\FitnessProfileController;
use App\Http\Controllers\ProfileController;





Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('login', function(){
    return view('login');
})->name('login');

Route::get('dashboard', function(){
    return view('dashboard');
})->name('dashboard');

Route::get('register', function () {
    try {
        $roles = \Spatie\Permission\Models\Role::where('name', '!=', 'admin')->get();
        return view('register', compact('roles'));
    } catch (\Exception $e) {
        // Fallback if roles table doesn't exist yet
        $roles = collect();
        return view('register', compact('roles'));
    }
})->name('register.form');

Route::post('register', RegisterController::class)->name('register.store');
Route::post('login', LoginController::class)->name('login.attempt');

Route::post('logout', function(){
    Auth::logout();
    Session()->invalidate();
    Session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::get('/trainings/{trainingId}/book', [BookingController::class, 'showBookingCalendar'])->name('trainings.book');
Route::middleware(['auth'])->group(function () {
    Route::resource("users", UserController::class);
    Route::resource("trainings", TrainingController::class);    
});


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/pending', [AdminController::class, 'showPending'])->name('admin.pending');
    
    Route::post('/admin/approve/{user}', [AdminController::class, 'approve'])->name('admin.approve');
    
    Route::post('/admin/reject/{user}', [AdminController::class, 'reject'])->name('admin.reject');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create/{trainer}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    
    // Route::post('/bookings/{id}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    // Route::post('/bookings/{id}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
    // Route::get('/trainer/bookings', [BookingController::class, 'pending'])->name('bookings.pending');
    // Route::post('/bookings/{id}/complete', [BookingController::class, 'complete'])->name('bookings.complete');

});

Route::get('/trainer/bookings/pending', [BookingController::class, 'pendingBookings'])
    ->name('bookings.pending')
    ->middleware('auth');
Route::get('/trainer/user/{user}/reviews', [App\Http\Controllers\ReviewController::class, 'showUserReviews'])
    ->name('trainer.user.reviews');


// routes/web.php
Route::middleware(['auth'])->group(function () {
    // Trainer availability
    Route::get('/trainer/availability', [BookingController::class, 'availability'])->name('availability');
    Route::get('/trainer/availability/manage/{date}', [BookingController::class, 'manageDay'])->name('availability.manage');
    Route::post('/trainer/availability/slot', [BookingController::class, 'addSlot'])->name('availability.slot.add');
    Route::post('/trainer/availability/unavailable', [BookingController::class, 'markDayUnavailable'])->name('availability.day.unavailable');
    Route::post('/trainer/availability/clear', [BookingController::class, 'clearDay'])->name('availability.day.clear');
    Route::delete('/trainer/availability/slot/{id}', [BookingController::class, 'deleteSlot'])->name('availability.slot.delete');
    Route::get('/bookings/{trainerId}/slots/{date}', [BookingController::class, 'viewDaySlots'])->name('bookings.view-slots');
    Route::post('/bookings/slot', [BookingController::class, 'bookSlot'])->name('bookings.slot.book');
    Route::post('/bookings/{id}/approve', [BookingController::class, 'approveBooking'])->name('bookings.approve');
    Route::post('/bookings/{id}/reject', [BookingController::class, 'rejectBooking'])->name('bookings.reject');
    Route::post('/bookings/{id}/complete', [BookingController::class, 'completeBooking'])->name('bookings.complete');
});
Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/profile/change-password', [ProfileController::class, 'updatePassword'])->name('password.update');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/create/{bookingId}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews/store/{bookingId}', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{id}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});
Route::get('/admin/reviews', [ReviewController::class, 'allReviews'])->name('reviews.all');
Route::middleware(['auth'])->group(function () {
    Route::get('/fitness/create', [FitnessProfileController::class, 'create'])->name('fitness.create');
    Route::post('/fitness', [FitnessProfileController::class, 'store'])->name('fitness.store');
    Route::get('/fitness', [FitnessProfileController::class, 'show'])->name('fitness.show');

    Route::post('/progress', [ProgressController::class, 'store'])->name('progress.store');
});
// Static Pages
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

