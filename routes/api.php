<?php

use App\Http\Controllers\contactMessageController;
use App\Http\Controllers\experienceController;
use App\Http\Controllers\projectController;
use App\Http\Controllers\skillsContrller;
use App\Http\Controllers\servicesController;
use App\Http\Controllers\socialLinkController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\portfolioController;
use App\Http\Controllers\publicContactMessageController;
use App\Http\Controllers\publicPortfolioController;



Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/me', [AuthController::class, 'me'])->name('me');
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        });
    });

        Route::middleware('auth:sanctum')->prefix('dashboard')->group(function () {
        Route::get('/portfolio',[portfolioController::class,'show'])->name('portfolio.show');
        Route::put('/portfolio/{id}',[portfolioController::class,'update'])->name('portfolio.update');
        Route::get('/project',[projectController::class,'index'])->name('project.index');
        Route::post('/project',[projectController::class,'store'])->name('project.store');
        Route::delete('/project/{id}',[projectController::class,'destroy'])->name('project.destroy');

        Route::get('services',[servicesController::class,'index'])->name('services.index');
        Route::post('/services',[servicesController::class,'store'])->name('services.store');
        Route::put('/services/{id}',[servicesController::class,'update'])->name('services.update');
        Route::delete('services/{id}',[servicesController::class,'destroy'])->name('services.destroy');

        Route::get('skills',[skillsContrller::class,'index'])->name('skills.index');
        Route::post('/skills',[skillsContrller::class,'store'])->name('skills.store');
        Route::put('/skills/{id}',[skillsContrller::class,'update'])->name('skills.update');
        Route::delete('skills/{id}',[skillsContrller::class,'destroy'])->name('skills.destroy');

        Route::get('/experience',[experienceController::class,'index'])->name('experience.index');
        Route::post('/experience',[experienceController::class,'store'])->name('experience.store');
        Route::put('/experience/{id}',[experienceController::class,'update'])->name('experience.update');
        Route::delete('experience/{id}',[experienceController::class,'destroy'])->name('experience.destroy');

        Route::get('/socialLinks',[socialLinkController::class,'index'])->name('socialLinks.index');
        Route::post('/socialLinks',[socialLinkController::class,'store'])->name('socialLinks.store');
        Route::put('/socialLinks/{id}',[socialLinkController::class,'update'])->name('socialLinks.update');
        Route::delete('socialLinks/{id}',[socialLinkController::class,'destroy'])->name('socialLinks.destroy');

        Route::get('/contactMessages',[contactMessageController::class,'index'])->name('contactMessages.index');
        Route::put('/contactMessages/{id}',[contactMessageController::class,'update'])->name('contactMessages.update');
        Route::delete('contactMessages/{id}',[contactMessageController::class,'destroy'])->name('contactMessages.destroy');
        });

        Route::prefix('public')->group(function () {
            Route::post('/contactMessages/{slug}',[publicContactMessageController::class,'store'])->name('publicContactMessages.store');
            Route::get('/portfolio/{slug}',[publicPortfolioController::class,'show'])->name('publicPortfolio.show');
        });
});
