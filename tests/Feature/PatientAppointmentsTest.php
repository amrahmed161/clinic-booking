<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientAppointmentsTest extends TestCase
{
    use RefreshDatabase;
    public function test_patient_can_view_only_their_own_appointments(): void
{
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $doctor = Doctor::factory()->create(['user_id' => $doctorUser->id]);
        $patient = User::factory()->create(['role' => 'patient']);

        $availability = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => true,
        ]);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'availability_id' => $availability->id,
            'status' => 'pending',
        ]);
        $otherPatient = User::factory()->create(['role' => 'patient']);
        $otherAvailability = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => true,
        ]);

        Appointment::create([
            'patient_id' => $otherPatient->id,
            'doctor_id' => $doctor->id,
            'availability_id' => $otherAvailability->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($patient, 'sanctum')
            ->getJson('/api/my-appointments');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['id' => $appointment->id]);

}
}
