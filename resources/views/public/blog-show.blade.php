@extends('layouts.public')

@section('meta_title', $post->meta_title ?? $post->title ?? '')
@section('meta_description', $post->meta_description ?? $post->excerpt ?? '')

@section('content')
<article class="max-w-4xl mx-auto px-4 py-12 space-y-6">
    <a href="{{ route('website.page', 'blog-legal-updates') }}" class="text-sm font-semibold text-navy-900 underline">← Back to Blog &amp; Legal Updates</a>
    <div class="text-sm font-semibold text-gold-600 uppercase">{{ $post->category }} • {{ $post->published_at?->format('d M Y') }}</div>
    <h1 class="text-3xl font-serif font-bold text-navy-900">{{ $post->title }}</h1>
    @php $postImg = \App\Models\SiteSetting::mediaUrl($post->featured_image_path); @endphp
    @if($postImg)
        <img src="{{ $postImg }}" alt="{{ $post->image_alt_text ?? $post->title }}" class="w-full max-h-96 object-cover rounded-xl border border-stone-200">
    @endif
    <div class="card-legal prose-legal text-sm">
        {!! $post->safeContentHtml() !!}
    </div>
    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-200 pt-6 text-sm">
        <div>Share: <a href="https://wa.me/?text={{ urlencode(url()->current()) }}" target="_blank" class="underline text-navy-900">WhatsApp</a></div>
        <a href="{{ route('enquiry.create') }}" class="btn-gold">Need Legal Assistance? Submit Enquiry</a>
    </div>
</article>
@endsection
