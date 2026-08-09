<?php

namespace Database\Factories;

use App\Models\Availability;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Availability>
 */
class AvailabilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'doctor_id'=>Doctor::factory(),
            'date'=>fake()->dateTimeBetween('nom','+1 month')->format('Y-m-d'),
            'start_time'=>'09:00:00',
            'end_time'=>'09:30:00',
            'is_booked'=>false
        ];
    }
}
