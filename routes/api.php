<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\DoctorController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function(){
        Route::get('/doctors/{doctor}/available-slots', [DoctorController::class, 'availableSlots']);

    Route::post('/appointments',[AppointmentController::class,'store']);
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy']);
});
