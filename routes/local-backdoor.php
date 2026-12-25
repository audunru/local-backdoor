<?php

use audunru\LocalBackdoor\Controllers\LocalBackdoorController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->get('/local-backdoor', LocalBackdoorController::class)->name('local-backdoor');
