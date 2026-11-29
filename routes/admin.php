<?php

use Illuminate\Support\Facades\Route;

// Admin only route group
Route::middleware(['type:admin'])->group(function (): void {
    Route::get('/dashboard', function (): string {
        return 'admin is working ';
    })->name('dashboard');
});
