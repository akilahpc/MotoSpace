@props([
    'compareCount' => 0,
])

@php
    $loginUrl = Route::has('login') ? route('login') : route('auth.login');
    $registerUrl = Route::has('register') ? route('register') : route('auth.register');
@endphp

<header class="ms-navbar" id="ms-navbar">
    <div class="ms-container ms-navbar-inner">
        {{-- Brand Logo --}}
        <a href="{{ route('home') }}" class="ms-brand" aria-label="MotoSpace Home">
            <span class="ms-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="36" height="36" rx="9" fill="#0B132B"/>
                    <path d="M7 22.5L10.2 14.2C10.8 12.6 12.3 11.5 14 11.5H22C23.7 11.5 25.2 12.6 25.8 14.2L29 22.5" stroke="#60A5FA" stroke-width="2.2" stroke-linecap="round"/>
                    <path d="M6.5 22.5H29.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                    <circle cx="12" cy="24.5" r="2.5" fill="#2563EB" stroke="#FFFFFF" stroke-width="1.4"/>
                    <circle cx="24" cy="24.5" r="2.5" fill="#2563EB" stroke="#FFFFFF" stroke-width="1.4"/>
                </svg>
            </span>
            <span class="ms-brand-text">
                <span class="ms-brand-name">Moto<span class="ms-brand-accent">Space</span></span>
                <span class="ms-brand-sub">Your World of Vehicles</span>
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <nav class="ms-nav-desktop" aria-label="Primary Navigation">
            <ul class="ms-nav-list">
                <li>
                    <a href="{{ route('home') }}"
                       class="ms-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}"
                       @if (request()->routeIs('home')) aria-current="page" @endif>
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('vehicles.index') }}"
                       class="ms-nav-link {{ request()->routeIs('vehicles.index', 'vehicles.show') ? 'is-active' : '' }}"
                       @if (request()->routeIs('vehicles.index', 'vehicles.show')) aria-current="page" @endif>
                        Browse Vehicles
                    </a>
                </li>
                <li>
                    <a href="{{ route('compare.index') }}"
                       class="ms-nav-link {{ request()->routeIs('compare.index') ? 'is-active' : '' }}"
                       @if (request()->routeIs('compare.index')) aria-current="page" @endif>
                        Compare Vehicles
                        <span id="ms-nav-compare-badge"
                              class="ms-nav-badge {{ $compareCount > 0 ? '' : 'is-hidden' }}">
                            {{ $compareCount }}
                        </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('ai-assistant.index') }}"
                       class="ms-nav-link {{ request()->routeIs('ai-assistant.index') ? 'is-active' : '' }}"
                       @if (request()->routeIs('ai-assistant.index')) aria-current="page" @endif>
                        AI Assistant
                    </a>
                </li>
                <li>
                    <a href="{{ route('vehicles.create') }}"
                       class="ms-nav-link {{ request()->routeIs('vehicles.create') ? 'is-active' : '' }}"
                       @if (request()->routeIs('vehicles.create')) aria-current="page" @endif>
                        Sell Your Vehicle
                    </a>
                </li>
            </ul>
        </nav>

        {{-- Desktop Auth Actions --}}
        <div class="ms-nav-actions">
            @auth
                <span class="ms-nav-user">{{ Auth::user()->name }}</span>
                @if (Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}" class="ms-btn ms-btn-primary ms-btn-sm">Dashboard</a>
                @endif
            @else
                <a href="{{ $loginUrl }}"
                   class="ms-nav-auth-link {{ request()->routeIs('auth.login', 'login') ? 'is-active' : '' }}">
                    Login
                </a>
                <a href="{{ $registerUrl }}" class="ms-btn ms-btn-primary ms-btn-sm">
                    Register
                </a>
            @endauth

            {{-- Mobile Hamburger Button --}}
            <button type="button"
                    class="ms-mobile-toggle"
                    id="ms-mobile-toggle"
                    aria-expanded="false"
                    aria-controls="ms-mobile-menu"
                    aria-label="Toggle navigation menu">
                <svg class="ms-icon-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="7" x2="20" y2="7"/>
                    <line x1="4" y1="12" x2="20" y2="12"/>
                    <line x1="4" y1="17" x2="20" y2="17"/>
                </svg>
                <svg class="ms-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="6" y1="6" x2="18" y2="18"/>
                    <line x1="18" y1="6" x2="6" y2="18"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div id="ms-mobile-menu" class="ms-mobile-menu" hidden>
        <nav aria-label="Mobile Navigation" class="ms-container ms-mobile-menu-inner">
            <a href="{{ route('home') }}" class="ms-mobile-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
            <a href="{{ route('vehicles.index') }}" class="ms-mobile-link {{ request()->routeIs('vehicles.index', 'vehicles.show') ? 'is-active' : '' }}">Browse Vehicles</a>
            <a href="{{ route('compare.index') }}" class="ms-mobile-link {{ request()->routeIs('compare.index') ? 'is-active' : '' }}">
                Compare Vehicles
                @if ($compareCount > 0)
                    <span class="ms-nav-badge">{{ $compareCount }}</span>
                @endif
            </a>
            <a href="{{ route('ai-assistant.index') }}" class="ms-mobile-link {{ request()->routeIs('ai-assistant.index') ? 'is-active' : '' }}">AI Assistant</a>
            <a href="{{ route('vehicles.create') }}" class="ms-mobile-link {{ request()->routeIs('vehicles.create') ? 'is-active' : '' }}">Sell Your Vehicle</a>

            <div class="ms-mobile-auth">
                @auth
                    <span class="ms-nav-user">{{ Auth::user()->name }}</span>
                @else
                    <a href="{{ $loginUrl }}" class="ms-btn ms-btn-outline ms-btn-full">Login</a>
                    <a href="{{ $registerUrl }}" class="ms-btn ms-btn-primary ms-btn-full">Register</a>
                @endauth
            </div>
        </nav>
    </div>
</header>
