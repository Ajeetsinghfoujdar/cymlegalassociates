<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    protected $fillable = [
        'key', 'name', 'channel', 'language', 'email_subject',
        'email_body', 'whatsapp_template_name', 'whatsapp_body', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
