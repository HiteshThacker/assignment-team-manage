<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthCon;
use App\Http\Controllers\DashboardCon;


Route::get('/register', [AuthCon::class, 'showRegister']);
Route::post('/register', [AuthCon::class, 'register']);

Route::get('/', [AuthCon::class, 'showLogin'])->name('login');
Route::post('/login', [AuthCon::class, 'login']);       
Route::post('/logout', [AuthCon::class, 'logout'])->name('logout');


Route::middleware('auth:web')->group(function () {
    Route::get('/dashboard', [DashboardCon::class, 'index']);
    Route::post('/add-member', [DashboardCon::class, 'addMember']);
    Route::delete('/delete-member/{user}', [DashboardCon::class, 'deleteMember']);
});

Route::middleware('auth:member')->group(function () {
    Route::get('/member/dashboard', [DashboardCon::class, 'memberDashboard']);
});