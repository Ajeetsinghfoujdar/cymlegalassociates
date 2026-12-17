@extends('layouts.public')

@section('meta_title', 'Communication Preferences Updated | CYM Legal Associates')

@section('content')
<div class="max-w-xl mx-auto px-4 py-16">
    <div class="card-legal text-center space-y-3">
        <h1 class="text-2xl font-serif font-bold text-navy-900">Unsubscribe Confirmed</h1>
        <p class="text-sm text-slate-600">
            {{ $client->full_name }} ({{ $client->email }}) has been unsubscribed from marketing campaigns. Essential case updates will continue only as authorized.
        </p>
        <a href="{{ route('home') }}" class="btn-navy">Return Home</a>
    </div>
</div>
@endsection
