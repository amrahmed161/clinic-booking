<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentConflictTest extends TestCase
{
    use RefreshDatabase;
    public function test_booking_an_already_booked_slot_returns_409(){
        $doctorUser = User::factory()->create(['role'=>'doctor']);
        $doctor = Doctor::factory()->create(['user_id'=> $doctorUser->id]);
          $availability = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => false
          ]);
          $firstPatient = User::factory()->create(['role'=>'patient']);
            Appointment::create([
                'patient_id'      => $firstPatient->id,
                'doctor_id'       => $doctor->id,
                'availability_id' => $availability->id,
                'status'          => 'pending',
            ]);
            $availability->update(['is_booked' => true]);
            $secondPatient = User::factory()->create(['role'=>'patient']);
            $response = $this->actingAs($secondPatient,'sanctum')
            ->postJson('/api/appointments',[
                'availability_id'=> $availability->id
            ]);
            $response->assertStatus(409)->assertJson([
                'message'=>'This time slot is already booked.'
            ]);
    }
}
