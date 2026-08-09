<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\AppointmentConflictException;
use App\Http\Controllers\Controller;
use App\Services\AppointmentService;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(protected AppointmentService $appointmentService){}

    public function store(Request $request){
        $validated = $request->validate([
            'availability_id'=>['required','exists:availabilities,id'],
            'notes'=>['nullable','string']
        ]);
        try {
            $appointment = $this->appointmentService->bookAppointment(
                patientId: $request->user()->id,
                availabilityId: $validated['availability_id'],
                notes: $validated['notes'] ?? null
            );
            return response()->json([
                'message'=> 'Appointment booked successfully.',
                'data'=>$appointment
            ],201);
        } catch (AppointmentConflictException  $e) {
            return response()->json([
                'message'=> $e->getMessage()
            ],409);
        }
    }
}
