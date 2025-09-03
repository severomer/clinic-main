<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pet extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'species',
        'breed',
        'date_of_birth',
        'gender',
        'weight',
        'medical_history',
        'allergies',
        'chronic_conditions',
        'current_medications',
        'last_checkup_date',
        'client_id'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'last_checkup_date' => 'date'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class);
    }
} 