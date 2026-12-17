<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_id')->unique();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('enquiry_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_advocate_id')->nullable()->constrained('advocates')->nullOnDelete();
            $table->string('case_number')->nullable()->index();
            $table->string('title');
            $table->string('case_category')->index();
            $table->string('court_authority')->nullable();
            $table->string('state')->nullable()->index();
            $table->string('city')->nullable();
            $table->date('case_registration_date')->nullable();
            $table->string('current_status')->default('open')->index(); // open, active, pending, hearing_scheduled, completed, closed
            $table->date('next_hearing_date')->nullable()->index();
            $table->text('important_deadlines')->nullable();
            $table->text('internal_notes')->nullable();
            $table->text('case_summary')->nullable();
            $table->timestamps();
        });

        Schema::create('case_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('advocate_id')->nullable()->constrained('advocates')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('assignment_role')->default('lead_advocate');
            $table->boolean('is_active')->default(true);
            $table->text('collaboration_notes')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();
        });

        Schema::create('case_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('updated_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('update_datetime');
            $table->string('previous_status')->nullable();
            $table->string('new_status');
            $table->text('work_completed');
            $table->text('next_action')->nullable();
            $table->date('next_hearing_date')->nullable();
            $table->json('supporting_documents')->nullable();
            $table->boolean('is_client_visible')->default(true);
            $table->text('internal_notes')->nullable();
            $table->string('email_delivery_status')->default('not_sent');
            $table->string('whatsapp_delivery_status')->default('not_sent');
            $table->timestamps();
        });

        Schema::create('case_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('document_category')->default('general');
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->boolean('is_client_visible')->default(false);
            $table->boolean('is_client_requested')->default(false);
            $table->text('extracted_text')->nullable();
            $table->text('ai_summary')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_documents');
        Schema::dropIfExists('case_updates');
        Schema::dropIfExists('case_assignments');
        Schema::dropIfExists('cases');
    }
};
