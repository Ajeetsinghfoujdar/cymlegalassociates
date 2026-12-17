<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeCms($request);

        $categories = BlogCategory::orderBy('sort_order')->orderBy('name')->get();

        $posts = Blog::with('author')
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->input('category')))
            ->when($request->input('status') === 'published', fn ($q) => $q->where('is_published', true))
            ->when($request->input('status') === 'draft', fn ($q) => $q->where('is_published', false))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . trim((string) $request->input('q')) . '%';
                $q->where(fn ($sub) => $sub->where('title', 'like', $s)->orWhere('excerpt', 'like', $s));
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Blog::count(),
            'published' => Blog::where('is_published', true)->count(),
            'draft' => Blog::where('is_published', false)->count(),
        ];

        return view('admin.blogs.index', compact('posts', 'categories', 'counts'));
    }

    public function create(Request $request): View
    {
        $this->authorizeCms($request);
        $categories = BlogCategory::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $blog = new Blog([
            'category' => $categories->first()?->name ?? 'Legal Updates',
            'is_published' => true,
        ]);

        return view('admin.seo-cms-post-editor', compact('blog', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeCms($request);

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

        $this->ensureCategoryExists($validated['category']);

        $imagePath = $request->hasFile('featured_image')
            ? $request->file('featured_image')->store('blogs', 'public')
            : null;

        $baseSlug = Str::slug(($validated['slug'] ?? null) ?: $validated['title']);
        $slug = $this->uniquePostSlug($baseSlug);

        $blog = Blog::create([
            'slug' => $slug,
            'title' => trim($validated['title']),
            'category' => trim($validated['category']),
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

        return redirect()->route('admin.blogs.edit', $blog)->with('status', "Post '{$blog->title}' published.");
    }

    public function edit(Request $request, Blog $blog): View
    {
        $this->authorizeCms($request);
        $categories = BlogCategory::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.seo-cms-post-editor', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $this->authorizeCms($request);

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

        $this->ensureCategoryExists($validated['category']);

        $imagePath = $blog->featured_image_path;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('blogs', 'public');
        }

        $baseSlug = Str::slug(($validated['slug'] ?? null) ?: $blog->slug);
        $slug = $this->uniquePostSlug($baseSlug, $blog->id);

        $blog->update([
            'slug' => $slug,
            'title' => trim($validated['title']),
            'category' => trim($validated['category']),
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'image_alt_text' => $validated['image_alt_text'] ?? null,
            'featured_image_path' => $imagePath,
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : $blog->is_published,
        ]);

        AuditLogger::log('blog_updated', Blog::class, $blog->id, "Updated blog {$blog->title}");

        return redirect()->route('admin.blogs.edit', $blog)->with('status', "Post '{$blog->title}' updated.");
    }

    public function destroy(Request $request, Blog $blog): RedirectResponse
    {
        $this->authorizeCms($request);
        $title = $blog->title;
        $blog->delete();
        AuditLogger::log('blog_deleted', Blog::class, null, "Deleted blog {$title}");

        return redirect()->route('admin.blogs.index')->with('status', "Post '{$title}' moved to trash and deleted.");
    }

    // --- Blog Categories (WordPress Style) ---

    public function categories(Request $request): View
    {
        $this->authorizeCms($request);

        $categories = BlogCategory::orderBy('sort_order')->orderBy('name')->get();
        $postCounts = Blog::selectRaw('category, count(*) as total')->groupBy('category')->pluck('total', 'category');
        $editing = $request->filled('edit') ? BlogCategory::find((int) $request->input('edit')) : null;

        return view('admin.blogs.categories', compact('categories', 'postCounts', 'editing'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:blog_categories,name'],
            'slug' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug(($validated['slug'] ?? null) ?: $validated['name']) ?: 'category';
        $slug = $baseSlug;
        $i = 2;
        while (BlogCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        $category = BlogCategory::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? ((int) BlogCategory::max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLogger::log('blog_category_created', BlogCategory::class, $category->id, "Created blog category '{$category->name}'");

        return redirect()->route('admin.blogs.categories')->with('status', "Category '{$category->name}' created.");
    }

    public function updateCategory(Request $request, BlogCategory $category): RedirectResponse
    {
        $this->authorizeCms($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:blog_categories,name,' . $category->id],
            'slug' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldName = $category->name;
        $newName = trim($validated['name']);
        $baseSlug = Str::slug(($validated['slug'] ?? null) ?: $category->slug) ?: 'category';
        $slug = $baseSlug;
        $i = 2;
        while (BlogCategory::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        $category->update([
            'name' => $newName,
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($oldName !== $newName) {
            Blog::where('category', $oldName)->update(['category' => $newName]);
        }

        AuditLogger::log('blog_category_updated', BlogCategory::class, $category->id, "Updated blog category '{$category->name}'");

        return redirect()->route('admin.blogs.categories')->with('status', "Category '{$category->name}' updated.");
    }

    public function destroyCategory(Request $request, BlogCategory $category): RedirectResponse
    {
        $this->authorizeCms($request);
        $name = $category->name;
        $category->delete();
        AuditLogger::log('blog_category_deleted', BlogCategory::class, null, "Deleted blog category '{$name}'");

        return redirect()->route('admin.blogs.categories')->with('status', "Category '{$name}' deleted.");
    }

    private function authorizeCms(Request $request): void
    {
        abort_unless($request->user()->hasPermission('cms.manage'), 403);
    }

    private function ensureCategoryExists(string $categoryName): void
    {
        $name = trim($categoryName);
        if ($name !== '' && ! BlogCategory::where('name', $name)->exists()) {
            BlogCategory::create([
                'name' => $name,
                'slug' => Str::slug($name) ?: ('cat-' . strtolower(Str::random(4))),
                'sort_order' => (int) BlogCategory::max('sort_order') + 1,
                'is_active' => true,
            ]);
        }
    }

    private function uniquePostSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'post';
        $slug = $baseSlug;
        $i = 2;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $i++;
        }

        return $slug;
    }
}
