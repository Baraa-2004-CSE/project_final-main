<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\DoctorController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Dashboard\BookingController;
use App\Http\Controllers\Dashboard\TeamController;
use App\Http\Controllers\Dashboard\TestimonialController;
use Illuminate\Support\Facades\Auth;

// Front Routes (Welcome Page)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard Routes (without admin prefix - for main dashboard)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Logout Route
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

// =============================================
// ADMIN DASHBOARD ROUTES (كل شيء تحت admin)
// =============================================
Route::prefix('admin')->name('admin.')->group(function () {

    // Main Dashboard
    Route::get('/', function () {
        return view('dashboard.index', [
            'usersCount' => \App\Models\User::count(),
            'doctorsCount' => \App\Models\Doctor::count(),
            'servicesCount' => \App\Models\Service::count(),
            'bookingsCount' => \App\Models\Booking::count(),
            'teamCount' => \App\Models\Team::count(),
            'testimonialsCount' => \App\Models\Testimonial::count(),
        ]);
    })->name('dashboard');

    // =============================================
    // USERS MANAGEMENT (with Trash)
    // =============================================
    Route::get('users/trash', [UserController::class, 'trash'])->name('users.trash');
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::delete('users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.forceDelete');
    Route::post('users/restore-all', [UserController::class, 'restoreAll'])->name('users.restoreAll');
    Route::delete('users/force-delete-all', [UserController::class, 'forceDeleteAll'])->name('users.forceDeleteAll');
    Route::resource('users', UserController::class);

    // =============================================
    // DOCTORS MANAGEMENT (with Trash)
    // =============================================
    Route::get('doctors/trash', [DoctorController::class, 'trash'])->name('doctors.trash');
    Route::post('doctors/{id}/restore', [DoctorController::class, 'restore'])->name('doctors.restore');
    Route::delete('doctors/{id}/force-delete', [DoctorController::class, 'forceDelete'])->name('doctors.forceDelete');
    Route::post('doctors/restore-all', [DoctorController::class, 'restoreAll'])->name('doctors.restoreAll');
    Route::delete('doctors/force-delete-all', [DoctorController::class, 'forceDeleteAll'])->name('doctors.forceDeleteAll');
    Route::resource('doctors', DoctorController::class);

    // =============================================
    // SERVICES MANAGEMENT (with Trash)
    // =============================================
    Route::get('services/trash', [ServiceController::class, 'trash'])->name('services.trash');
    Route::post('services/{id}/restore', [ServiceController::class, 'restore'])->name('services.restore');
    Route::delete('services/{id}/force-delete', [ServiceController::class, 'forceDelete'])->name('services.forceDelete');
    Route::post('services/restore-all', [ServiceController::class, 'restoreAll'])->name('services.restoreAll');
    Route::delete('services/force-delete-all', [ServiceController::class, 'forceDeleteAll'])->name('services.forceDeleteAll');
    Route::resource('services', ServiceController::class);

    // =============================================
    // BOOKINGS MANAGEMENT (with Trash)
    // =============================================
    Route::get('bookings/trash', [BookingController::class, 'trash'])->name('bookings.trash');
    Route::post('bookings/{id}/restore', [BookingController::class, 'restore'])->name('bookings.restore');
    Route::post('bookings/restore-all', [BookingController::class, 'restoreAll'])->name('bookings.restoreAll');
    Route::delete('bookings/{id}/force-delete', [BookingController::class, 'forceDelete'])->name('bookings.forceDelete');
    Route::delete('bookings/force-delete-all', [BookingController::class, 'forceDeleteAll'])->name('bookings.forceDeleteAll');
    Route::resource('bookings', BookingController::class);

    // =============================================
    // TEAM MANAGEMENT (with Trash)
    // =============================================
    Route::get('team/trash', [TeamController::class, 'trash'])->name('team.trash');
    Route::post('team/{id}/restore', [TeamController::class, 'restore'])->name('team.restore');
    Route::post('team/restore-all', [TeamController::class, 'restoreAll'])->name('team.restoreAll');
    Route::delete('team/{id}/force-delete', [TeamController::class, 'forceDelete'])->name('team.forceDelete');
    Route::delete('team/force-delete-all', [TeamController::class, 'forceDeleteAll'])->name('team.forceDeleteAll');
    Route::resource('team', TeamController::class);

    // =============================================
    // TESTIMONIALS MANAGEMENT (with Trash)
    // =============================================
    Route::get('testimonials/trash', [TestimonialController::class, 'trash'])->name('testimonials.trash');
    Route::post('testimonials/{id}/restore', [TestimonialController::class, 'restore'])->name('testimonials.restore');
    Route::post('testimonials/restore-all', [TestimonialController::class, 'restoreAll'])->name('testimonials.restoreAll');
    Route::delete('testimonials/{id}/force-delete', [TestimonialController::class, 'forceDelete'])->name('testimonials.forceDelete');
    Route::delete('testimonials/force-delete-all', [TestimonialController::class, 'forceDeleteAll'])->name('testimonials.forceDeleteAll');
    Route::resource('testimonials', TestimonialController::class);

}); // <--- هذا القوس يغلق مجموعة admin
