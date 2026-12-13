<?php
/**
 * @version 0.4.0
 */

use Illuminate\Support\Facades\Route;
use CptTreeds\SeATRatting\Http\Controllers\RattingDashboardController;
use CptTreeds\SeATRatting\Http\Controllers\CombatLogUploadController;

Route::prefix('ratting/api')->middleware(['api', 'throttle:120,1'])->group(function () {
    Route::post('/combat-logs', [CombatLogUploadController::class, 'store']);
});

Route::group([
    'middleware' => ['web', 'auth'],
    'prefix' => 'ratting',
    'as' => 'seat-ratting::',
], function () {
    Route::get('/', [RattingDashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [RattingDashboardController::class, 'statistics'])->name('statistics');
    Route::get('/characters', [RattingDashboardController::class, 'characters'])->name('characters');
    Route::get('/history', [RattingDashboardController::class, 'history'])->name('history');
});
