<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\OrderController;

// user routes start here
// Route::get('/user/dashboard', function () {
//     return view('user.dashboard');
// })->middleware(['auth', 'verified', 'roleAlias:user'])->name('user.dashboard');






Route::middleware(['auth'])->prefix('user/orders')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('user.orders.index');
    Route::get('/{id}', [OrderController::class, 'show'])->name('user.orders.show');
});
// user routes end here
