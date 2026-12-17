{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($pages as $page)
    <url>
        <loc>{{ url('/' . ($page->slug === 'home' ? '' : $page->slug)) }}</loc>
        <lastmod>{{ $page->updated_at?->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
    </url>
@endforeach
@foreach($blogs as $blog)
    <url>
        <loc>{{ route('blog.show', $blog->slug) }}</loc>
        <lastmod>{{ $blog->updated_at?->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
    </url>
@endforeach
</urlset>
