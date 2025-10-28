<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController; 
 

Route::get('/admin', [AdminController::class, 'index']) 
    ->middleware(['auth', 'can:view-admin-panel']) 
    ->name('admin.index');     
Route::middleware('auth')->group(function () { 
Route::resource('posts', PostController::class); 
}); 