<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->string('recipient_email')->index();
            $table->string('recipient_name')->nullable();
            $table->string('subject');
            $table->text('body')->nullable();
            $table->string('template_key')->nullable();
            $table->string('dedup_key')->nullable()->index();
            $table->string('status')->default('sent')->index();
            $table->text('error_message')->nullable();
            $table->nullableMorphs('related');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('whatsapp_logs', function (Blueprint $table) {
            $table->id();
            $table->string('recipient_number')->index();
            $table->string('recipient_name')->nullable();
            $table->string('template_name')->nullable();
            $table->text('message_body');
            $table->string('dedup_key')->nullable()->index();
            $table->string('provider_message_id')->nullable();
            $table->string('status')->default('queued')->index(); // queued, sent, delivered, failed, simulated
            $table->text('provider_response')->nullable();
            $table->nullableMorphs('related');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('title_gu')->nullable();
            $table->string('category')->default('Legal Updates')->index(); // Legal Updates, News & Announcements, Case Studies
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->longText('content_gu')->nullable();
            $table->string('featured_image_path')->nullable();
            $table->string('image_alt_text')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_ai_draft')->default(false);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('client_location')->nullable();
            $table->string('service_category')->nullable();
            $table->text('quote');
            $table->text('quote_gu')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->boolean('client_consent_given')->default(true);
            $table->boolean('is_case_study')->default(false);
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('website_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('page_type')->default('general'); // core, service, immigration, legal_policy
            $table->string('title');
            $table->string('title_gu')->nullable();
            $table->string('h1_heading')->nullable();
            $table->string('h1_heading_gu')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('subtitle_gu')->nullable();
            $table->longText('body_content')->nullable();
            $table->longText('body_content_gu')->nullable();
            $table->json('faqs')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('schema_type')->default('LegalService');
            $table->string('image_alt_text')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_pages');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('whatsapp_logs');
        Schema::dropIfExists('email_logs');
    }
};
