<?php

use App\Models\ServiceCategory;
use Database\Seeders\LegalServiceCatalogSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('service_categories') && ServiceCategory::count() === 0) {
            (new LegalServiceCatalogSeeder())->run();
        }
    }

    public function down(): void
    {
        // Preserves catalog data on rollback
    }
};
