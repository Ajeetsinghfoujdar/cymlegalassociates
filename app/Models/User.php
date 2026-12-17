<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'whatsapp_number',
        'preferred_language',
        'is_active',
        'password',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_confirmed_at',
        'last_login_at',
        'last_login_ip',
        'data_retention_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'two_factor_confirmed_at' => 'datetime',
        'last_login_at' => 'datetime',
        'data_retention_until' => 'datetime',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function client(): HasOne
    {
        return $this->hasOne(Client::class);
    }

    public function advocate(): HasOne
    {
        return $this->hasOne(Advocate::class);
    }

    public function loginActivities(): HasMany
    {
        return $this->hasMany(LoginActivity::class);
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles->contains('slug', $slug);
    }

    public function hasAnyRole(array $slugs): bool
    {
        return $this->roles->whereIn('slug', $slugs)->isNotEmpty();
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', fn ($q) => $q->where('slug', $permissionSlug))
            ->exists();
    }

    public function isPrivileged(): bool
    {
        return $this->roles()->where('is_privileged', true)->exists();
    }

    public function isAdminStaff(): bool
    {
        return $this->hasAnyRole([
            'super_admin',
            'administrator',
            'founder_management',
            'senior_advocate',
            'advocate',
            'immigration_consultant',
            'crm_manager',
            'marketing_manager',
            'accountant',
        ]);
    }

    public function isClientUser(): bool
    {
        return $this->hasRole('client');
    }

    public function isLawyerUser(): bool
    {
        return $this->hasAnyRole(['registered_lawyer', 'advocate', 'senior_advocate']);
    }

    public function primaryDashboardRoute(): string
    {
        if ($this->isAdminStaff()) {
            return 'admin.dashboard';
        }
        if ($this->hasRole('registered_lawyer')) {
            return 'lawyer.dashboard';
        }
        if ($this->hasRole('client')) {
            return 'client.dashboard';
        }

        return 'home';
    }
}
