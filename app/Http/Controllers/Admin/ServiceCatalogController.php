<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalService;
use App\Models\ServiceCategory;
use App\Models\ServiceSubCategory;
use App\Models\SiteSetting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceCatalogController extends Controller
{
    public const ICON_OPTIONS = [
        'family-law' => 'Family & Matrimonial',
        'criminal-law' => 'Criminal / Cyber Defense',
        'civil-law' => 'Civil & Consumer Law',
        'property-revenue-matters' => 'Property & Real Estate',
        'fraud-financial-disputes' => 'Banking, Tax & Financial',
        'nri-legal-services' => 'International / NRI',
        'legal-documentation' => 'Contracts, Labour & Documentation',
        'notary-attestation-assistance' => 'Corporate & Notary Compliance',
        'affidavit-certificate-assistance' => 'IPR, Certificates & Affidavits',
        'passport-police-clearance-assistance' => 'Clearance & Regulatory',
        'immigration-services' => 'Immigration & Visas',
        'legal-services' => 'Arbitration & General Legal',
    ];

    public function index(Request $request): View
    {
        $this->authorizeCms($request);

        $categories = ServiceCategory::withCount(['subCategories', 'services'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $subCategories = ServiceSubCategory::with('category')
            ->withCount('services')
            ->when($request->filled('category_id'), fn ($q) => $q->where('service_category_id', (int) $request->input('category_id')))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $services = LegalService::with(['category', 'subCategory'])
            ->when($request->filled('category_id'), fn ($q) => $q->where('service_category_id', (int) $request->input('category_id')))
            ->when($request->filled('sub_category_id'), fn ($q) => $q->where('service_sub_category_id', (int) $request->input('sub_category_id')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . trim((string) $request->input('q')) . '%';
                $q->where(fn ($sub) => $sub->where('title', 'like', $s)->orWhere('short_description', 'like', $s));
            })
            ->orderBy('service_category_id')
            ->orderBy('service_sub_category_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.services.index', compact('categories', 'subCategories', 'services'));
    }

    public function createService(Request $request): View
    {
        $this->authorizeCms($request);

        $categories = ServiceCategory::with('subCategories')->orderBy('sort_order')->orderBy('id')->get();
        $service = new LegalService(['is_active' => true, 'sort_order' => 0]);

        return view('admin.services.service-form', compact('categories', 'service'));
    }

    public function storeService(Request $request): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'service_sub_category_id' => ['required', 'exists:service_sub_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'content_html' => ['nullable', 'string', 'max:20000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $subCategory = ServiceSubCategory::where('id', $validated['service_sub_category_id'])
            ->where('service_category_id', $validated['service_category_id'])
            ->firstOrFail();

        $baseSlug = Str::slug(($validated['slug'] ?? null) ?: ($subCategory->slug . '-' . $validated['title']));
        $slug = $this->uniqueSlug(LegalService::class, $baseSlug);

        $service = LegalService::create([
            'service_category_id' => (int) $validated['service_category_id'],
            'service_sub_category_id' => $subCategory->id,
            'title' => trim($validated['title']),
            'slug' => $slug,
            'short_description' => $validated['short_description'] ?? null,
            'content_html' => $validated['content_html'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLogger::log('legal_service_created', LegalService::class, $service->id, "Created service '{$service->title}'");
        SiteSetting::setValue('home_stats_locked', '0');

        return redirect()->route('admin.services.index')
            ->with('status', "Service '{$service->title}' created successfully.");
    }

    public function editService(Request $request, LegalService $service): View
    {
        $this->authorizeCms($request);
        $categories = ServiceCategory::with('subCategories')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.services.service-form', compact('categories', 'service'));
    }

    public function updateService(Request $request, LegalService $service): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'service_sub_category_id' => ['required', 'exists:service_sub_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'content_html' => ['nullable', 'string', 'max:20000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $subCategory = ServiceSubCategory::where('id', $validated['service_sub_category_id'])
            ->where('service_category_id', $validated['service_category_id'])
            ->firstOrFail();

        $baseSlug = Str::slug(($validated['slug'] ?? null) ?: $service->slug);
        $slug = $this->uniqueSlug(LegalService::class, $baseSlug, $service->id);

        $service->update([
            'service_category_id' => (int) $validated['service_category_id'],
            'service_sub_category_id' => $subCategory->id,
            'title' => trim($validated['title']),
            'slug' => $slug,
            'short_description' => $validated['short_description'] ?? null,
            'content_html' => $validated['content_html'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        AuditLogger::log('legal_service_updated', LegalService::class, $service->id, "Updated service '{$service->title}'");

        return redirect()->route('admin.services.edit', $service)
            ->with('status', "Service '{$service->title}' updated.");
    }

    public function destroyService(Request $request, LegalService $service): RedirectResponse
    {
        $this->authorizeCms($request);
        $title = $service->title;
        $service->delete();
        AuditLogger::log('legal_service_deleted', LegalService::class, null, "Deleted service '{$title}'");

        return redirect()->route('admin.services.index')->with('status', "Service '{$title}' deleted.");
    }

    // --- Parent Categories ---

    public function categories(Request $request): View
    {
        $this->authorizeCms($request);

        $categories = ServiceCategory::withCount(['subCategories', 'services'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $editing = $request->filled('edit')
            ? ServiceCategory::find((int) $request->input('edit'))
            : null;

        $iconOptions = self::ICON_OPTIONS;

        return view('admin.services.categories', compact('categories', 'editing', 'iconOptions'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'icon_key' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'overview_html' => ['nullable', 'string', 'max:20000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = $this->uniqueSlug(ServiceCategory::class, Str::slug(($validated['slug'] ?? null) ?: $validated['name']));

        $category = ServiceCategory::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'icon_key' => $validated['icon_key'] ?? 'legal-services',
            'short_description' => $validated['short_description'] ?? null,
            'overview_html' => $validated['overview_html'] ?? null,
            'meta_title' => ($validated['meta_title'] ?? null) ?: ($validated['name'] . ' | CYM Legal Associates'),
            'meta_description' => ($validated['meta_description'] ?? null) ?: ($validated['short_description'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? ((int) ServiceCategory::max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLogger::log('service_category_created', ServiceCategory::class, $category->id, "Created parent category '{$category->name}'");
        SiteSetting::setValue('home_stats_locked', '0');

        return redirect()->route('admin.services.categories')->with('status', "Parent Category '{$category->name}' added.");
    }

    public function updateCategory(Request $request, ServiceCategory $category): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'icon_key' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'overview_html' => ['nullable', 'string', 'max:20000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = $this->uniqueSlug(ServiceCategory::class, Str::slug(($validated['slug'] ?? null) ?: $category->slug), $category->id);

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'icon_key' => $validated['icon_key'] ?? $category->icon_key,
            'short_description' => $validated['short_description'] ?? null,
            'overview_html' => $validated['overview_html'] ?? null,
            'meta_title' => $validated['meta_title'] ?? $category->meta_title,
            'meta_description' => $validated['meta_description'] ?? $category->meta_description,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        AuditLogger::log('service_category_updated', ServiceCategory::class, $category->id, "Updated parent category '{$category->name}'");

        return redirect()->route('admin.services.categories')->with('status', "Parent Category '{$category->name}' updated.");
    }

    public function destroyCategory(Request $request, ServiceCategory $category): RedirectResponse
    {
        $this->authorizeCms($request);
        $name = $category->name;
        $category->delete();
        AuditLogger::log('service_category_deleted', ServiceCategory::class, null, "Deleted parent category '{$name}'");

        return redirect()->route('admin.services.categories')->with('status', "Parent Category '{$name}' removed.");
    }

    // --- Sub Categories ---

    public function subCategories(Request $request): View
    {
        $this->authorizeCms($request);

        $categories = ServiceCategory::orderBy('sort_order')->orderBy('id')->get();
        $subCategories = ServiceSubCategory::with('category')
            ->withCount('services')
            ->when($request->filled('category_id'), fn ($q) => $q->where('service_category_id', (int) $request->input('category_id')))
            ->orderBy('service_category_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $editing = $request->filled('edit')
            ? ServiceSubCategory::find((int) $request->input('edit'))
            : null;

        return view('admin.services.sub-categories', compact('categories', 'subCategories', 'editing'));
    }

    public function storeSubCategory(Request $request): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category = ServiceCategory::findOrFail($validated['service_category_id']);
        $slug = $this->uniqueSlug(ServiceSubCategory::class, Str::slug($category->slug . '-' . $validated['name']));

        $subCategory = ServiceSubCategory::create([
            'service_category_id' => $category->id,
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? ((int) $category->subCategories()->max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLogger::log('service_sub_category_created', ServiceSubCategory::class, $subCategory->id, "Created sub-category '{$subCategory->name}'");

        return redirect()->route('admin.services.sub-categories', ['category_id' => $category->id])
            ->with('status', "Sub Category '{$subCategory->name}' added under {$category->name}.");
    }

    public function updateSubCategory(Request $request, ServiceSubCategory $subCategory): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $subCategory->update([
            'service_category_id' => (int) $validated['service_category_id'],
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        AuditLogger::log('service_sub_category_updated', ServiceSubCategory::class, $subCategory->id, "Updated sub-category '{$subCategory->name}'");

        return redirect()->route('admin.services.sub-categories')
            ->with('status', "Sub Category '{$subCategory->name}' updated.");
    }

    public function destroySubCategory(Request $request, ServiceSubCategory $subCategory): RedirectResponse
    {
        $this->authorizeCms($request);
        $name = $subCategory->name;
        $subCategory->delete();
        AuditLogger::log('service_sub_category_deleted', ServiceSubCategory::class, null, "Deleted sub-category '{$name}'");

        return redirect()->route('admin.services.sub-categories')->with('status', "Sub Category '{$name}' deleted.");
    }

    private function authorizeCms(Request $request): void
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);
    }

    private function uniqueSlug(string $modelClass, string $baseSlug, ?int $ignoreId = null): string
    {
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'service';
        $slug = $baseSlug;
        $i = 2;

        while (
            $modelClass::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $i++;
        }

        return $slug;
    }
}
