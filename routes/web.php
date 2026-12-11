<?php
use Illuminate\\Support\\Facades\\Route;
use CptTreeds\\SeATRatting\\Http\\Controllers\\RattingDashboardController;
Route::middleware(['web', 'auth'])->prefix('ratting')->as('seat-ratting.')->group(function () {
    Route::get('/', [RattingDashboardController::class, 'index'])->name('index');
});
