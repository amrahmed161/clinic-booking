<?php
namespace App\Services;

use App\Exceptions\AppointmentConflictException;
use App\Models\Appointment;
use App\Models\Availability;


class AppointmentService{
      public function bookAppointment(int $patientId, int $availabilityId, ?string $notes = null): Appointment{

        $availability = Availability::findOrFail($availabilityId);
       if ($availability->is_booked) {
            throw new AppointmentConflictException('This time slot is already booked.');
        }
        $appointment = Appointment::create([
            'patient_id'=>$patientId,
            'doctor_id'=>$availabilityId->doctor_id,
            'availability_id'=>$availability->id,
            'status'=>'pending',
            'notes'=>$notes
        ]);
        $availability->updated(['is_booked'=>true]);
        return $appointment;
      }
}
