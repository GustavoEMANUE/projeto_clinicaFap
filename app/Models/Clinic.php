<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'active'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'clinic_user')
            ->withPivot('role', 'active', 'starts_at', 'ends_at')
            ->withTimestamps();
    }
    
    public function patients()
    {
    return $this->belongsToMany(Patient::class, 'clinic_patient')
        ->withPivot('active', 'enrolled_at')
        ->withTimestamps();
    }
}