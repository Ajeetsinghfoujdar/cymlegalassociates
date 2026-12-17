<?php

use App\Models\Blog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('blog_categories')) {
            Schema::create('blog_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('blog_categories')) {
            $defaults = [
                ['name' => 'Legal Updates', 'slug' => 'legal-updates', 'description' => 'Statutory changes, court rulings, and procedural legal updates.', 'sort_order' => 1],
                ['name' => 'News & Announcements', 'slug' => 'news-and-announcements', 'description' => 'CYM Legal Associates news, seminars, and firm announcements.', 'sort_order' => 2],
                ['name' => 'Case Studies', 'slug' => 'case-studies', 'description' => 'Detailed legal coordination and matter case studies.', 'sort_order' => 3],
            ];

            foreach ($defaults as $item) {
                DB::table('blog_categories')->updateOrInsert(
                    ['slug' => $item['slug']],
                    array_merge($item, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
                );
            }

            if (Schema::hasTable('blogs')) {
                $existingCategories = Blog::query()->distinct()->pluck('category')->filter();
                foreach ($existingCategories as $catName) {
                    $slug = Str::slug($catName);
                    if ($slug !== '' && ! DB::table('blog_categories')->where('name', $catName)->exists()) {
                        DB::table('blog_categories')->insert([
                            'name' => $catName,
                            'slug' => $slug,
                            'description' => null,
                            'sort_order' => 10,
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }
};
