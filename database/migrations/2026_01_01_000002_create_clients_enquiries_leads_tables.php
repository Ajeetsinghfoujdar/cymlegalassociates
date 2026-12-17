<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('client_code')->unique();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('whatsapp_number');
            $table->string('alternative_contact_number')->nullable();
            $table->string('country')->default('India');
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('category')->default('General');
            $table->string('preferred_language', 10)->default('en');
            $table->date('date_of_birth')->nullable();
            $table->boolean('privacy_consent')->default(false);
            $table->boolean('marketing_consent')->default(false);
            $table->boolean('whatsapp_consent')->default(false);
            $table->boolean('is_unsubscribed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('enquiry_code')->unique();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('whatsapp_number');
            $table->string('alternative_contact_number')->nullable();
            $table->string('country')->default('India');
            $table->string('state');
            $table->string('city');
            $table->text('complete_address')->nullable();
            $table->string('service_required')->index();
            $table->string('enquiry_category')->nullable();
            $table->text('description');
            $table->string('preferred_contact_method')->default('WhatsApp');
            $table->string('preferred_language', 10)->default('en');
            $table->string('document_path')->nullable();
            $table->boolean('privacy_consent')->default(false);
            $table->boolean('marketing_consent')->default(false);
            $table->string('status')->default('new')->index();
            $table->string('priority')->default('normal')->index();
            $table->string('ai_category')->nullable();
            $table->string('ai_department')->nullable();
            $table->string('ai_priority')->nullable();
            $table->text('ai_summary')->nullable();
            $table->string('source_page')->nullable();
            $table->timestamp('converted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('lead_code')->unique();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('country')->default('India');
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('service_interest')->nullable();
            $table->string('source')->default('website');
            $table->string('stage')->default('new')->index();
            $table->string('priority')->default('normal');
            $table->text('notes')->nullable();
            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
        Schema::dropIfExists('enquiries');
        Schema::dropIfExists('clients');
    }
};
