<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            SiteSetting::setValue('home_stats_locked', '0');
        }
    }

    public function down(): void
    {
        // Keep dynamic counters enabled
    }
};
