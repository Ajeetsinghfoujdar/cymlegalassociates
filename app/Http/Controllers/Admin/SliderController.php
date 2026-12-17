<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSlider;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $sliders = HomeSlider::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.sliders', compact('sliders'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'badge_text' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:6144'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('sliders', 'public')
            : null;

        $slider = HomeSlider::create([
            'badge_text' => $validated['badge_text'] ?? null,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? (HomeSlider::max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLogger::log('slider_created', HomeSlider::class, $slider->id, "Created homepage slider '{$slider->title}'");

        return back()->with('status', "Slide '{$slider->title}' added to homepage slider.");
    }

    public function update(Request $request, HomeSlider $slider): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'badge_text' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:6144'],
            'is_active' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $imagePath = $slider->image_path;
        if ($request->boolean('remove_image') && $imagePath) {
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = null;
        }
        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('sliders', 'public');
        }

        $slider->update([
            'badge_text' => $validated['badge_text'] ?? null,
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? $slider->sort_order),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $slider->is_active,
        ]);

        AuditLogger::log('slider_updated', HomeSlider::class, $slider->id, "Updated homepage slider '{$slider->title}'");

        return back()->with('status', "Slide '{$slider->title}' updated.");
    }

    public function destroy(Request $request, HomeSlider $slider): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        if ($slider->image_path && Storage::disk('public')->exists($slider->image_path)) {
            Storage::disk('public')->delete($slider->image_path);
        }

        $title = $slider->title;
        $id = $slider->id;
        $slider->delete();

        AuditLogger::log('slider_deleted', HomeSlider::class, $id, "Deleted homepage slider '{$title}'");

        return back()->with('status', "Slide '{$title}' removed.");
    }
}
