<?php

use Illuminate\Support\Facades\Route;

// Admin only route group
Route::middleware(['role:admin'])->group(function (): void {
    Route::get('/dashboard', function (): string {
        return 'admin is working ';
    })->name('dashboard');
});

// Admin and Agent route group
Route::middleware(['role:admin,agent'])->group(function (): void {
    Route::get('/agent-test', function (): string {
        return 'agent working';
    })->name('agent-test');
});
