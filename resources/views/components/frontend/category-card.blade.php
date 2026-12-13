@props([
    'category',
])

<a href="{{ route('vehicles.index', ['category' => $category['slug']]) }}" class="ms-category-card">
    <div class="ms-category-icon" aria-hidden="true">
        @switch($category['icon'])
            @case('car')
                <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 24L9.5 14.5C10.2 12.6 12 11.5 14 11.5H26C28 11.5 29.8 12.6 30.5 14.5L34 24"/>
                    <rect x="5" y="21" width="30" height="8" rx="3"/>
                    <circle cx="11.5" cy="29.5" r="2.5"/>
                    <circle cx="28.5" cy="29.5" r="2.5"/>
                </svg>
                @break
            @case('suv')
                <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 23L8 13.5C8.6 11.5 10.4 10 12.5 10H28C30 10 31.8 11.3 32.5 13.2L35 20V27H5V23Z"/>
                    <line x1="12" y1="8" x2="28" y2="8"/>
                    <circle cx="11.5" cy="28.5" r="3"/>
                    <circle cx="28.5" cy="28.5" r="3"/>
                </svg>
                @break
            @case('van')
                <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 27V14C5 11.8 6.8 10 9 10H27.5C29.4 10 31.1 11.2 31.7 13L35 21V27H5Z"/>
                    <line x1="14" y1="10" x2="14" y2="20"/>
                    <line x1="23" y1="10" x2="23" y2="20"/>
                    <circle cx="11.5" cy="28.5" r="2.5"/>
                    <circle cx="28.5" cy="28.5" r="2.5"/>
                </svg>
                @break
            @case('motorcycle')
                <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="10" cy="27" r="4.5"/>
                    <circle cx="30" cy="27" r="4.5"/>
                    <path d="M10 27L16 17H23L27 21H31"/>
                    <path d="M19 17L22 12H26"/>
                    <path d="M15 24H24L28 27"/>
                </svg>
                @break
            @case('truck')
                <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 14H23V27H4V14Z"/>
                    <path d="M23 17H30.5L35 22V27H23V17Z"/>
                    <circle cx="11" cy="28.5" r="2.5"/>
                    <circle cx="29" cy="28.5" r="2.5"/>
                </svg>
                @break
            @default
                <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="5" y="10" width="30" height="18" rx="4"/>
                    <line x1="5" y1="20" x2="35" y2="20"/>
                    <line x1="15" y1="10" x2="15" y2="20"/>
                    <line x1="25" y1="10" x2="25" y2="20"/>
                    <circle cx="11.5" cy="29.5" r="2.5"/>
                    <circle cx="28.5" cy="29.5" r="2.5"/>
                </svg>
        @endswitch
    </div>

    <div class="ms-category-body">
        <h3 class="ms-category-name">{{ $category['name'] }}</h3>
        <p class="ms-category-sub">{{ $category['subtitle'] }}</p>
    </div>

    <span class="ms-category-cta">
        Explore Vehicles
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M3.5 8H12.5M9 4.5L12.5 8L9 11.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
</a>
