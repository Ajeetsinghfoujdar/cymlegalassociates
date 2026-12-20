<?php

use App\Models\MenuItem;
use App\Models\Sector;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('sectors')) {
            Schema::create('sectors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('short_description')->nullable();
                $table->longText('overview_html')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        $sectorNames = [
            'Agriculture and Forestry',
            'Banking and Financial Services',
            'Capital Markets and Securities',
            'Construction and Engineering',
            'Defence and Internal Security',
            'Education',
            'Energy - Power & Hydrocarbons',
            'Hospitality, Tourism & Retail',
            'Insurance & Pension',
            'Investment Funds & Assets Management',
            'Life Sciences, Healthcare & Pharma',
            'Manufacturing',
            'Mines & Minerals',
            'Non Governmental Sector',
            'Real Estate',
            'Services',
            'Technology, Media & Sports',
            'Telecommunications & Broadcasting',
            'Transportation & Logistics',
            'Urban Infrastructure, Smart Cities and Public Procurement',
        ];

        foreach ($sectorNames as $idx => $name) {
            $slug = Str::slug($name);
            Sector::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'short_description' => "Strategic legal advisory, regulatory compliance, contract drafting, and dispute resolution tailored for the {$name} sector.",
                    'overview_html' => "<p>CYM Legal Associates (Chavda • Yagnik • Modi) advises enterprises, investors, institutions, and promoters operating across <strong>{$name}</strong>.</p><p>Our sector desk supports commercial agreements, statutory approvals, litigation &amp; arbitration, regulatory compliance, and cross-border documentation across India and international jurisdictions.</p>",
                    'meta_title' => "{$name} | Sectors | CYM Legal Associates",
                    'meta_description' => "Legal and regulatory advisory for {$name} by CYM Legal Associates.",
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        if (Schema::hasTable('menu_items') && ! MenuItem::where('location', 'header')->where('url', '/sectors')->exists()) {
            $afterItem = MenuItem::where('location', 'header')
                ->where(fn ($q) => $q->where('label', 'like', '%Other Service%')->orWhere('label', 'like', '%expertise%')->orWhere('url', '/legal-services'))
                ->orderByDesc('sort_order')
                ->first();

            $targetSort = $afterItem ? ($afterItem->sort_order + 1) : 4;

            MenuItem::where('location', 'header')
                ->where('sort_order', '>=', $targetSort)
                ->increment('sort_order');

            MenuItem::create([
                'label' => 'Sectors',
                'url' => '/sectors',
                'location' => 'header',
                'sort_order' => $targetSort,
                'is_active' => true,
                'open_in_new_tab' => false,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sectors');
    }
};
