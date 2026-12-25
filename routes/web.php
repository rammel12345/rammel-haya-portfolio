<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class,'index'])->name('home');
Route::get('/projects/{project:slug}', [PortfolioController::class,'show'])->name('project.show');
Route::get('/projects/{project:slug}/image', [PortfolioController::class,'image'])->name('project.image');

Route::middleware(['auth','can:owner','verified'])->group(function () {
    Route::get('dashboard',DashboardController::class)->name('dashboard');
    Route::get('admin/projects',[ProjectController::class,'index'])->name('projects.index');
    Route::post('admin/projects',[ProjectController::class,'store'])->name('projects.store');
    Route::put('admin/projects/{project}',[ProjectController::class,'update'])->name('projects.update');
    Route::delete('admin/projects/{project}',[ProjectController::class,'destroy'])->name('projects.destroy');
});

require __DIR__.'/settings.php';
