<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'MotoSpace — Your World of Vehicles. Discover, compare, buy, and sell vehicles from authorized sources in one intelligent automotive marketplace.')">

    <title>@yield('title', 'MotoSpace — Your World of Vehicles')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/motospace.css') }}">
        <script src="{{ asset('js/motospace.js') }}" defer></script>
    @endif
</head>
<body class="ms-body"
      data-compare-url="{{ route('compare.toggle') }}"
      data-favorite-url="{{ route('favorites.toggle') }}"
      data-compare-page-url="{{ route('compare.index') }}">

    <a href="#main-content" class="ms-skip-link">Skip to main content</a>

    <x-frontend.navbar :compare-count="count(session('compare_vehicles', []))" />

    @if (session('status'))
        <div class="ms-container ms-flash-wrap" role="status" aria-live="polite">
            <div class="ms-flash">
                <span>{{ session('status') }}</span>
                <button type="button" class="ms-flash-close" data-dismiss-flash aria-label="Dismiss notification">&times;</button>
            </div>
        </div>
    @endif

    <main id="main-content" class="ms-main">
        @yield('content')
    </main>

    {{-- Floating Compare Tray --}}
    @php
        $sessionCompareCount = count(session('compare_vehicles', []));
    @endphp
    <div id="ms-compare-tray"
         class="ms-compare-tray {{ $sessionCompareCount > 0 ? 'is-visible' : '' }}"
         role="region"
         aria-label="Vehicle comparison selection">
        <div class="ms-compare-tray-inner">
            <div class="ms-compare-tray-info">
                <span class="ms-compare-tray-dot" aria-hidden="true"></span>
                <span>
                    <strong id="ms-compare-tray-count">{{ $sessionCompareCount }}</strong>
                    <span id="ms-compare-tray-label">{{ $sessionCompareCount === 1 ? 'vehicle' : 'vehicles' }} selected for comparison</span>
                </span>
            </div>
            <div class="ms-compare-tray-actions">
                <a href="{{ route('compare.index') }}" class="ms-btn ms-btn-primary ms-btn-sm">
                    Compare Now
                </a>
            </div>
        </div>
    </div>

    {{-- Live Toast Container --}}
    <div id="ms-toast" class="ms-toast" role="status" aria-live="polite" hidden></div>

    <x-frontend.footer />
</body>
</html>
