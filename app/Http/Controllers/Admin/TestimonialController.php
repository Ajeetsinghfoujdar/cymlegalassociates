<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $filter = $request->query('type', 'all');
        $search = trim((string) $request->query('q', ''));

        $testimonials = Testimonial::query()
            ->when($filter === 'stories', fn ($q) => $q->where('is_case_study', true))
            ->when($filter === 'testimonials', fn ($q) => $q->where('is_case_study', false))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('client_name', 'like', "%{$search}%")
                ->orWhere('service_category', 'like', "%{$search}%")
                ->orWhere('client_location', 'like', "%{$search}%")
                ->orWhere('quote', 'like', "%{$search}%")))
            ->latest()
            ->get();

        return view('admin.testimonials', compact('testimonials', 'filter', 'search'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $testimonial = new Testimonial([
            'rating' => 5,
            'is_case_study' => $request->query('type') !== 'testimonials',
            'client_consent_given' => true,
            'is_published' => true,
        ]);

        return view('admin.testimonials-editor', compact('testimonial'));
    }

    public function edit(Request $request, Testimonial $testimonial): View
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        return view('admin.testimonials-editor', compact('testimonial'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'client_location' => ['nullable', 'string', 'max:255'],
            'service_category' => ['required', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:15000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'is_case_study' => ['nullable', 'boolean'],
            'client_consent_given' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $item = Testimonial::create([
            'client_name' => trim($validated['client_name']),
            'client_location' => trim((string) ($validated['client_location'] ?? '')),
            'service_category' => trim($validated['service_category']),
            'quote' => trim($validated['quote']),
            'rating' => (int) $validated['rating'],
            'is_case_study' => $request->boolean('is_case_study'),
            'client_consent_given' => $request->boolean('client_consent_given', true),
            'is_published' => $request->boolean('is_published', true),
        ]);

        AuditLogger::log('testimonial_created', Testimonial::class, $item->id, "Added story/testimonial for {$item->client_name}");

        return redirect()->route('admin.testimonials.edit', $item)
            ->with('status', ($item->is_case_study ? 'Success story' : 'Testimonial') . " for '{$item->client_name}' published.");
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'client_location' => ['nullable', 'string', 'max:255'],
            'service_category' => ['required', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:15000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'is_case_study' => ['nullable', 'boolean'],
            'client_consent_given' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $testimonial->update([
            'client_name' => trim($validated['client_name']),
            'client_location' => trim((string) ($validated['client_location'] ?? '')),
            'service_category' => trim($validated['service_category']),
            'quote' => trim($validated['quote']),
            'rating' => (int) $validated['rating'],
            'is_case_study' => $request->has('is_case_study') ? $request->boolean('is_case_study') : $testimonial->is_case_study,
            'client_consent_given' => $request->has('client_consent_given') ? $request->boolean('client_consent_given') : $testimonial->client_consent_given,
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : $testimonial->is_published,
        ]);

        AuditLogger::log('testimonial_updated', Testimonial::class, $testimonial->id, "Updated story/testimonial for {$testimonial->client_name}");

        return redirect()->route('admin.testimonials.edit', $testimonial)
            ->with('status', "Updated '{$testimonial->client_name}' successfully.");
    }

    public function destroy(Request $request, Testimonial $testimonial): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage') || $request->user()->hasPermission('seo.manage'), 403);

        $name = $testimonial->client_name;
        $id = $testimonial->id;
        $testimonial->delete();

        AuditLogger::log('testimonial_deleted', Testimonial::class, $id, "Deleted story/testimonial for {$name}");

        return redirect()->route('admin.testimonials.index')
            ->with('status', "Deleted '{$name}'.");
    }
}
