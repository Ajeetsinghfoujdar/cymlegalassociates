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

        // Remove standalone "Sectors" header menu link so the Sectors mega-menu attaches directly under "Legal expertise"
        DB::table('menu_items')
            ->where('location', 'header')
            ->where(function ($q) {
                $q->where('url', '/sectors')
                    ->orWhere('url', 'sectors')
                    ->orWhere('label', 'Sectors');
            })
            ->delete();
    }

    public function down(): void
    {
        //
    }
};
