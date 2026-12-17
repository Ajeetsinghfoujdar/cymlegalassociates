<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Advocate extends Model
{
    protected $fillable = [
        'user_id', 'registration_number', 'full_name', 'designation',
        'profile_photo_path', 'email', 'whatsapp_number',
        'alternative_contact_number', 'gender', 'date_of_birth',
        'educational_qualification', 'law_degree', 'university_name',
        'graduation_year', 'bar_council_enrollment_number', 'state_bar_council',
        'state', 'city', 'professional_address', 'years_of_experience',
        'primary_practice_area', 'secondary_practice_areas', 'languages_known',
        'previous_experience', 'professional_profile', 'collaboration_types',
        'status', 'verification_notes', 'is_featured_on_website',
        'is_public_in_directory', 'show_contact_in_directory',
        'verified_by', 'verified_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'secondary_practice_areas' => 'array',
        'collaboration_types' => 'array',
        'is_featured_on_website' => 'boolean',
        'is_public_in_directory' => 'boolean',
        'show_contact_in_directory' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function qualifications(): HasMany
    {
        return $this->hasMany(AdvocateQualification::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(AdvocateDocument::class);
    }

    public function cases(): HasMany
    {
        return $this->hasMany(LegalCase::class, 'assigned_advocate_id');
    }

    public function caseAssignments(): HasMany
    {
        return $this->hasMany(CaseAssignment::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
