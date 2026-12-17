<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seminars', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('topic');
            $table->text('description');
            $table->date('seminar_date')->index();
            $table->string('seminar_time');
            $table->string('venue');
            $table->string('mode')->default('Hybrid'); // Online, Offline, Hybrid
            $table->string('speaker_name');
            $table->string('speaker_photo_path')->nullable();
            $table->string('speaker_designation')->nullable();
            $table->string('speaker_experience')->nullable();
            $table->decimal('registration_fee', 10, 2)->default(0);
            $table->unsignedInteger('max_participants')->default(100);
            $table->date('registration_deadline')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('registration_status')->default('open')->index(); // open, closed, completed, cancelled
            $table->string('schedule_type')->default('one_time'); // one_time, weekly, monthly_saturday
            $table->unsignedTinyInteger('monthly_saturday_ordinal')->nullable(); // 1..4
            $table->string('weekday')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('seminar_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code')->unique();
            $table->foreignId('seminar_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('whatsapp_number');
            $table->string('country')->default('India');
            $table->string('city');
            $table->string('professional_category');
            $table->string('seminar_topic')->nullable();
            $table->string('attendance_type')->default('Online');
            $table->text('questions_comments')->nullable();
            $table->boolean('reminder_sent')->default(false);
            $table->boolean('feedback_sent')->default(false);
            $table->text('feedback_response')->nullable();
            $table->unsignedTinyInteger('feedback_rating')->nullable();
            $table->timestamps();
        });

        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('channel')->default('both'); // email, whatsapp, both
            $table->string('language', 10)->default('en');
            $table->string('email_subject')->nullable();
            $table->text('email_body')->nullable();
            $table->string('whatsapp_template_name')->nullable();
            $table->text('whatsapp_body')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('campaign_code')->unique();
            $table->string('name');
            $table->string('preset_key')->nullable();
            $table->text('description')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('banner_path')->nullable();
            $table->string('target_audience')->default('all_consented');
            $table->string('target_country')->nullable();
            $table->string('target_state')->nullable();
            $table->string('target_city')->nullable();
            $table->string('target_client_category')->nullable();
            $table->string('language', 10)->default('en');
            $table->json('channels'); // ['email', 'whatsapp', 'website']
            $table->string('email_subject')->nullable();
            $table->text('email_message')->nullable();
            $table->text('whatsapp_message')->nullable();
            $table->string('status')->default('draft')->index(); // draft, approved, scheduled, sent
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('delivered_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->unsignedInteger('email_opens_count')->default(0);
            $table->unsignedInteger('clicks_count')->default(0);
            $table->unsignedInteger('unsubscribes_count')->default(0);
            $table->timestamps();
        });

        Schema::create('campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient_name');
            $table->string('email')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('channel'); // email, whatsapp, website
            $table->string('status')->default('pending')->index(); // pending, sent, delivered, failed, unsubscribed
            $table->boolean('opened')->default(false);
            $table->boolean('clicked')->default(false);
            $table->string('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->unique(['campaign_id', 'email', 'whatsapp_number', 'channel'], 'campaign_recipient_dedup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_recipients');
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('message_templates');
        Schema::dropIfExists('seminar_registrations');
        Schema::dropIfExists('seminars');
    }
};
