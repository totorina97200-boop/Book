<?php

use App\Http\Controllers\BibliothequeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

 //chargement de la page d'acceuil en utilisant la méthode index du contrôleur Bibliothèque
 Route::get('/', [BibliothequeController::class, 'index'])->name('acceuil');

 Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
