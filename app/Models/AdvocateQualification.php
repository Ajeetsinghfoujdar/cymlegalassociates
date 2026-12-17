<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdvocateQualification extends Model
{
    protected $fillable = [
        'advocate_id', 'degree_name', 'institution', 'year_completed', 'specialization',
    ];

    public function advocate(): BelongsTo
    {
        return $this->belongsTo(Advocate::class);
    }
}
