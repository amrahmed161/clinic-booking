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
    public function myAppointments(Request $request)
    {
        $doctor = Doctor::where('user_id',$request->user()->id)->first();
        if(!$doctor){
            return response()->json([
                'message'=>'You are not registered as a doctor.'
            ],403);
        }
        $appointments = $doctor->appointments()
        ->with(['patient:id,name,email','availability'])
        ->orderBy('created_at','desc')
        ->get();
        return response()->json(['data'=>$appointments]);

    }
}
