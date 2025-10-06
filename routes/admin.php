<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;

Route::prefix('admin')->name('admin.')->group(function(){
 Route::middleware(['guest:admin','PreventBackHistrory','is_admin_verify_email'])->group(function(){
     Route::view('/login','dashboard.admin.login')->name('login');
     Route::view('/register','dashboard.admin.register')->name('register');
     Route::post('/check',[AdminController::class,'check'])->name('check');
     Route::post('/create',[AdminController::class,'adminStore'])->name('create');
     Route::post('/check',[AdminController::class,'check'])->name('check');
     Route::get('/verify',[AdminController::class,'verify'])->name('verify');

 });
 Route::middleware(['auth:admin','is_admin_verify_email'])->group(function(){
     Route::view('/home', 'dashboard.admin')->name('home');
     Route::post('/logout',[AdminController::class,'logout']);
     

 });

});



