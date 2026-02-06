<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    //

    protected $fillable = [
        'job_id',
        'full_name',
        'email',
        'phone',
        'medical_field',
        'experience_years',
        'cv',
        'license',
    ];
}
