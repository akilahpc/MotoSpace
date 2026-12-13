<footer class="ms-footer">
    <div class="ms-container ms-footer-grid">
        {{-- Brand Column --}}
        <div class="ms-footer-brand">
            <a href="{{ route('home') }}" class="ms-brand ms-brand-footer" aria-label="MotoSpace Home">
                <span class="ms-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="36" height="36" rx="9" fill="#172554"/>
                        <path d="M7 22.5L10.2 14.2C10.8 12.6 12.3 11.5 14 11.5H22C23.7 11.5 25.2 12.6 25.8 14.2L29 22.5" stroke="#60A5FA" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M6.5 22.5H29.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                        <circle cx="12" cy="24.5" r="2.5" fill="#2563EB" stroke="#FFFFFF" stroke-width="1.4"/>
                        <circle cx="24" cy="24.5" r="2.5" fill="#2563EB" stroke="#FFFFFF" stroke-width="1.4"/>
                    </svg>
                </span>
                <span class="ms-brand-text">
                    <span class="ms-brand-name">Moto<span class="ms-brand-accent">Space</span></span>
                    <span class="ms-brand-sub">Your World of Vehicles.</span>
                </span>
            </a>

            <p class="ms-footer-desc">
                Discover. Compare. Buy. Sell. MotoSpace unites vehicle advertisements from authorized selling sources in one intelligent automotive marketplace.
            </p>

            <div class="ms-social-links" aria-label="Social Media">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="ms-social-link" aria-label="MotoSpace on Facebook">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 9H16V6h-2.5C11.6 6 10 7.6 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.3.2-.5.5-.5z"/></svg>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="ms-social-link" aria-label="MotoSpace on Instagram">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="4"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r="1" fill="currentColor" stroke="none"/></svg>
                </a>
                <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="ms-social-link" aria-label="MotoSpace on X">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.2 4H21l-6.6 7.5L22 20h-6l-4.7-6.1L6 20H3.2l7-8L2.8 4H9l4.2 5.6L18.2 4zm-1 14.3h1.6L7.7 5.6H6l11.2 12.7z"/></svg>
                </a>
                <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="ms-social-link" aria-label="MotoSpace on YouTube">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5a2.7 2.7 0 0 0-1.9 1.9C2 8.9 2 12 2 12s0 3.1.4 4.8a2.7 2.7 0 0 0 1.9 1.9c1.7.5 7.7.5 7.7.5s6 0 7.7-.5a2.7 2.7 0 0 0 1.9-1.9c.4-1.7.4-4.8.4-4.8s0-3.1-.4-4.8zM10 15V9l5.2 3-5.2 3z"/></svg>
                </a>
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="ms-footer-col">
            <h3 class="ms-footer-heading">Quick Links</h3>
            <ul class="ms-footer-list">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('vehicles.index') }}">Browse Vehicles</a></li>
                <li><a href="{{ route('compare.index') }}">Compare Vehicles</a></li>
                <li><a href="{{ route('ai-assistant.index') }}">AI Assistant</a></li>
                <li><a href="{{ route('vehicles.create') }}">Sell Your Vehicle</a></li>
            </ul>
        </div>

        {{-- Vehicle Categories --}}
        <div class="ms-footer-col">
            <h3 class="ms-footer-heading">Vehicle Categories</h3>
            <ul class="ms-footer-list">
                <li><a href="{{ route('vehicles.index', ['category' => 'cars']) }}">Cars</a></li>
                <li><a href="{{ route('vehicles.index', ['category' => 'suvs']) }}">SUVs</a></li>
                <li><a href="{{ route('vehicles.index', ['category' => 'vans']) }}">Vans</a></li>
                <li><a href="{{ route('vehicles.index', ['category' => 'motorcycles']) }}">Motorcycles</a></li>
                <li><a href="{{ route('vehicles.index', ['category' => 'trucks']) }}">Trucks</a></li>
                <li><a href="{{ route('vehicles.index', ['category' => 'buses']) }}">Buses</a></li>
            </ul>
        </div>

        {{-- Company & Legal --}}
        <div class="ms-footer-col">
            <h3 class="ms-footer-heading">Company</h3>
            <ul class="ms-footer-list">
                <li><a href="{{ route('pages.about') }}">About Us</a></li>
                <li><a href="{{ route('pages.contact') }}">Contact Us</a></li>
                <li><a href="{{ route('pages.privacy') }}">Privacy Policy</a></li>
                <li><a href="{{ route('pages.terms') }}">Terms and Conditions</a></li>
            </ul>
        </div>
    </div>

    <div class="ms-footer-bottom">
        <div class="ms-container ms-footer-bottom-inner">
            <p>© 2026 MotoSpace. All Rights Reserved.</p>
            <p class="ms-footer-tagline">Your World of Vehicles. &bull; Discover. Compare. Buy. Sell.</p>
        </div>
    </div>
</footer>
