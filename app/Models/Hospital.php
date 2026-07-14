<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'pincode',
        'country',
        'website',
        'hospital_type',
        'beds',
        'accreditation',
        'is_active',
        'notes'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'beds' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get all doctors associated with this hospital
     */
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    /**
     * Get all clinics associated with this hospital
     */
    public function clinics()
    {
        return $this->hasMany(Clinic::class);
    }

    /**
     * Get all patients admitted to this hospital
     */
    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    /**
     * Get all DCR records for this hospital
     */
    public function dcrRecords()
    {
        return $this->hasMany(DCRRecord::class);
    }

    /**
     * Scope to filter active hospitals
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
     * Scope to filter by hospital type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('hospital_type', $type);
    }
}
