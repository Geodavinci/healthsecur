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
        'user_id',
    ];

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function user()
{
    return $this->belongsTo(User::class);
}

}

