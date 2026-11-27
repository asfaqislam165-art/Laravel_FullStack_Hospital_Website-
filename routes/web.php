<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [UserController::class, 'home'])->name('home');
Route::get('/doctors', [UserController::class, 'doctors'])->name('doctors');
Route::get('/facilities', [UserController::class, 'facilities'])->name('facilities');
Route::get('/reviews', [UserController::class, 'reviews'])->name('reviews');
Route::get('/services', function () { return view('services'); })->name('services'); 
Route::get('/about', [UserController::class, 'about'])->name('about');
Route::get('/contact', [UserController::class, 'contact'])->name('contact');

Route::get('/appointment', [UserController::class, 'appointmentForm'])->name('appointment');
Route::post('/appointment', [UserController::class, 'storeAppointment'])->name('appointment.store');

/*
|--------------------------------------------------------------------------
| Authenticated Client Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [UserController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Restricted by AdminMiddleware)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Doctor Management
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/add', [DoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors/add', [DoctorController::class, 'store'])->name('doctors.store');
    Route::get('/doctors/edit/{id}', [DoctorController::class, 'edit'])->name('doctors.edit');
    Route::post('/doctors/edit/{id}', [DoctorController::class, 'update'])->name('doctors.update');
    Route::get('/doctors/delete/{id}', [DoctorController::class, 'destroy'])->name('doctors.destroy');

    // Facility Management
    Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
    Route::get('/facilities/add', [FacilityController::class, 'create'])->name('facilities.create');
    Route::post('/facilities/add', [FacilityController::class, 'store'])->name('facilities.store');
    Route::get('/facilities/edit/{id}', [FacilityController::class, 'edit'])->name('facilities.edit');
    Route::post('/facilities/edit/{id}', [FacilityController::class, 'update'])->name('facilities.update');
    Route::get('/facilities/delete/{id}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

    // Appointment Management
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/appointments/status/{id}', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
    Route::get('/appointments/delete/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Patient Management
    Route::get('/patients', [AdminController::class, 'patients'])->name('patients.index');
    Route::get('/patients/delete/{id}', [AdminController::class, 'deletePatient'])->name('patients.delete');

    // Review Management
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/add', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews/add', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/edit/{id}', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::post('/reviews/edit/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::get('/reviews/delete/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

require __DIR__ . '/auth.php';