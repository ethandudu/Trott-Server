<?php
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthApi;
use Illuminate\Support\Facades\Route;

Route::post('/getStatus', [DeviceController::class, 'getStatus'])->name('api.getStatus')->middleware(AuthApi::class);
Route::post('/setPosition', [DeviceController::class, 'setPosition'])->name('api.setPosition')->middleware(AuthApi::class);
