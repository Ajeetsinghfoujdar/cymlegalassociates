<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RbacSeeder::class,
            WebsitePageSeeder::class,
            LegalServiceCatalogSeeder::class,
            MessageTemplateSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
