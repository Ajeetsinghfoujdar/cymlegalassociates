<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('enquiries', 'opened_at')) {
            Schema::table('enquiries', function (Blueprint $table) {
                $table->timestamp('opened_at')->nullable()->after('status');
            });

            DB::table('enquiries')
                ->where('status', '!=', 'new')
                ->whereNull('opened_at')
                ->update(['opened_at' => DB::raw('COALESCE(updated_at, created_at, CURRENT_TIMESTAMP)')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('enquiries', 'opened_at')) {
            Schema::table('enquiries', function (Blueprint $table) {
                $table->dropColumn('opened_at');
            });
        }
    }
};
