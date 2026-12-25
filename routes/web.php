<?php
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class,'index'])->name('home');
Route::get('/projects/{project:slug}', [PortfolioController::class,'show'])->name('project.show');
Route::get('/projects/{project:slug}/image', [PortfolioController::class,'image'])->name('project.image');

Route::middleware(['auth','can:owner','verified'])->group(function () {
    Route::inertia('dashboard','Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
