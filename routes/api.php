<?php
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/getStatus', [DeviceController::class, 'getStatus'])->name('api.getStatus');
Route::post('/setPosition', [DeviceController::class, 'setPosition'])->name('api.setPosition');

Route::post('/authenticate', [UserController::class, 'apiAuthenticate'])->name('api.authenticate');
