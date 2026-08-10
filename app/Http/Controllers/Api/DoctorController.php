<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function availableSlots(Doctor $doctor){
        $slots = $doctor->availabilities()->where('is_booked',false)->orderBy('date')->orderBy('start_time')->get();
        return response()->json([
            'data'=>$slots
        ]);
    }
}
