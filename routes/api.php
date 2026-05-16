<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// Money Transfer Service — API Routes

Route::post('/users',    [UserController::class,    'store']);
Route::get('/users/{id}', [UserController::class,   'show']);

Route::post('/accounts',                   [AccountController::class, 'store']);
Route::get('/accounts/{account}/transactions', [AccountController::class, 'transactions']);

Route::post('/transfers', [TransferController::class, 'store']);

