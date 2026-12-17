<?php

use Database\Seeders\MessageTemplateSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('message_templates')) {
            (new MessageTemplateSeeder())->run();
        }
    }

    public function down(): void
    {
        // One-way template refresh
    }
};
