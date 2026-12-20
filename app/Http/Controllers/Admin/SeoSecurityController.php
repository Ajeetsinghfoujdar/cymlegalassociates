<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\ConsentRecord;
use App\Models\EmailLog;
use App\Models\LoginActivity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebsitePage;
use App\Models\WhatsappLog;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SeoSecurityController extends Controller
{
    public function seoCms(Request $request): View
    {
        abort_unless($request->user()->hasPermission('seo.manage') || $request->user()->hasPermission('cms.manage'), 403);

        $tab = $request->query('tab', 'all');
        $search = trim((string) $request->query('q', ''));

        $pages = WebsitePage::query()
            ->when($tab === 'core', fn ($q) => $q->whereIn('page_type', ['core', 'legal_policy']))
            ->when(in_array($tab, ['service', 'immigration', 'legal_policy'], true), fn ($q) => $q->where('page_type', $tab))
            ->when($tab === 'posts', fn ($q) => $q->whereRaw('1 = 0'))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('title', 'like', "%{$search}%")->orWhere('slug', 'like', "%{$search}%")))
            ->orderBy('id')
            ->get();

        $blogs = Blog::query()
            ->when(in_array($tab, ['core', 'service', 'immigration', 'legal_policy'], true), fn ($q) => $q->whereRaw('1 = 0'))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('title', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%")))
            ->latest()
            ->get();

        return view('admin.seo-cms', compact('pages', 'blogs', 'tab', 'search'));
    }

    public function editPage(Request $request, WebsitePage $page): View
    {
        abort_unless($request->user()->hasPermission('seo.manage') || $request->user()->hasPermission('cms.manage'), 403);
        $homeStats = $page->slug === 'home' ? SiteSetting::homeStats() : [];
        $homeUnique = $page->slug === 'home' ? SiteSetting::homeUniqueSection() : [];
        $homeInternational = $page->slug === 'home' ? SiteSetting::homeInternationalSupport() : [];
        $homeContact = $page->slug === 'home' ? SiteSetting::homeContactSection() : [];
        $foundingPartners = in_array($page->slug, ['about', 'founder-leadership'], true) ? SiteSetting::foundingPartners() : [];
        $aboutSections = $page->slug === 'about' ? SiteSetting::aboutSections() : [];

        return view('admin.seo-cms-page-editor', compact('page', 'homeStats', 'homeUnique', 'homeInternational', 'homeContact', 'foundingPartners', 'aboutSections'));
    }

    public function updatePageSeo(Request $request, WebsitePage $page): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('seo.manage') || $request->user()->hasPermission('cms.manage'), 403);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'h1_heading' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'image_alt_text' => ['nullable', 'string', 'max:255'],
            'body_content' => ['nullable', 'string', 'max:15000'],
            'faq_questions' => ['nullable', 'array'],
            'faq_questions.*' => ['nullable', 'string', 'max:500'],
            'faq_answers' => ['nullable', 'array'],
            'faq_answers.*' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $faqs = [];
        $questions = $validated['faq_questions'] ?? [];
        $answers = $validated['faq_answers'] ?? [];
        foreach ($questions as $idx => $qText) {
            if (trim((string) $qText) !== '') {
                $faqs[] = [
                    'question' => trim((string) $qText),
                    'answer' => trim((string) ($answers[$idx] ?? '')),
                ];
            }
        }

        $page->update([
            'title' => ! empty($validated['title']) ? $validated['title'] : $page->title,
            'meta_title' => array_key_exists('meta_title', $validated) ? $validated['meta_title'] : $page->meta_title,
            'meta_description' => array_key_exists('meta_description', $validated) ? $validated['meta_description'] : $page->meta_description,
            'canonical_url' => array_key_exists('canonical_url', $validated) ? $validated['canonical_url'] : $page->canonical_url,
            'h1_heading' => array_key_exists('h1_heading', $validated) ? $validated['h1_heading'] : $page->h1_heading,
            'subtitle' => array_key_exists('subtitle', $validated) ? $validated['subtitle'] : $page->subtitle,
            'image_alt_text' => array_key_exists('image_alt_text', $validated) ? $validated['image_alt_text'] : $page->image_alt_text,
            'body_content' => array_key_exists('body_content', $validated) ? $validated['body_content'] : $page->body_content,
            'faqs' => $request->has('faq_questions') ? $faqs : $page->faqs,
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : $page->is_published,
        ]);

        if ($page->slug === 'home' && $request->has('home_about_heading')) {
            SiteSetting::setValue('home_about_heading', trim((string) $request->input('home_about_heading', '')));
        }

        if ($page->slug === 'home' && $request->has('home_stat_values')) {
            $values = $request->input('home_stat_values', []);
            $labels = $request->input('home_stat_labels', []);
            $stats = [];
            foreach ($values as $idx => $val) {
                $v = trim((string) $val);
                $l = trim((string) ($labels[$idx] ?? ''));
                if ($v !== '' || $l !== '') {
                    $stats[] = ['value' => $v, 'label' => $l];
                }
            }
            if (! empty($stats)) {
                SiteSetting::setValue('home_stats_json', json_encode($stats));
                SiteSetting::setValue('home_stats_locked', '1');
            }
        }

        if ($page->slug === 'home' && $request->has('unique_titles')) {
            $uTitles = $request->input('unique_titles', []);
            $uDescs = $request->input('unique_descriptions', []);
            $points = [];
            foreach ($uTitles as $idx => $t) {
                $titleText = trim((string) $t);
                $descText = trim((string) ($uDescs[$idx] ?? ''));
                if ($titleText !== '' || $descText !== '') {
                    $points[] = ['title' => $titleText, 'description' => $descText];
                }
            }
            SiteSetting::setValue('home_unique_json', json_encode([
                'heading' => trim((string) $request->input('unique_heading', '')),
                'subheading' => trim((string) $request->input('unique_subheading', '')),
                'points' => $points,
            ]));
        }

        if ($page->slug === 'home' && $request->has('intl_heading')) {
            $iNames = $request->input('intl_names', []);
            $iCodes = $request->input('intl_codes', []);
            $iSlugs = $request->input('intl_slugs', []);
            $countries = [];
            foreach ($iNames as $idx => $cName) {
                $nameText = trim((string) $cName);
                if ($nameText !== '') {
                    $countries[] = [
                        'name' => $nameText,
                        'code' => strtolower(trim((string) ($iCodes[$idx] ?? 'in'))),
                        'slug' => ltrim(trim((string) ($iSlugs[$idx] ?? 'immigration-services')), '/'),
                    ];
                }
            }
            SiteSetting::setValue('home_international_json', json_encode([
                'heading' => trim((string) $request->input('intl_heading', '')),
                'subheading' => trim((string) $request->input('intl_subheading', '')),
                'countries' => $countries,
            ]));
        }

        if ($page->slug === 'home' && $request->has('contact_heading')) {
            SiteSetting::setValue('home_contact_json', json_encode([
                'heading' => trim((string) $request->input('contact_heading', '')),
                'description' => trim((string) $request->input('contact_description', '')),
                'primary_btn_text' => trim((string) $request->input('contact_primary_text', '')),
                'primary_btn_url' => trim((string) $request->input('contact_primary_url', '')),
                'secondary_btn_text' => trim((string) $request->input('contact_secondary_text', '')),
                'secondary_btn_url' => trim((string) $request->input('contact_secondary_url', '')),
            ]));

            foreach ([
                'contact_firm_phone' => 'firm_phone',
                'contact_firm_whatsapp' => 'firm_whatsapp',
                'contact_firm_email' => 'firm_email',
                'contact_firm_address' => 'firm_address',
                'contact_firm_address_2' => 'firm_address_2',
            ] as $inputKey => $settingKey) {
                if ($request->has($inputKey)) {
                    SiteSetting::setValue($settingKey, trim((string) $request->input($inputKey, '')));
                }
            }
        }

        if (in_array($page->slug, ['about', 'founder-leadership'], true) && $request->has('partner_names')) {
            $existingPartners = SiteSetting::foundingPartners();
            $pNames = $request->input('partner_names', []);
            $pRoles = $request->input('partner_designations', []);
            $pExps = $request->input('partner_experiences', []);
            $pDescs = $request->input('partner_descriptions', []);
            $partners = [];

            foreach ($pNames as $idx => $nameVal) {
                $photoPath = $existingPartners[$idx]['photo_path'] ?? null;
                if ($request->hasFile("partner_photos.{$idx}")) {
                    $file = $request->file("partner_photos.{$idx}");
                    if ($file && $file->isValid()) {
                        if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                            Storage::disk('public')->delete($photoPath);
                        }
                        $photoPath = $file->store('partners', 'public');
                    }
                }
                $partners[] = [
                    'name' => trim((string) $nameVal),
                    'designation' => trim((string) ($pRoles[$idx] ?? 'Founding Partner')),
                    'experience' => trim((string) ($pExps[$idx] ?? '')),
                    'description' => trim((string) ($pDescs[$idx] ?? '')),
                    'photo_path' => $photoPath,
                ];
            }

            if (! empty($partners)) {
                SiteSetting::setValue('founding_partners_json', json_encode($partners));
            }
        }

        if ($page->slug === 'about' && $request->has('about_management_heading')) {
            $request->validate([
                'about_unique_image' => ['nullable', 'image', 'max:4096'],
                'about_commitment_image' => ['nullable', 'image', 'max:4096'],
                'about_vision_image' => ['nullable', 'image', 'max:4096'],
            ]);

            $existingAbout = SiteSetting::aboutSections();
            $imagePaths = [
                'about_unique_image' => $existingAbout['unique_image_path'] ?? null,
                'about_commitment_image' => $existingAbout['commitment_image_path'] ?? null,
                'about_vision_image' => $existingAbout['vision_image_path'] ?? null,
            ];

            foreach ($imagePaths as $inputName => $currentPath) {
                if ($request->boolean("remove_{$inputName}") && $currentPath && Storage::disk('public')->exists($currentPath)) {
                    Storage::disk('public')->delete($currentPath);
                    $imagePaths[$inputName] = null;
                    $currentPath = null;
                }
                if ($request->hasFile($inputName)) {
                    $file = $request->file($inputName);
                    if ($file && $file->isValid()) {
                        if ($currentPath && Storage::disk('public')->exists($currentPath)) {
                            Storage::disk('public')->delete($currentPath);
                        }
                        $imagePaths[$inputName] = $file->store('about', 'public');
                    }
                }
            }

            $pillarTitles = $request->input('about_pillar_titles', []);
            $pillarUrls = $request->input('about_pillar_urls', []);
            $pillarIcons = $request->input('about_pillar_icons', []);
            $pillars = [];
            foreach ($pillarTitles as $idx => $pTitle) {
                $t = trim((string) $pTitle);
                if ($t !== '') {
                    $pillars[] = [
                        'title' => $t,
                        'url' => trim((string) ($pillarUrls[$idx] ?? '/legal-services')) ?: '/legal-services',
                        'icon' => trim((string) ($pillarIcons[$idx] ?? 'corporate')) ?: 'corporate',
                    ];
                }
            }

            SiteSetting::setValue('about_sections_json', json_encode([
                'who_eyebrow' => trim((string) $request->input('about_who_eyebrow', '')),
                'who_heading' => trim((string) $request->input('about_who_heading', '')),
                'who_secondary_text' => trim((string) $request->input('about_who_secondary_text', '')),
                'management_eyebrow' => trim((string) $request->input('about_management_eyebrow', '')),
                'management_heading' => trim((string) $request->input('about_management_heading', '')),
                'management_body' => trim((string) $request->input('about_management_body', '')),
                'unique_heading' => trim((string) $request->input('about_unique_heading', '')),
                'unique_body' => trim((string) $request->input('about_unique_body', '')),
                'unique_image_path' => $imagePaths['about_unique_image'],
                'commitment_heading' => trim((string) $request->input('about_commitment_heading', '')),
                'commitment_body' => trim((string) $request->input('about_commitment_body', '')),
                'commitment_image_path' => $imagePaths['about_commitment_image'],
                'vision_heading' => trim((string) $request->input('about_vision_heading', '')),
                'vision_body' => trim((string) $request->input('about_vision_body', '')),
                'vision_image_path' => $imagePaths['about_vision_image'],
                'client_focus_heading' => trim((string) $request->input('about_client_focus_heading', '')),
                'client_focus_body' => trim((string) $request->input('about_client_focus_body', '')),
                'pillars' => $pillars,
                'partner_desk_enabled' => $request->boolean('about_partner_desk_enabled'),
                'partner_desk_heading' => trim((string) $request->input('about_partner_desk_heading', '')),
                'partner_desk_body' => trim((string) $request->input('about_partner_desk_body', '')),
            ]));
        }

        AuditLogger::log('page_seo_updated', WebsitePage::class, $page->id, "Content & SEO updated for page /{$page->slug}");

        return redirect()->route('admin.seo-cms.pages.edit', $page)->with('status', "Page '{$page->title}' updated.");
    }

    public function createBlog(Request $request): View
    {
        abort_unless($request->user()->hasPermission('cms.manage'), 403);
        $categories = BlogCategory::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $blog = new Blog(['category' => $categories->first()?->name ?? 'Legal Updates', 'is_published' => true]);
        return view('admin.seo-cms-post-editor', compact('blog', 'categories'));
    }

    public function editBlog(Request $request, Blog $blog): View
    {
        abort_unless($request->user()->hasPermission('cms.manage'), 403);
        $categories = BlogCategory::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.seo-cms-post-editor', compact('blog', 'categories'));
    }

    public function storeBlog(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage'), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:150'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'image_alt_text' => ['nullable', 'string', 'max:255'],
            'featured_image' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = $request->hasFile('featured_image')
            ? $request->file('featured_image')->store('blogs', 'public')
            : null;

        $blog = Blog::create([
            'slug' => Str::slug(($validated['slug'] ?? null) ?: $validated['title']) . '-' . strtolower(Str::random(4)),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'image_alt_text' => $validated['image_alt_text'] ?? null,
            'featured_image_path' => $imagePath,
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : true,
            'author_id' => $request->user()->id,
            'published_at' => now(),
        ]);

        AuditLogger::log('blog_published', Blog::class, $blog->id, "Published blog {$blog->title}");

        return redirect()->route('admin.seo-cms.blogs.edit', $blog)->with('status', "Post '{$blog->title}' published.");
    }

    public function updateBlog(Request $request, Blog $blog): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage'), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:150'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'image_alt_text' => ['nullable', 'string', 'max:255'],
            'featured_image' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = $blog->featured_image_path;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('blogs', 'public');
        }

        $blog->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'image_alt_text' => $validated['image_alt_text'] ?? null,
            'featured_image_path' => $imagePath,
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : $blog->is_published,
        ]);

        AuditLogger::log('blog_updated', Blog::class, $blog->id, "Updated blog {$blog->title}");

        return redirect()->route('admin.seo-cms.blogs.edit', $blog)->with('status', "Post '{$blog->title}' updated.");
    }

    public function destroyBlog(Request $request, Blog $blog): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('cms.manage'), 403);

        $title = $blog->title;
        $blog->delete();
        AuditLogger::log('blog_deleted', Blog::class, $blog->id, "Deleted blog {$title}");

        return redirect()->route('admin.seo-cms.index', ['tab' => 'posts'])->with('status', "Post '{$title}' deleted.");
    }

    public function usersAndRoles(Request $request): View
    {
        abort_unless($request->user()->hasPermission('users.manage') || $request->user()->hasPermission('roles.manage'), 403);

        $users = User::with('roles')->latest()->paginate(15);
        $roles = Role::with('permissions')->get();
        $permissions = Permission::orderBy('module')->get();

        return view('admin.users-roles', compact('users', 'roles', 'permissions'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('users.manage'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['exists:roles,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);
        $user->roles()->sync($validated['role_ids']);

        AuditLogger::log('user_created', User::class, $user->id, "Created user {$user->email}");

        return back()->with('status', "User {$user->email} created.");
    }

    public function syncRolePermissions(Request $request, Role $role): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('roles.manage'), 403);

        $validated = $request->validate([
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['exists:permissions,id'],
        ]);

        $role->permissions()->sync($validated['permission_ids'] ?? []);
        AuditLogger::log('role_permissions_updated', Role::class, $role->id, "Updated permissions for role {$role->name}");

        return back()->with('status', "Permissions updated for {$role->name}.");
    }

    public function logsAndSecurity(Request $request): View
    {
        abort_unless($request->user()->hasPermission('audit.view'), 403);

        $auditLogs = AuditLog::with('user')->latest()->limit(30)->get();
        $loginActivities = LoginActivity::with('user')->latest('logged_in_at')->limit(30)->get();
        $emailLogs = EmailLog::latest()->limit(25)->get();
        $whatsappLogs = WhatsappLog::latest()->limit(25)->get();
        $consentRecords = ConsentRecord::latest()->limit(25)->get();

        return view('admin.security-logs', compact('auditLogs', 'loginActivities', 'emailLogs', 'whatsappLogs', 'consentRecords'));
    }

    public function exportBackup(Request $request): StreamedResponse
    {
        abort_unless($request->user()->hasPermission('backup.manage'), 403);

        AuditLogger::log('database_backup_exported', null, null, 'JSON backup snapshot exported by Super Admin.');

        $snapshot = [
            'exported_at' => now()->toIso8601String(),
            'counts' => [
                'users' => User::count(),
                'clients' => \App\Models\Client::count(),
                'enquiries' => \App\Models\Enquiry::count(),
                'advocates' => \App\Models\Advocate::count(),
                'cases' => \App\Models\LegalCase::count(),
                'case_updates' => \App\Models\CaseUpdate::count(),
                'seminars' => \App\Models\Seminar::count(),
                'campaigns' => \App\Models\Campaign::count(),
            ],
            'clients' => \App\Models\Client::all()->toArray(),
            'cases' => \App\Models\LegalCase::with('updates')->get()->toArray(),
            'advocates' => \App\Models\Advocate::all()->toArray(),
        ];

        return response()->streamDownload(function () use ($snapshot) {
            echo json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'cym-backup-' . now()->format('Ymd-His') . '.json', ['Content-Type' => 'application/json']);
    }
}
