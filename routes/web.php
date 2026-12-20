<?php

use App\Http\Controllers\Customer;
use Illuminate\Support\Facades\Route;

Route::get('/', [Customer\HomeController::class, 'index'])->name('home');
