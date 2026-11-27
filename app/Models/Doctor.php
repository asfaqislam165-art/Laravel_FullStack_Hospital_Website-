<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'phone',
        'email',
        'bio',
        'image',
        'available_days',   // e.g. "Sat - Thu"
        'visiting_hours',   // e.g. "10:00 AM - 04:00 PM"
        'consultation_fee', // e.g. 500
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}