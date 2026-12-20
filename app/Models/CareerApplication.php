<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $fillable = [
        'application_code',
        'full_name',
        'email',
        'whatsapp_number',
        'city',
        'position',
        'qualification_experience',
        'linkedin_url',
        'cover_note',
        'cv_path',
        'cv_original_name',
        'status',
        'admin_notes',
    ];
}
