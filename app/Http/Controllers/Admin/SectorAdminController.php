<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sector;
use App\Models\SiteSetting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SectorAdminController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeCms($request);

        $sectors = Sector::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->input('q') . '%';
                $q->where(fn ($sub) => $sub->where('name', 'like', $s)->orWhere('slug', 'like', $s));
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.sectors.index', compact('sectors'));
    }

    public function create(Request $request): View
    {
        $this->authorizeCms($request);

        $sector = new Sector([
            'is_active' => true,
            'sort_order' => (int) Sector::max('sort_order') + 1,
        ]);

        return view('admin.sectors.form', compact('sector'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'overview_html' => ['nullable', 'string', 'max:30000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = $this->uniqueSlug(Str::slug(($validated['slug'] ?? null) ?: $validated['name']));

        $sector = Sector::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'short_description' => $validated['short_description'] ?? null,
            'overview_html' => $validated['overview_html'] ?? null,
            'meta_title' => ($validated['meta_title'] ?? null) ?: ($validated['name'] . ' | Sectors | CYM Legal Associates'),
            'meta_description' => ($validated['meta_description'] ?? null) ?: ($validated['short_description'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        SiteSetting::setValue('home_stats_locked', '0');
        AuditLogger::log('sector_created', Sector::class, $sector->id, "Created sector '{$sector->name}'");

        return redirect()->route('admin.sectors.index')->with('status', "Sector '{$sector->name}' created and added to the website Sectors menu.");
    }

    public function edit(Request $request, Sector $sector): View
    {
        $this->authorizeCms($request);

        return view('admin.sectors.form', compact('sector'));
    }

    public function update(Request $request, Sector $sector): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'overview_html' => ['nullable', 'string', 'max:30000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = $this->uniqueSlug(Str::slug(($validated['slug'] ?? null) ?: $sector->slug), $sector->id);

        $sector->update([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'short_description' => $validated['short_description'] ?? null,
            'overview_html' => $validated['overview_html'] ?? null,
            'meta_title' => ($validated['meta_title'] ?? null) ?: ($validated['name'] . ' | Sectors | CYM Legal Associates'),
            'meta_description' => ($validated['meta_description'] ?? null) ?: ($validated['short_description'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        SiteSetting::setValue('home_stats_locked', '0');
        AuditLogger::log('sector_updated', Sector::class, $sector->id, "Updated sector '{$sector->name}'");

        return redirect()->route('admin.sectors.edit', $sector)->with('status', "Sector '{$sector->name}' updated.");
    }

    public function destroy(Request $request, Sector $sector): RedirectResponse
    {
        $this->authorizeCms($request);

        $name = $sector->name;
        $sectorId = $sector->id;
        $sector->delete();

        SiteSetting::setValue('home_stats_locked', '0');
        AuditLogger::log('sector_deleted', Sector::class, $sectorId, "Deleted sector '{$name}'");

        return redirect()->route('admin.sectors.index')->with('status', "Sector '{$name}' deleted.");
    }

    private function authorizeCms(Request $request): void
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);
    }

    private function uniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $baseSlug ?: 'sector-' . Str::random(5);
        $candidate = $slug;
        $i = 1;

        while (
            Sector::where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $slug . '-' . (++$i);
        }

        return $candidate;
    }
}
