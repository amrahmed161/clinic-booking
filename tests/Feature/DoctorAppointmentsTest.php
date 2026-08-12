<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DoctorAppointmentsTest extends TestCase
{
    use RefreshDatabase;
    public function test_doctor_can_view_their_own_appointments(): void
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

        $otherDoctorUser = User::factory()->create(['role'=>'doctor']);
        $otherDoctor = Doctor::factory()->create(['user_id'=> $otherDoctorUser->id]);

        $otherAvailability = Availability::factory()->create([
            'doctor_id' => $otherDoctor->id,
            'is_booked' => true
        ]);
        Appointment::create([
            'patient_id'=> $patient->id,
            'doctor_id'=> $otherDoctor->id,
            'availability_id'=> $otherAvailability->id,
            'status' => 'pending',
        ]);
        $response = $this->actingAs($doctorUser, 'sanctum')
            ->getJson('/api/doctors/my-appointments');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['id' => $appointment->id]);
    }
        public function test_non_doctor_user_cannot_access_doctor_appointments(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        $response = $this->actingAs($patient, 'sanctum')
            ->getJson('/api/doctors/my-appointments');

        $response->assertStatus(403);
    }
}
