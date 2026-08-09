<?php

namespace App\Models;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Availability extends Model
{
        use HasFactory;

        protected $fillable = ['doctor_id', 'date', 'start_time', 'end_time', 'is_booked'];
        protected $casts = [
            'date' => 'date',
            'is_booked' => 'boolean',
        ];
        public function doctor(): BelongsTo
        {
            return $this->belongsTo(Doctor::class);
        }

        public function appointment(): HasOne
        {
            return $this->hasOne(Appointment::class);
        }
}
