<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancelAppointmentTest extends TestCase
{
        use RefreshDatabase;
        protected function createBookedAppointment(): array
        {
            $doctorUser = User::factory()->create(['role' => 'doctor']);
            $doctor = Doctor::factory()->create(['user_id' => $doctorUser->id]);
                    $availability = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => true,
        ]);

        $patient = User::factory()->create(['role' => 'patient']);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'availability_id' => $availability->id,
            'status' => 'pending',
        ]);

        return compact('appointment', 'availability', 'patient');
        }
            public function test_patient_can_cancel_their_own_appointment(): void
    {
        ['appointment' => $appointment, 'availability' => $availability, 'patient' => $patient] = $this->createBookedAppointment();

        $response = $this->actingAs($patient, 'sanctum')
            ->deleteJson("/api/appointments/{$appointment->id}");

        $response->assertStatus(200);

        $this->assertEquals('cancelled', $appointment->fresh()->status);
        $this->assertFalse($availability->fresh()->is_booked);
    }
        public function test_patient_cannot_cancel_another_patients_appointment(): void
    {
        ['appointment' => $appointment] = $this->createBookedAppointment();

        $anotherPatient = User::factory()->create(['role' => 'patient']);

        $response = $this->actingAs($anotherPatient, 'sanctum')
            ->deleteJson("/api/appointments/{$appointment->id}");

        $response->assertStatus(403);
    }
        public function test_cannot_cancel_an_already_cancelled_appointment(): void
    {
        ['appointment' => $appointment, 'patient' => $patient] = $this->createBookedAppointment();
        $appointment->update(['status' => 'cancelled']);

        $response = $this->actingAs($patient, 'sanctum')
            ->deleteJson("/api/appointments/{$appointment->id}");

        $response->assertStatus(409);
    }
}
