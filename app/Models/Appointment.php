<?php

namespace App\Models;

use App\Models\Availability;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = ['patient_id', 'doctor_id', 'availability_id', 'status', 'notes'];
    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
        public function availability(): BelongsTo
    {
        return $this->belongsTo(Availability::class);
    }
}
