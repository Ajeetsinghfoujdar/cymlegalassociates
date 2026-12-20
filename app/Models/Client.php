<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Client extends Model
{
    protected $fillable = [
        'user_id', 'client_code', 'full_name', 'email', 'whatsapp_number',
        'alternative_contact_number', 'country', 'state', 'city', 'address',
        'category', 'preferred_language', 'date_of_birth', 'privacy_consent',
        'marketing_consent', 'whatsapp_consent', 'is_unsubscribed', 'notes',
        'approval_status', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'privacy_consent' => 'boolean',
        'marketing_consent' => 'boolean',
        'whatsapp_consent' => 'boolean',
        'is_unsubscribed' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public static function hasApprovalColumn(): bool
    {
        return Schema::hasColumn('clients', 'approval_status');
    }

    public function scopePendingApproval(Builder $query): Builder
    {
        if (static::hasApprovalColumn()) {
            return $query->where('approval_status', 'pending');
        }

        return $query->whereRaw('1 = 0');
    }

    public static function pendingApprovalCount(): int
    {
        return static::pendingApproval()->count();
    }

    public function isPendingApproval(): bool
    {
        return ($this->approval_status ?? 'approved') === 'pending';
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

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
