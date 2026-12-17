<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Enquiry extends Model
{
    protected $fillable = [
        'enquiry_code', 'client_id', 'assigned_to', 'full_name', 'email',
        'whatsapp_number', 'alternative_contact_number', 'country', 'state',
        'city', 'complete_address', 'service_required', 'enquiry_category',
        'description', 'preferred_contact_method', 'preferred_language',
        'document_path', 'privacy_consent', 'marketing_consent', 'status',
        'opened_at', 'priority', 'ai_category', 'ai_department', 'ai_priority',
        'ai_summary', 'source_page', 'converted_at',
    ];

    protected $casts = [
        'privacy_consent' => 'boolean',
        'marketing_consent' => 'boolean',
        'opened_at' => 'datetime',
        'converted_at' => 'datetime',
    ];

    public static function hasOpenedColumn(): bool
    {
        return Schema::hasColumn('enquiries', 'opened_at');
    }

    public function scopeUnopened(Builder $query): Builder
    {
        $query->where('status', 'new');

        if (static::hasOpenedColumn()) {
            $query->whereNull('opened_at');
        }

        return $query;
    }

    public function scopeOpened(Builder $query): Builder
    {
        if (static::hasOpenedColumn()) {
            return $query->where(function (Builder $sub) {
                $sub->whereNotNull('opened_at')->orWhere('status', '!=', 'new');
            });
        }

        return $query->where('status', '!=', 'new');
    }

    public static function unopenedCount(): int
    {
        return static::unopened()->count();
    }

    public function isUnopened(): bool
    {
        if ($this->status !== 'new') {
            return false;
        }

        if (static::hasOpenedColumn()) {
            return $this->opened_at === null;
        }

        return true;
    }

    public function markOpened(): void
    {
        if (static::hasOpenedColumn() && $this->opened_at === null) {
            $this->forceFill(['opened_at' => now()])->save();
        }
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }
}
