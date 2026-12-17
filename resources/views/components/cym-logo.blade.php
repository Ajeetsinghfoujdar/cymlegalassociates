@props(['theme' => 'dark', 'compact' => false])

@php
    $textColor = $theme === 'light' ? 'text-navy-950' : 'text-white';
    $subColor = $theme === 'light' ? 'text-zinc-700' : 'text-stone-200';

    $lightLogo = \App\Models\SiteSetting::getValue('firm_logo_light');
    $darkLogo = \App\Models\SiteSetting::getValue('firm_logo_dark');
    $uploadedPath = $theme === 'light'
        ? ($lightLogo ?: $darkLogo)
        : ($darkLogo ?: $lightLogo);
    $logoUrl = \App\Models\SiteSetting::mediaUrl($uploadedPath);
@endphp

@if($logoUrl)
    <div {{ $attributes->merge(['class' => 'inline-flex items-center justify-center max-w-full select-none']) }}>
        <img src="{{ $logoUrl }}"
             alt="CYM Legal Associates — Chavda • Yagnik • Modi"
             style="{{ $compact ? 'max-height: 76px; max-width: 250px;' : 'max-height: 108px; max-width: 330px;' }}"
             class="{{ $compact ? 'h-12 sm:h-16 lg:h-[74px]' : 'h-20 sm:h-24 md:h-28' }} w-auto object-contain">
    </div>
@else
    <div {{ $attributes->merge(['class' => 'inline-flex flex-col items-center text-center select-none whitespace-nowrap']) }}>
        <div class="font-serif font-bold tracking-[0.06em] leading-none {{ $compact ? 'text-[26px]' : 'text-4xl' }} {{ $textColor }}">
            CYM
        </div>
        <div class="w-full h-[2px] bg-gold-500 {{ $compact ? 'my-1' : 'my-1.5' }}"></div>
        <div class="font-sans font-semibold uppercase {{ $compact ? 'text-[10.5px] tracking-[0.14em]' : 'text-xs tracking-[0.2em]' }} {{ $textColor }}">
            CHAVDA • YAGNIK • MODI
        </div>
        <div class="font-sans font-medium uppercase {{ $compact ? 'text-[9.5px] tracking-[0.2em] mt-0.5' : 'text-[11px] tracking-[0.26em] mt-0.5' }} {{ $subColor }}">
            LEGAL ASSOCIATES
        </div>
    </div>
@endif
