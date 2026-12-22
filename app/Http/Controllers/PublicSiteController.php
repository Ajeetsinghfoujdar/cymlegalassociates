<?php

namespace App\Http\Controllers;

use App\Models\Advocate;
use App\Models\Blog;
use App\Models\Client;
use App\Models\ConsentRecord;
use App\Models\HomeSlider;
use App\Models\MenuItem;
use App\Models\PracticeArea;
use App\Models\Sector;
use App\Models\Seminar;
use App\Models\ServiceCategory;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\WebsitePage;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        $page = WebsitePage::where('slug', 'home')->first();
        $sliders = HomeSlider::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $expertiseServices = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        if ($expertiseServices->isEmpty()) {
            $expertiseServices = WebsitePage::where('page_type', 'service')
                ->where('is_published', true)
                ->where('slug', '!=', 'legal-services')
                ->orderBy('id')
                ->limit(8)
                ->get();
        }
        $practiceAreas = PracticeArea::where('is_active', true)->limit(8)->get();
        $team = Advocate::where('status', 'approved')
            ->where('is_featured_on_website', true)
            ->orderByDesc('years_of_experience')
            ->limit(30)
            ->get();
        $successStories = Testimonial::where('is_published', true)
            ->where('client_consent_given', true)
            ->where('is_case_study', true)
            ->latest()
            ->limit(6)
            ->get();
        $testimonials = Testimonial::where('is_published', true)
            ->where('client_consent_given', true)
            ->where('is_case_study', false)
            ->latest()
            ->limit(6)
            ->get();
        if ($testimonials->isEmpty()) {
            $testimonials = Testimonial::where('is_published', true)
                ->where('client_consent_given', true)
                ->latest()
                ->limit(6)
                ->get();
        }
        $seminars = Seminar::where('registration_status', 'open')
            ->orderBy('seminar_date')
            ->limit(3)
            ->get();

        return view('public.home', compact(
            'page',
            'sliders',
            'expertiseServices',
            'practiceAreas',
            'team',
            'successStories',
            'testimonials',
            'seminars'
        ));
    }

    public function page(string $slug): View|RedirectResponse
    {
        abort_if($slug === 'weekly-campaigns', 404);

        $page = WebsitePage::where('slug', $slug)->where('is_published', true)->first();

        if (! $page) {
            $targetSlug = SiteSetting::pageSlugAliases()[$slug] ?? null;

            if ($targetSlug && in_array($targetSlug, ['lawyer-network', 'register-as-an-advocate', 'online-legal-consultation', 'contact-us', 'seminars-events'], true)) {
                return redirect('/' . $targetSlug);
            }

            if ($targetSlug) {
                $page = WebsitePage::where('slug', $targetSlug)->where('is_published', true)->first();
            }

            if (! $page) {
                $menuItem = MenuItem::where('url', '/' . $slug)->first();
                if ($menuItem) {
                    $labelSlug = \Illuminate\Support\Str::slug($menuItem->label);
                    $page = WebsitePage::where('is_published', true)
                        ->where(fn ($q) => $q->where('slug', $labelSlug)->orWhere('title', 'like', '%' . $menuItem->label . '%'))
                        ->first();
                }
            }
        }

        abort_if(! $page, 404);

        $resolvedSlug = $page->slug;
        $extra = [];
        if ($resolvedSlug === 'about') {
            $extra['serviceCategories'] = ServiceCategory::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
            $extra['sectors'] = Sector::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            return view('public.about', array_merge(['page' => $page], $extra));
        }

        if ($resolvedSlug === 'legal-team') {
            $extra['advocates'] = Advocate::where('status', 'approved')->orderByDesc('years_of_experience')->get();
        }
        if ($resolvedSlug === 'our-expertise' || $resolvedSlug === 'legal-services') {
            $extra['serviceCategories'] = ServiceCategory::where('is_active', true)
                ->withCount(['subCategories', 'services'])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
            $extra['servicePages'] = WebsitePage::whereIn('page_type', ['service', 'immigration'])->where('is_published', true)->get();
            $extra['sectors'] = Sector::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        } elseif ($resolvedSlug === 'immigration-services') {
            $extra['servicePages'] = WebsitePage::whereIn('page_type', ['service', 'immigration'])->where('is_published', true)->get();
        }

        $matchedServiceCategory = ServiceCategory::where('slug', $resolvedSlug)
            ->where('is_active', true)
            ->with([
                'subCategories' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
                'subCategories.services' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->first();
        if ($matchedServiceCategory) {
            $extra['matchedServiceCategory'] = $matchedServiceCategory;
        }
        if ($resolvedSlug === 'success-stories') {
            $extra['stories'] = Testimonial::where('is_published', true)->where('client_consent_given', true)->latest()->get();
        }
        if ($resolvedSlug === 'blog-legal-updates' || $resolvedSlug === 'news-announcements') {
            $category = $resolvedSlug === 'news-announcements' ? 'News & Announcements' : null;
            $extra['posts'] = Blog::where('is_published', true)
                ->when($category, fn ($q) => $q->where('category', $category))
                ->latest('published_at')
                ->paginate(9);
        }

        return view('public.page', array_merge(['page' => $page], $extra));
    }

    public function serviceCategory(string $slug): View
    {
        $category = ServiceCategory::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'subCategories' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
                'subCategories.services' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->firstOrFail();

        return view('public.service-category', compact('category'));
    }

    public function sectors(): View
    {
        $sectors = Sector::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.sectors', compact('sectors'));
    }

    public function sector(string $slug): View
    {
        $sector = Sector::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $otherSectors = Sector::where('is_active', true)
            ->where('id', '!=', $sector->id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.sector-show', compact('sector', 'otherSectors'));
    }

    public function blogShow(string $slug): View
    {
        $post = Blog::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recent = Blog::where('is_published', true)->where('id', '!=', $post->id)->latest('published_at')->limit(4)->get();

        return view('public.blog-show', compact('post', 'recent'));
    }

    public function lawyerNetwork(Request $request): View
    {
        $page = WebsitePage::where('slug', 'lawyer-network')->first();

        $advocates = Advocate::query()
            ->where('status', 'approved')
            ->where('is_public_in_directory', true)
            ->when($request->filled('country'), fn ($q) => $q->where('country', 'like', '%' . $request->input('country') . '%'))
            ->when($request->filled('state'), fn ($q) => $q->where(fn ($sub) => $sub
                ->where('state', 'like', '%' . $request->input('state') . '%')
                ->orWhere('country', 'like', '%' . $request->input('state') . '%')
                ->orWhere('jurisdictions', 'like', '%' . $request->input('state') . '%')))
            ->when($request->filled('city'), fn ($q) => $q->where('city', 'like', '%' . $request->input('city') . '%'))
            ->when($request->filled('expertise'), fn ($q) => $q->where('primary_practice_area', $request->input('expertise')))
            ->when($request->filled('min_experience'), fn ($q) => $q->where('years_of_experience', '>=', (int) $request->input('min_experience')))
            ->orderByDesc('years_of_experience')
            ->paginate(12)
            ->withQueryString();

        return view('public.lawyer-network', compact('page', 'advocates'));
    }

    public function seminars(): View
    {
        $page = WebsitePage::where('slug', 'seminars-events')->first();
        $seminars = Seminar::orderBy('seminar_date')->paginate(9);

        return view('public.seminars', compact('page', 'seminars'));
    }

    public function sitemap(): Response
    {
        $pages = WebsitePage::where('is_published', true)->get();
        $blogs = Blog::where('is_published', true)->get();

        return response()
            ->view('public.sitemap', compact('pages', 'blogs'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nDisallow: /admin/\nDisallow: /client-portal/\nDisallow: /lawyer-portal/\nSitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200)->header('Content-Type', 'text/plain');
    }

    public function unsubscribe(Client $client, string $token): View
    {
        $expected = hash_hmac('sha256', $client->id . '|' . $client->email, config('app.key'));
        abort_unless(hash_equals($expected, $token), 403);

        $client->update([
            'marketing_consent' => false,
            'is_unsubscribed' => true,
        ]);

        ConsentRecord::create([
            'client_id' => $client->id,
            'email' => $client->email,
            'whatsapp_number' => $client->whatsapp_number,
            'consent_type' => 'marketing_email',
            'granted' => false,
            'source' => 'unsubscribe_link',
            'revoked_at' => now(),
        ]);

        AuditLogger::log('client_unsubscribed', Client::class, $client->id, "Client {$client->client_code} unsubscribed from campaigns.");

        return view('public.unsubscribed', compact('client'));
    }

    public function media(string $path): BinaryFileResponse
    {
        $clean = ltrim($path, '/');
        abort_if($clean === '' || str_contains($clean, '..') || ! Storage::disk('public')->exists($clean), 404);

        return response()->file(Storage::disk('public')->path($clean), [
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
