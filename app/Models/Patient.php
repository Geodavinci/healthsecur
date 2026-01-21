<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'birth_date',
        'gender',
        'contact',
        'qr_code',
    ];

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}

