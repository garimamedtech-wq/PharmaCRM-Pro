<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'hospital_id',
        'clinic_type',
        'specialization',
        'address',
        'city',
        'state',
        'pincode',
        'timing_open',
        'timing_close',
        'capacity',
        'is_active',
        'notes'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'capacity' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the hospital that this clinic belongs to
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    /**
     * Get all doctors working at this clinic
     */
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    /**
     * Get all patients visiting this clinic
     */
    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    /**
     * Get all appointments at this clinic
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get all DCR records for this clinic
     */
    public function dcrRecords()
    {
        return $this->hasMany(DCRRecord::class);
    }

    /**
     * Scope to filter active clinics
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by city
     */
    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    /**
     * Scope to filter by clinic type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('clinic_type', $type);
    }

    /**
     * Scope to filter by specialization
     */
    public function scopeBySpecialization($query, $specialization)
    {
        return $query->where('specialization', $specialization);
    }
}
