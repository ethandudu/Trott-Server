<?php
use App\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Route;

Route::post('/getStatus', [DeviceController::class, 'getStatus'])->name('api.getStatus');
Route::post('/setPosition', [DeviceController::class, 'setPosition'])->name('api.setPosition');

Route::post('/authenticate', [DeviceController::class, 'authenticate'])->name('api.authenticate');
