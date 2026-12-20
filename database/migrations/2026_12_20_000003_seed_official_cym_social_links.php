<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $defaults = [
            'social_linkedin' => 'https://www.linkedin.com/company/cym-legal-associates',
            'social_instagram' => 'https://www.instagram.com/cymlegalassociates',
            'social_facebook' => 'https://www.facebook.com/cymlegalassociates',
            'social_youtube' => 'https://www.youtube.com/@cymlegalassociates',
            'social_x' => 'https://x.com/cymlegalassociates',
            'social_threads' => 'https://www.threads.net/@cymlegalassociates',
            'social_telegram' => 'https://t.me/cymlegalassociates',
        ];

        foreach ($defaults as $key => $url) {
            SiteSetting::setValue($key, $url);
        }
    }

    public function down(): void
    {
        // Keep configured links
    }
};
