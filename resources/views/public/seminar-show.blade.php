@extends('layouts.public')

@section('meta_title', $seminar->title . ' | CYM Legal Associates')

@section('content')
<section class="bg-navy-900 text-white py-12 border-b-4 border-gold-500">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-sm text-gold-400 font-semibold">{{ $seminar->seminar_date->format('d M Y') }} • {{ $seminar->seminar_time }} • {{ $seminar->mode }}</div>
        <h1 class="text-3xl font-serif font-bold mt-1">{{ $seminar->title }}</h1>
        <p class="text-sm text-slate-300 mt-2">Topic: {{ $seminar->topic }} • Venue: {{ $seminar->venue }}</p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10 grid lg:grid-cols-12 gap-8">
    <div class="lg:col-span-6 space-y-6">
        <div class="card-legal space-y-3">
            <h2 class="text-xl font-serif font-bold text-navy-900">Seminar Details</h2>
            <p class="text-sm text-slate-700 leading-relaxed">{{ $seminar->description }}</p>
            <div class="text-sm text-slate-700 space-y-1 border-t border-slate-200 pt-3">
                <div><strong>Speaker:</strong> {{ $seminar->speaker_name }} ({{ $seminar->speaker_designation }})</div>
                @if($seminar->speaker_experience)
                    <div><strong>Experience:</strong> {{ $seminar->speaker_experience }}</div>
                @endif
                <div><strong>Registration Fee:</strong> {{ $seminar->registration_fee > 0 ? 'INR ' . number_format((float) $seminar->registration_fee, 2) : 'Free' }}</div>
                <div><strong>Seats Remaining:</strong> {{ $seminar->seatsRemaining() }}</div>
                <div><strong>Schedule Recurrence:</strong> {{ ucfirst(str_replace('_', ' ', $seminar->schedule_type)) }}</div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-6">
        <form method="POST" action="{{ route('seminars.register', $seminar) }}" class="card-legal space-y-4">
            @csrf
            <h2 class="text-xl font-serif font-bold text-navy-900">Seminar Registration Form</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm font-semibold text-slate-700">Full Name *</label>
                    <input type="text" name="full_name" required class="input-legal">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Email *</label>
                    <input type="email" name="email" required class="input-legal">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">WhatsApp Number *</label>
                    <input type="text" name="whatsapp_number" required class="input-legal">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Country *</label>
                    <input type="text" name="country" value="India" required class="input-legal">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">City *</label>
                    <input type="text" name="city" required class="input-legal">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Professional Category *</label>
                    <input type="text" name="professional_category" placeholder="Advocate / NRI / Business / Student" required class="input-legal">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Seminar Topic</label>
                    <input type="text" name="seminar_topic" value="{{ $seminar->topic }}" class="input-legal">
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-700">Attendance Type *</label>
                    <select name="attendance_type" required class="input-legal">
                        <option value="Online">Online</option>
                        <option value="Offline">Offline</option>
                        <option value="Hybrid">Hybrid</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Questions / Comments</label>
                <textarea name="questions_comments" rows="3" class="input-legal"></textarea>
            </div>
            <button type="submit" class="btn-gold w-full">Confirm Seminar Registration</button>
        </form>
    </div>
</section>
@endsection
