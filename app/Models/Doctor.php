<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialization',
        'qualification',
        'registration_number',
        'hospital_id',
        'clinic_id',
        'address',
        'city',
        'state',
        'pincode',
        'is_active',
        'notes'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the hospital that the doctor belongs to
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    /**
     * Get the clinic that the doctor belongs to
     */
    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    /**
     * Get the patients associated with the doctor
     */
    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    /**
     * Get the DCR records for the doctor
     */
    public function dcrRecords()
    {
        return $this->hasMany(DCRRecord::class);
    }
}
