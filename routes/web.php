<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/layanan', [HomeController::class,'services'])->name('services');
Route::middleware('guest')->group(function () {
 Route::get('/register',[AuthController::class,'registerForm'])->name('register');
 Route::post('/register',[AuthController::class,'register']);
 Route::get('/login',[AuthController::class,'loginForm'])->name('login');
 Route::post('/login',[AuthController::class,'login']);
});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth','role:pelanggan'])->prefix('pelanggan')->name('customer.')->group(function(){
 Route::get('/booking',[BookingController::class,'create'])->name('booking.create');
 Route::post('/booking',[BookingController::class,'store'])->name('booking.store');
 Route::get('/riwayat',[BookingController::class,'history'])->name('booking.history');
 Route::patch('/booking/{booking}/batal',[BookingController::class,'cancel'])->name('booking.cancel');
 Route::get('/profil',[ProfileController::class,'edit'])->name('profile.edit');
 Route::put('/profil',[ProfileController::class,'update'])->name('profile.update');
});
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function(){
 Route::get('/dashboard',[AdminController::class,'dashboard'])->name('dashboard');
 Route::get('/booking',[AdminController::class,'bookings'])->name('bookings');
 Route::patch('/booking/{booking}/status',[AdminController::class,'updateBooking'])->name('booking.status');
 Route::resource('/layanan',\App\Http\Controllers\ServiceController::class)->except(['show'])->names('services');
 Route::resource('/stylist',\App\Http\Controllers\StylistController::class)->except(['show'])->names('stylists');
 Route::resource('/jadwal',\App\Http\Controllers\ScheduleController::class)->only(['index','edit','update'])->names('schedules');
 Route::get('/pelanggan',[AdminController::class,'customers'])->name('customers');
 Route::patch('/pelanggan/{user}/status',[AdminController::class,'updateCustomer'])->name('customers.status');
});
Route::middleware(['auth','role:pemilik'])->prefix('pemilik')->name('owner.')->group(function(){
 Route::get('/dashboard',[OwnerController::class,'dashboard'])->name('dashboard');
 Route::get('/laporan',[OwnerController::class,'report'])->name('report');
});
