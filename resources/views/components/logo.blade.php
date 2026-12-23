@props(['class' => 'size-10'])
{{-- Logo fiktif UNBA: buku terbuka (ilmu) di atas gelombang sungai (Banua). --}}
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo {{ $site->site_short_name }}">
    <rect width="48" height="48" rx="13" fill="#142C62"/>
    <path d="M11 14.5c4.3-2.2 8.6-2.1 13 1 4.4-3.1 8.7-3.2 13-1v16.5c-4.3-2.1-8.6-2-13 1-4.4-3-8.7-3.1-13-1z" fill="#F2A900"/>
    <path d="M24 15.5V32" stroke="#142C62" stroke-width="2" stroke-linecap="round"/>
    <path d="M9.5 38c3.2 2 6.3 2 9.5 0s6.3-2 9.5 0 6.3 2 9.5 0" stroke="#87B4FB" stroke-width="2.4" fill="none" stroke-linecap="round"/>
</svg>
