<?php

namespace Tests\Feature;

use App\Models\Availability;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvailableSlotsTest extends TestCase
{
   use RefreshDatabase;

    public function test_it_returns_only_unbooked_slots_for_a_doctor(): void
    {
        // تجهيز دكتور
        $doctorUser = User::factory()->create(['role' => 'doctor']);
        $doctor = Doctor::factory()->create(['user_id' => $doctorUser->id]);

        // slot متاح
        $availableSlot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => false,
        ]);

        // slot محجوز (المفروض ميظهرش)
        $bookedSlot = Availability::factory()->create([
            'doctor_id' => $doctor->id,
            'is_booked' => true,
        ]);

        $patient = User::factory()->create(['role' => 'patient']);

        $response = $this->actingAs($patient, 'sanctum')
            ->getJson("/api/doctors/{$doctor->id}/available-slots");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['id' => $availableSlot->id])
            ->assertJsonMissing(['id' => $bookedSlot->id]);
    }
    }

