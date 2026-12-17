<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advocates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('registration_number')->unique();
            $table->string('full_name');
            $table->string('designation')->default('Advocate');
            $table->string('profile_photo_path')->nullable();
            $table->string('email')->unique();
            $table->string('whatsapp_number');
            $table->string('alternative_contact_number')->nullable();
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('educational_qualification');
            $table->string('law_degree');
            $table->string('university_name');
            $table->unsignedSmallInteger('graduation_year');
            $table->string('bar_council_enrollment_number')->index();
            $table->string('state_bar_council');
            $table->string('state')->index();
            $table->string('city')->index();
            $table->text('professional_address');
            $table->unsignedSmallInteger('years_of_experience')->default(0);
            $table->string('primary_practice_area')->index();
            $table->json('secondary_practice_areas')->nullable();
            $table->string('languages_known');
            $table->text('previous_experience')->nullable();
            $table->text('professional_profile')->nullable();
            $table->json('collaboration_types')->nullable();
            $table->string('status')->default('pending')->index(); // pending, approved, rejected, additional_info_requested
            $table->text('verification_notes')->nullable();
            $table->boolean('is_featured_on_website')->default(false);
            $table->boolean('is_public_in_directory')->default(true);
            $table->boolean('show_contact_in_directory')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('advocate_qualifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advocate_id')->constrained()->cascadeOnDelete();
            $table->string('degree_name');
            $table->string('institution');
            $table->unsignedSmallInteger('year_completed')->nullable();
            $table->string('specialization')->nullable();
            $table->timestamps();
        });

        Schema::create('advocate_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advocate_id')->constrained()->cascadeOnDelete();
            $table->string('document_type'); // cv, bar_council_certificate, supporting_document
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advocate_documents');
        Schema::dropIfExists('advocate_qualifications');
        Schema::dropIfExists('advocates');
    }
};
