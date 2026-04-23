<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_name',
        'patient_email',
        'patient_phone',
        'doctor_id',        // ← غيرنا من team_id إلى doctor_id
        'booking_date',
        'booking_time',
        'status',
        'notes'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'booking_time' => 'datetime:H:i',
    ];

    public function doctor()
    {
        return $this->belongsTo(Team::class, 'doctor_id');
    }
}
