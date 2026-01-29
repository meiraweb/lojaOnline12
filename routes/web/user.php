<?php


//Rota administrativa do Usuário

use App\Http\Controllers\Backend\UserController;
use Illuminate\Support\Facades\Route;

Route::get('user/dashboard', [UserController::class, 'dashboard'])->middleware(['auth', 'user'])->name('user.dashboard');