<?php

use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\OverzichtAllergenenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WijzigenLeverancierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Opdracht 01 routes
    Route::get('/magazijn', [MagazijnController::class, 'index'])->name('magazijn.index');
    Route::get('/magazijn/{productId}/levering', [MagazijnController::class, 'levering'])->name('magazijn.levering');
    Route::get('/magazijn/{productId}/allergenen', [MagazijnController::class, 'allergenen'])->name('magazijn.allergenen');

    // Opdracht 02 routes
    Route::get('/leveranciers', [LeverancierController::class, 'index'])->name('leverancier.index');
    Route::get('/leveranciers/{leverancierId}/producten', [LeverancierController::class, 'producten'])->name('leverancier.producten');
    Route::get('/leveranciers/{leverancierId}/producten/{productId}/levering', [LeverancierController::class, 'leveringCreate'])->name('leverancier.levering.create');
    Route::post('/leveranciers/{leverancierId}/producten/{productId}/levering', [LeverancierController::class, 'leveringStore'])->name('leverancier.levering.store');

    // Opdracht 03 routes - Wijzigen Leveranciers
    Route::get('/wijzigen-leveranciers', [WijzigenLeverancierController::class, 'index'])->name('wijzigen-leveranciers.index');
    Route::get('/wijzigen-leveranciers/{id}', [WijzigenLeverancierController::class, 'show'])->name('wijzigen-leveranciers.show');
    Route::get('/wijzigen-leveranciers/{id}/edit', [WijzigenLeverancierController::class, 'edit'])->name('wijzigen-leveranciers.edit');
    Route::put('/wijzigen-leveranciers/{id}', [WijzigenLeverancierController::class, 'update'])->name('wijzigen-leveranciers.update');

    // Opdracht 04 routes - Overzicht Allergenen
    Route::get('/overzicht-allergenen', [OverzichtAllergenenController::class, 'index'])->name('overzicht-allergenen.index');
    Route::get('/overzicht-allergenen/product/{productId}/leverancier', [OverzichtAllergenenController::class, 'leverancier'])->name('overzicht-allergenen.leverancier');
});

require __DIR__.'/auth.php';
