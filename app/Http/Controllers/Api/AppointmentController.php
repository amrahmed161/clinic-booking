<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\AppointmentConflictException;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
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
    public function destroy(Appointment $appointment)
{
    try {
        $this->appointmentService->cancelAppointment($appointment, auth()->id());

        return response()->json([
            'message' => 'Appointment cancelled successfully.',
        ]);

    } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
        return response()->json(['message' => $e->getMessage()], 403);

    } catch (AppointmentConflictException $e) {
        return response()->json(['message' => $e->getMessage()], 409);
    }
}
public function myAppointments(Request $request)
{
    $appointments = $request->user()
        ->appointments()
        ->with(['doctor.user:id,name', 'availability'])
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'data' => $appointments,
    ]);
}
}
