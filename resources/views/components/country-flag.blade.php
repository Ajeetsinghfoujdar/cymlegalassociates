@props(['code' => 'gl', 'name' => '', 'size' => 'md'])

@php
    $flagCode = strtolower(trim((string) $code));
    $dimClass = match ($size) {
        'sm' => 'w-9 h-6',
        default => 'w-14 h-9 sm:w-16 sm:h-10',
    };
@endphp

@if($flagCode === 'in')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="36" height="8" fill="#FF9933"/>
        <rect y="8" width="36" height="8" fill="#FFFFFF"/>
        <rect y="16" width="36" height="8" fill="#138808"/>
        <circle cx="18" cy="12" r="2.8" fill="none" stroke="#000080" stroke-width="0.9"/>
        <circle cx="18" cy="12" r="0.7" fill="#000080"/>
    </svg>
@elseif($flagCode === 'pt')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="14" height="24" fill="#006600"/>
        <rect x="14" width="22" height="24" fill="#FF0000"/>
        <circle cx="14" cy="12" r="4.2" fill="#FFCC00" stroke="#003399" stroke-width="0.8"/>
    </svg>
@elseif($flagCode === 'eu')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="36" height="24" fill="#003399"/>
        <circle cx="18" cy="6" r="0.9" fill="#FFCC00"/>
        <circle cx="21" cy="6.8" r="0.9" fill="#FFCC00"/>
        <circle cx="23.2" cy="9" r="0.9" fill="#FFCC00"/>
        <circle cx="24" cy="12" r="0.9" fill="#FFCC00"/>
        <circle cx="23.2" cy="15" r="0.9" fill="#FFCC00"/>
        <circle cx="21" cy="17.2" r="0.9" fill="#FFCC00"/>
        <circle cx="18" cy="18" r="0.9" fill="#FFCC00"/>
        <circle cx="15" cy="17.2" r="0.9" fill="#FFCC00"/>
        <circle cx="12.8" cy="15" r="0.9" fill="#FFCC00"/>
        <circle cx="12" cy="12" r="0.9" fill="#FFCC00"/>
        <circle cx="12.8" cy="9" r="0.9" fill="#FFCC00"/>
        <circle cx="15" cy="6.8" r="0.9" fill="#FFCC00"/>
    </svg>
@elseif($flagCode === 'gb')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="36" height="24" fill="#012169"/>
        <path d="M0,0 L36,24 M36,0 L0,24" stroke="#FFFFFF" stroke-width="4"/>
        <path d="M0,0 L36,24 M36,0 L0,24" stroke="#C8102E" stroke-width="2"/>
        <path d="M18,0 V24 M0,12 H36" stroke="#FFFFFF" stroke-width="6.5"/>
        <path d="M18,0 V24 M0,12 H36" stroke="#C8102E" stroke-width="3.8"/>
    </svg>
@elseif($flagCode === 'us')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="36" height="24" fill="#FFFFFF"/>
        <rect y="0" width="36" height="2" fill="#B22234"/>
        <rect y="4" width="36" height="2" fill="#B22234"/>
        <rect y="8" width="36" height="2" fill="#B22234"/>
        <rect y="12" width="36" height="2" fill="#B22234"/>
        <rect y="16" width="36" height="2" fill="#B22234"/>
        <rect y="20" width="36" height="2" fill="#B22234"/>
        <rect width="16" height="13" fill="#3C3B6E"/>
        <circle cx="4" cy="3.5" r="0.8" fill="#FFFFFF"/>
        <circle cx="8" cy="3.5" r="0.8" fill="#FFFFFF"/>
        <circle cx="12" cy="3.5" r="0.8" fill="#FFFFFF"/>
        <circle cx="6" cy="6.5" r="0.8" fill="#FFFFFF"/>
        <circle cx="10" cy="6.5" r="0.8" fill="#FFFFFF"/>
        <circle cx="4" cy="9.5" r="0.8" fill="#FFFFFF"/>
        <circle cx="8" cy="9.5" r="0.8" fill="#FFFFFF"/>
        <circle cx="12" cy="9.5" r="0.8" fill="#FFFFFF"/>
    </svg>
@elseif($flagCode === 'ca')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="9" height="24" fill="#FF0000"/>
        <rect x="9" width="18" height="24" fill="#FFFFFF"/>
        <rect x="27" width="9" height="24" fill="#FF0000"/>
        <path d="M18,5 L19.5,9.5 L23,8.5 L21,12 L23.5,14 L19,14.5 L18.5,18.5 H17.5 L17,14.5 L12.5,14 L15,12 L13,8.5 L16.5,9.5 Z" fill="#FF0000"/>
    </svg>
@elseif($flagCode === 'au')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="36" height="24" fill="#00008B"/>
        <rect width="16" height="11" fill="#012169"/>
        <path d="M0,0 L16,11 M16,0 L0,11" stroke="#FFFFFF" stroke-width="2"/>
        <path d="M8,0 V11 M0,5.5 H16" stroke="#FFFFFF" stroke-width="3.2"/>
        <path d="M8,0 V11 M0,5.5 H16" stroke="#C8102E" stroke-width="1.8"/>
        <circle cx="8" cy="17" r="1.6" fill="#FFFFFF"/>
        <circle cx="27" cy="6" r="1" fill="#FFFFFF"/>
        <circle cx="31" cy="10" r="1" fill="#FFFFFF"/>
        <circle cx="24" cy="12" r="1" fill="#FFFFFF"/>
        <circle cx="28" cy="16" r="1" fill="#FFFFFF"/>
    </svg>
@elseif($flagCode === 'ae')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="36" height="8" fill="#00732F"/>
        <rect y="8" width="36" height="8" fill="#FFFFFF"/>
        <rect y="16" width="36" height="8" fill="#000000"/>
        <rect width="9" height="24" fill="#FF0000"/>
    </svg>
@elseif($flagCode === 'de')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="36" height="8" fill="#000000"/>
        <rect y="8" width="36" height="8" fill="#DD0000"/>
        <rect y="16" width="36" height="8" fill="#FFCE00"/>
    </svg>
@elseif($flagCode === 'sg')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="36" height="12" fill="#EF3340"/>
        <rect y="12" width="36" height="12" fill="#FFFFFF"/>
        <circle cx="8" cy="6" r="3.6" fill="#FFFFFF"/>
        <circle cx="9.6" cy="6" r="3.1" fill="#EF3340"/>
    </svg>
@elseif($flagCode === 'fr')
    <svg class="{{ $dimClass }} rounded shadow-sm ring-1 ring-black/15 shrink-0" viewBox="0 0 36 24" aria-hidden="true">
        <rect width="12" height="24" fill="#0055A4"/>
        <rect x="12" width="12" height="24" fill="#FFFFFF"/>
        <rect x="24" width="12" height="24" fill="#EF4135"/>
    </svg>
@else
    <div class="{{ $dimClass }} rounded bg-navy-900 border border-gold-500/50 flex items-center justify-center text-[10px] font-bold uppercase text-gold-400 shrink-0">
        {{ strtoupper($flagCode ?: substr($name ?: 'GL', 0, 2)) }}
    </div>
@endif
