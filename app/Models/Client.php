<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'user_id', 'client_code', 'full_name', 'email', 'whatsapp_number',
        'alternative_contact_number', 'country', 'state', 'city', 'address',
        'category', 'preferred_language', 'date_of_birth', 'privacy_consent',
        'marketing_consent', 'whatsapp_consent', 'is_unsubscribed', 'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'privacy_consent' => 'boolean',
        'marketing_consent' => 'boolean',
        'whatsapp_consent' => 'boolean',
        'is_unsubscribed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cases(): HasMany
    {
        return $this->hasMany(LegalCase::class, 'client_id');
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function consentRecords(): HasMany
    {
        return $this->hasMany(ConsentRecord::class);
    }
}
