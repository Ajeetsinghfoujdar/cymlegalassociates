<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\SiteSetting;
use App\Models\WebsitePage;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    private const LOCATIONS = ['header', 'footer_col_1', 'footer_col_2', 'footer_col_3'];

    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $location = (string) $request->query('location', 'header');
        if (! in_array($location, self::LOCATIONS, true)) {
            $location = 'header';
        }

        $menuItems = MenuItem::where('location', $location)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $pages = WebsitePage::where('is_published', true)
            ->orderBy('page_type')
            ->orderBy('title')
            ->get();

        $footerTitles = [
            'footer_col_1' => SiteSetting::footerColumnTitle(1),
            'footer_col_2' => SiteSetting::footerColumnTitle(2),
            'footer_col_3' => SiteSetting::footerColumnTitle(3),
        ];

        return view('admin.menus', compact('menuItems', 'pages', 'location', 'footerTitles'));
    }

    public function storeCustom(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'location' => ['nullable', 'in:header,footer_col_1,footer_col_2,footer_col_3'],
            'label' => ['required', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:255'],
            'open_in_new_tab' => ['nullable', 'boolean'],
        ]);

        $location = $validated['location'] ?? 'header';
        $rawUrl = trim((string) ($validated['url'] ?? ''));
        if ($rawUrl === '') {
            $rawUrl = $this->autoUrlFromLabel($validated['label']);
        } elseif (! str_starts_with($rawUrl, 'http://') && ! str_starts_with($rawUrl, 'https://') && ! str_starts_with($rawUrl, '#') && ! str_starts_with($rawUrl, '/')) {
            $rawUrl = '/' . $rawUrl;
        }

        $item = MenuItem::create([
            'location' => $location,
            'label' => trim($validated['label']),
            'url' => $rawUrl,
            'sort_order' => (int) (MenuItem::where('location', $location)->max('sort_order') ?? 0) + 1,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'is_active' => true,
        ]);

        AuditLogger::log('menu_item_added', MenuItem::class, $item->id, "Added menu item '{$item->label}' to {$location}");

        return redirect()->route('admin.menus.index', ['location' => $location])
            ->with('status', "Added '{$item->label}' to menu.");
    }

    public function storePages(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'location' => ['nullable', 'in:header,footer_col_1,footer_col_2,footer_col_3'],
            'page_ids' => ['required', 'array', 'min:1'],
            'page_ids.*' => ['exists:website_pages,id'],
        ]);

        $location = $validated['location'] ?? 'header';
        $nextOrder = (int) (MenuItem::where('location', $location)->max('sort_order') ?? 0) + 1;
        $pages = WebsitePage::whereIn('id', $validated['page_ids'])->get();

        foreach ($pages as $page) {
            MenuItem::create([
                'location' => $location,
                'label' => $page->title,
                'url' => '/' . ($page->slug === 'home' ? '' : $page->slug),
                'sort_order' => $nextOrder++,
                'open_in_new_tab' => false,
                'is_active' => true,
            ]);
        }

        AuditLogger::log('menu_pages_added', MenuItem::class, null, 'Added ' . $pages->count() . " page(s) to {$location}.");

        return redirect()->route('admin.menus.index', ['location' => $location])
            ->with('status', $pages->count() . ' page(s) added to menu.');
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:255'],
            'open_in_new_tab' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldSlug = trim((string) $menuItem->url, '/');
        $rawUrl = trim((string) ($validated['url'] ?? ''));
        if ($rawUrl === '') {
            $rawUrl = $this->autoUrlFromLabel($validated['label']);
        } elseif (! str_starts_with($rawUrl, 'http://') && ! str_starts_with($rawUrl, 'https://') && ! str_starts_with($rawUrl, '#') && ! str_starts_with($rawUrl, '/')) {
            $rawUrl = '/' . $rawUrl;
        }

        $menuItem->update([
            'label' => trim($validated['label']),
            'url' => $rawUrl,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $menuItem->is_active,
        ]);

        $newSlug = trim($rawUrl, '/');
        if ($oldSlug !== '' && $newSlug !== '' && $oldSlug !== $newSlug && preg_match('/^[A-Za-z0-9\-]+$/', $newSlug)) {
            $dedicatedRoutes = ['lawyer-network', 'register-as-an-advocate', 'online-legal-consultation', 'contact-us', 'seminars-events'];
            $aliases = SiteSetting::pageSlugAliases();
            $targetSlug = WebsitePage::where('slug', $oldSlug)->value('slug')
                ?? ($aliases[$oldSlug] ?? null)
                ?? (in_array($oldSlug, $dedicatedRoutes, true) ? $oldSlug : null);

            if ($targetSlug) {
                SiteSetting::registerPageSlugAlias($newSlug, $targetSlug);
            }
        }

        AuditLogger::log('menu_item_updated', MenuItem::class, $menuItem->id, "Updated menu item '{$menuItem->label}'");

        return redirect()->route('admin.menus.index', ['location' => $menuItem->location])
            ->with('status', "Menu item '{$menuItem->label}' updated.");
    }

    private function autoUrlFromLabel(string $label): string
    {
        $slug = Str::slug($label);

        return ($slug === '' || $slug === 'home') ? '/' : '/' . $slug;
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'location' => ['nullable', 'in:header,footer_col_1,footer_col_2,footer_col_3'],
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['integer', 'exists:menu_items,id'],
        ]);

        foreach ($validated['ordered_ids'] as $index => $id) {
            MenuItem::where('id', $id)->update(['sort_order' => $index + 1]);
        }

        AuditLogger::log('menu_reordered', MenuItem::class, null, 'Updated menu drag-and-drop order.');

        if ($request->expectsJson()) {
            return response()->json(['status' => 'Menu order saved.']);
        }

        return redirect()->route('admin.menus.index', ['location' => $validated['location'] ?? 'header'])
            ->with('status', 'Menu order saved.');
    }

    public function updateFooterTitle(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'location' => ['required', 'in:footer_col_1,footer_col_2,footer_col_3'],
            'section_title' => ['required', 'string', 'max:120'],
        ]);

        $location = $validated['location'];
        SiteSetting::setValue("{$location}_title", trim($validated['section_title']));

        AuditLogger::log('footer_section_title_updated', SiteSetting::class, null, "Updated {$location} title to '{$validated['section_title']}'");

        return redirect()->route('admin.menus.index', ['location' => $location])
            ->with('status', "Footer section title updated to '{$validated['section_title']}'.");
    }

    public function destroy(Request $request, MenuItem $menuItem): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $label = $menuItem->label;
        $location = $menuItem->location;
        $id = $menuItem->id;
        $menuItem->delete();

        AuditLogger::log('menu_item_deleted', MenuItem::class, $id, "Removed menu item '{$label}'");

        return redirect()->route('admin.menus.index', ['location' => $location])
            ->with('status', "Removed '{$label}' from menu.");
    }
}
