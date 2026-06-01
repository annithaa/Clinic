<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SymptomSpecialization extends Model
{
    protected $fillable = [
        'symptom_keyword',
        'specialization',
        'priority',
    ];

    public $timestamps = true;
}
