<?php
/**
 * @version 0.1.0
 */

use Illuminate\Support\Facades\Route;
use CptTreeds\SeATRatting\Http\Controllers\RattingDashboardController;

Route::group([
    'middleware' => ['web', 'auth'],
    'prefix' => 'ratting',
    'as' => 'seat-ratting::',
], function () {
    Route::get('/', [RattingDashboardController::class, 'index'])->name('dashboard');
});
