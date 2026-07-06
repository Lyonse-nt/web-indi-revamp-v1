<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ChatbotAIController;
use App\Http\Controllers\Admin\ChatbotWAController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin routes - require authentication and staff/admin role
Route::middleware(['auth', 'verified', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Landing Pages Management
    Route::resource('landing-pages', LandingPageController::class);
    
    // Leads Management
    Route::get('leads', [LeadController::class, 'index'])->name('leads.index');
    Route::get('leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
    Route::put('leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
    Route::delete('leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');
    Route::post('leads/bulk-update-status', [LeadController::class, 'bulkUpdateStatus'])->name('leads.bulk-update-status');
    Route::post('leads/{lead}/revert', [LeadController::class, 'revert'])->name('leads.revert');
    
    // Berita Management
    Route::resource('berita', BeritaController::class);
    
    // Chatbot Logs
    Route::prefix('chatbot')->name('chatbot.')->group(function () {
        // AI Chatbot Logs
        Route::get('ai', [ChatbotAIController::class, 'index'])->name('ai');
        Route::get('ai/{log}', [ChatbotAIController::class, 'show'])->name('ai.show');
        Route::delete('ai/{log}', [ChatbotAIController::class, 'destroy'])->middleware('admin')->name('ai.destroy');
        
        // WhatsApp Chatbot Logs
        Route::get('wa', [ChatbotWAController::class, 'index'])->name('wa');
        Route::get('wa/{log}', [ChatbotWAController::class, 'show'])->name('wa.show');
        Route::delete('wa/{log}', [ChatbotWAController::class, 'destroy'])->middleware('admin')->name('wa.destroy');
    });
    
    // Staff Management (Admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('staff', StaffController::class);
    });
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
