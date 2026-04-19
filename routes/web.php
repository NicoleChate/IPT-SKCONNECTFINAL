<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('youth.dashboard');
})->middleware(['auth'])->name('dashboard');

// Breeze default profile routes (for admin)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ========== ADMIN ROUTES ==========
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Events
    Route::resource('/events', App\Http\Controllers\Admin\EventController::class);
    
    // Inquiries (ADMIN)
    Route::get('/inquiries', [App\Http\Controllers\Admin\InquiryController::class, 'index'])->name('inquiries.index');
    Route::post('/inquiries/{inquiry}/reply', [App\Http\Controllers\Admin\InquiryController::class, 'reply'])->name('inquiries.reply');
    Route::delete('/inquiries/{inquiry}', [App\Http\Controllers\Admin\InquiryController::class, 'destroy'])->name('inquiries.destroy');
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/events/pdf', [App\Http\Controllers\Admin\ReportController::class, 'exportEvents'])->name('reports.events.pdf');
    Route::get('/reports/registrations/pdf', [App\Http\Controllers\Admin\ReportController::class, 'exportRegistrations'])->name('reports.registrations.pdf');
});

// ========== YOUTH ROUTES ==========
Route::middleware(['auth', 'role:youth'])->prefix('youth')->name('youth.')->group(function () {
    
    Route::get('/dashboard', [App\Http\Controllers\Youth\DashboardController::class, 'index'])->name('dashboard');
    
    // Events
    Route::get('/events', [App\Http\Controllers\Youth\EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [App\Http\Controllers\Youth\EventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/register', [App\Http\Controllers\Youth\EventController::class, 'register'])->name('events.register');
    
    // QR Scan Registration
    Route::get('/events/{event}/scan/{token}', [App\Http\Controllers\Youth\EventController::class, 'scanRegister'])->name('events.scan');
    
    // Inquiries (YOUTH) - use Youth InquiryController
    Route::resource('/inquiries', App\Http\Controllers\Youth\InquiryController::class);
    
    // Profile
    Route::get('/profile', [App\Http\Controllers\Youth\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [App\Http\Controllers\Youth\ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';