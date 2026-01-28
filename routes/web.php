<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PropertyController::class, 'index'])->name('welcome');
Route::get('/logements', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/logements/{property}', [PropertyController::class, 'show'])->name('properties.show');
Route::post('/logements/{property}/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/a-propos', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::post('/contact', [ContactController::class, 'sendMessage'])->name('contact.send');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('owner.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Owner Routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [PropertyController::class, 'myDashboard'])->name('dashboard');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
    Route::post('/properties/{property}/rented', [PropertyController::class, 'markAsRented'])->name('properties.rented');
    Route::delete('/photos/{photo}/remove', [PropertyController::class, 'deletePhoto'])->name('properties.photos.delete');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/pending', [AdminController::class, 'pending'])->name('properties.pending');
    Route::get('/published', [AdminController::class, 'published'])->name('properties.published');
    Route::get('/properties/create', [AdminController::class, 'createProperty'])->name('properties.create');
    Route::post('/properties', [AdminController::class, 'storeProperty'])->name('properties.store');
    Route::get('/owners', [AdminController::class, 'owners'])->name('owners.index');
    Route::get('/owners/{owner}', [AdminController::class, 'showOwner'])->name('owners.show');
    Route::get('/properties/{property}/edit', [AdminController::class, 'editProperty'])->name('properties.edit');
    Route::post('/properties/{property}/update', [AdminController::class, 'updateProperty'])->name('properties.update');
    Route::delete('/photos/{photo}/remove', [AdminController::class, 'deletePhoto'])->name('properties.photos.delete');
    Route::post('/properties/{property}/approve', [AdminController::class, 'approve'])->name('properties.approve');
    Route::post('/properties/{property}/reject', [AdminController::class, 'reject'])->name('properties.reject');
    Route::get('/contacts', [App\Http\Controllers\Admin\AdminContactController::class, 'index'])->name('contacts.index');
});

require __DIR__.'/auth.php';
