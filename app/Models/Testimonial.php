<?php

namespace App\Models;

use App\Support\RichHtml;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'client_name', 'client_location', 'service_category', 'quote',
        'quote_gu', 'rating', 'client_consent_given', 'is_case_study', 'is_published',
    ];

    protected $casts = [
        'client_consent_given' => 'boolean',
        'is_case_study' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function safeQuoteHtml(): string
    {
        return RichHtml::render($this->quote);
    }
}
