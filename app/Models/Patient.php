<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = ['name', 'cpf', 'birth_date', 'phone', 'email', 'address', 'active'];

    protected $casts = [
        'birth_date' => 'date',
        'active' => 'boolean',
    ];

    public function clinics()
    {
        return $this->belongsToMany(Clinic::class, 'clinic_patient')
            ->withPivot('active', 'enrolled_at')
            ->withTimestamps();
    }
}
