<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\PatchController;
use App\Http\Controllers\PatchHeroChangeController;
use App\Http\Controllers\HeroCounterController;
use App\Http\Controllers\HeroSynergyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return view('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public Hero and Patch Viewer
Route::get('/heroes', [App\Http\Controllers\PublicHeroController::class, 'index'])->name('heroes.index');
Route::get('/heroes/{hero}', [App\Http\Controllers\PublicHeroController::class, 'show'])->name('heroes.show');
Route::get('/patches', [App\Http\Controllers\PublicPatchController::class, 'index'])->name('patches.index');
Route::get('/patches/{patch}', [App\Http\Controllers\PublicPatchController::class, 'show'])->name('patches.show');

// Draft Assistant
Route::get('/draft', [App\Http\Controllers\DraftController::class, 'index'])->name('draft.index');
Route::post('/draft/analyze', [App\Http\Controllers\DraftController::class, 'analyze'])->name('draft.analyze');
Route::post('/draft/results', [App\Http\Controllers\DraftController::class, 'results'])->name('draft.results');

Route::middleware(['auth'])->group(function () {
    Route::get('/my-drafts', [App\Http\Controllers\DraftController::class, 'history'])->name('draft.history');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('heroes', HeroController::class);
    Route::resource('patches', PatchController::class);
    Route::resource('patch-changes', PatchHeroChangeController::class);
    Route::resource('hero-counters', HeroCounterController::class);
    Route::resource('hero-synergies', HeroSynergyController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
