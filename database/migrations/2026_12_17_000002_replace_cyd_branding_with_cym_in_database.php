<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $replacements = [
            'CYD Legal Association' => 'CYM Legal Associates',
            'CYD Legal Associates' => 'CYM Legal Associates',
            'CYD Legal' => 'CYM Legal',
            'cydlegalassociation.com' => 'cymlegalassociates.com',
            'cydlegalassociates.com' => 'cymlegalassociates.com',
            'cydlegal.' => 'cymlegalassociates.',
            'CYD CRM' => 'CYM CRM',
            'CYD Portal' => 'CYM Portal',
            'CYD-' => 'CYM-',
            'cyd_' => 'cym_',
        ];

        $tableColumns = [
            'website_pages' => ['title', 'h1_heading', 'subtitle', 'meta_title', 'meta_description', 'body_content'],
            'message_templates' => ['email_subject', 'email_body', 'whatsapp_body'],
            'site_settings' => ['value'],
            'blogs' => ['title', 'excerpt', 'content', 'meta_title', 'meta_description'],
            'testimonials' => ['quote', 'case_summary'],
            'users' => ['name', 'email'],
            'menu_items' => ['label'],
            'home_sliders' => ['eyebrow', 'title', 'subtitle'],
            'practice_areas' => ['name', 'description'],
            'seminars' => ['title', 'description', 'speaker_name', 'venue'],
            'enquiries' => ['enquiry_code'],
            'advocates' => ['registration_number', 'email'],
            'clients' => ['client_code', 'email'],
            'cases' => ['case_id'],
            'email_logs' => ['subject', 'body', 'recipient_email'],
            'whatsapp_logs' => ['message_body'],
        ];

        foreach ($tableColumns as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach ($columns as $col) {
                if (! Schema::hasColumn($table, $col)) {
                    continue;
                }
                foreach ($replacements as $from => $to) {
                    DB::table($table)
                        ->where($col, 'like', "%{$from}%")
                        ->update([$col => DB::raw("REPLACE(`{$col}`, " . DB::getPdo()->quote($from) . ', ' . DB::getPdo()->quote($to) . ')')]);
                }
            }
        }
    }

    public function down(): void
    {
        // One-way brand standardization from CYD -> CYM
    }
};
