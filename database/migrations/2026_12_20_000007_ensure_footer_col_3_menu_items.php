<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menu_items')) {
            return;
        }

        $now = now();
        $defaults = [
            ['label' => 'About Us', 'url' => '/about-us', 'sort_order' => 1],
            ['label' => 'Founders & Leadership', 'url' => '/founder-leadership', 'sort_order' => 2],
            ['label' => 'Industry Sectors', 'url' => '/sectors', 'sort_order' => 3],
            ['label' => 'Register as an Advocate', 'url' => '/register-as-an-advocate', 'sort_order' => 4],
            ['label' => 'Success Stories / Case Studies', 'url' => '/success-stories', 'sort_order' => 5],
            ['label' => 'FAQ', 'url' => '/faq', 'sort_order' => 6],
            ['label' => 'Privacy Policy', 'url' => '/privacy-policy', 'sort_order' => 7],
            ['label' => 'Terms & Conditions', 'url' => '/terms-conditions', 'sort_order' => 8],
            ['label' => 'Disclaimer', 'url' => '/disclaimer', 'sort_order' => 9],
            ['label' => 'Careers', 'url' => '/careers', 'sort_order' => 10],
            ['label' => 'Contact Us', 'url' => '/contact-us', 'sort_order' => 11],
        ];

        $existingUrls = DB::table('menu_items')
            ->where('location', 'footer_col_3')
            ->pluck('url')
            ->map(fn ($u) => '/' . ltrim((string) $u, '/'))
            ->all();

        foreach ($defaults as $item) {
            if (! in_array($item['url'], $existingUrls, true)) {
                DB::table('menu_items')->insert([
                    'location' => 'footer_col_3',
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'sort_order' => $item['sort_order'],
                    'open_in_new_tab' => false,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('menu_items')
                    ->where('location', 'footer_col_3')
                    ->whereIn('url', [$item['url'], ltrim($item['url'], '/')])
                    ->update(['sort_order' => $item['sort_order']]);
            }
        }
    }

    public function down(): void
    {
        // Preserve admin menu items cleanly on rollback
    }
};
