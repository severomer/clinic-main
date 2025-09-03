<?php

use App\Http\Controllers\PetController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\VetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        $recentPets = \App\Models\Pet::with('client')
            ->latest()
            ->take(5)
            ->get();
            
        $upcomingAppointments = \App\Models\Appointment::with(['pet.client', 'vet'])
            ->where('appointment_time', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('appointment_time')
            ->take(5)
            ->get();
            
        return view('dashboard', compact('recentPets', 'upcomingAppointments'));
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin only routes
    Route::middleware(['admin'])->group(function () {
        Route::resource('vets', VetController::class);
    });

    // Main resource routes
    Route::resources([
        'clients' => ClientController::class,
        'pets' => PetController::class,
        'vaccinations' => VaccinationController::class,
        'inventory' => InventoryController::class,
    ]);

    // Nested resource routes
    Route::resource('pets.vaccinations', VaccinationController::class)->shallow();

    // Custom appointment routes
    Route::controller(AppointmentController::class)->group(function () {
        Route::get('/appointments', 'index')->name('appointments.index');
        Route::get('/appointments/create', 'create')->name('appointments.create');
        Route::post('/appointments', 'store')->name('appointments.store');
        Route::get('/appointments/{appointment}', 'show')->name('appointments.show');
        Route::get('/appointments/{appointment}/edit', 'edit')->name('appointments.edit');
        Route::put('/appointments/{appointment}', 'update')->name('appointments.update');
        Route::delete('/appointments/{appointment}', 'destroy')->name('appointments.destroy');
        Route::get('/calendar', 'calendar')->name('appointments.calendar');
    });

    // Custom inventory routes
    Route::post('inventory/{inventory}/adjust', [InventoryController::class, 'adjustStock'])
        ->name('inventory.adjust');
});

require __DIR__.'/auth.php';
