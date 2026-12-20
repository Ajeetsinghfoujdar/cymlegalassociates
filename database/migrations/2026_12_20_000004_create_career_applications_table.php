<?php

use App\Models\MenuItem;
use App\Models\WebsitePage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('career_applications')) {
            Schema::create('career_applications', function (Blueprint $table) {
                $table->id();
                $table->string('application_code')->unique();
                $table->string('full_name');
                $table->string('email')->index();
                $table->string('whatsapp_number', 40);
                $table->string('city', 120);
                $table->string('position');
                $table->string('qualification_experience')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->text('cover_note')->nullable();
                $table->string('cv_path')->nullable();
                $table->string('cv_original_name')->nullable();
                $table->string('status', 30)->default('new')->index();
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('website_pages')) {
            WebsitePage::updateOrCreate(
                ['slug' => 'careers'],
                [
                    'title' => 'Careers',
                    'page_type' => 'core',
                    'meta_title' => 'Careers at CYM Legal Associates | Join Our Legal & Support Team',
                    'meta_description' => 'Explore legal associate, advocate, internship, and immigration coordinator opportunities at CYM Legal Associates (Chavda • Yagnik • Modi).',
                    'h1_heading' => 'Careers at CYM Legal Associates',
                    'subtitle' => 'Build your career in litigation, NRI legal services, corporate documentation, and global immigration coordination.',
                    'body_content' => '<p>CYM Legal Associates (Chavda • Yagnik • Modi) welcomes driven legal professionals, junior advocates, interns, and legal coordinators who value thorough preparation, ethical practice, and structured client communication.</p><p>Submit your application below to be considered for current or upcoming openings. Uploading a CV is optional.</p>',
                    'schema_type' => 'WebPage',
                    'is_published' => true,
                ]
            );
        }

        if (Schema::hasTable('menu_items')) {
            $blogHeader = MenuItem::where('location', 'header')
                ->where(fn ($q) => $q->where('url', 'like', '%blog%')->orWhere('label', 'like', '%Blog%'))
                ->orderBy('sort_order')
                ->first();

            $careerSortOrder = $blogHeader ? ($blogHeader->sort_order + 1) : ((MenuItem::where('location', 'header')->max('sort_order') ?? 0) + 1);

            // Shift any header items currently at or after $careerSortOrder so Careers sits immediately after Blog
            $existingHeaderCareer = MenuItem::where('location', 'header')->where('url', '/careers')->first();
            if (! $existingHeaderCareer) {
                MenuItem::where('location', 'header')
                    ->where('sort_order', '>=', $careerSortOrder)
                    ->increment('sort_order');

                MenuItem::create([
                    'label' => 'Careers',
                    'url' => '/careers',
                    'location' => 'header',
                    'sort_order' => $careerSortOrder,
                    'is_active' => true,
                    'open_in_new_tab' => false,
                ]);
            }

            if (! MenuItem::where('location', 'footer_col_3')->where('url', '/careers')->exists()) {
                $maxFooterSort = MenuItem::where('location', 'footer_col_3')->max('sort_order') ?? 0;
                MenuItem::create([
                    'label' => 'Careers',
                    'url' => '/careers',
                    'location' => 'footer_col_3',
                    'sort_order' => $maxFooterSort + 1,
                    'is_active' => true,
                    'open_in_new_tab' => false,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('career_applications');
    }
};
