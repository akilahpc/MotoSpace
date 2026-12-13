@extends('layouts.frontend')

@section('title', 'MotoSpace — Your World of Vehicles.')

@section('content')
    {{-- Section 02: Hero Section + Section 03: Advanced Vehicle Search --}}
    <section class="ms-hero" aria-labelledby="hero-heading">
        <div class="ms-hero-media" aria-hidden="true">
            <img src="{{ asset('images/hero-showroom.svg') }}"
                 alt=""
                 class="ms-hero-bg"
                 width="1600"
                 height="900">
            <div class="ms-hero-overlay"></div>
        </div>

        <div class="ms-container ms-hero-inner">
            <div class="ms-hero-content">
                <span class="ms-hero-eyebrow">MotoSpace &bull; Discover. Compare. Buy. Sell.</span>
                <h1 id="hero-heading" class="ms-hero-title">Find Your Perfect Vehicle.</h1>
                <p class="ms-hero-subtitle">
                    Explore thousands of vehicle listings, compare your options, and make smarter buying decisions with MotoSpace.
                </p>

                <div class="ms-hero-ctas">
                    <a href="{{ route('vehicles.index') }}" class="ms-btn ms-btn-primary ms-btn-lg">
                        Explore Vehicles
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4.5 10H15.5M11 5.5L15.5 10L11 14.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <a href="{{ route('vehicles.create') }}" class="ms-btn ms-btn-hero-secondary ms-btn-lg">
                        Sell Your Vehicle
                    </a>
                </div>
            </div>

            {{-- Section 03: Advanced Vehicle Search --}}
            <div class="ms-hero-search-wrap">
                <x-frontend.search-form
                    :categories="$searchCategories"
                    :brands="$popularBrands"
                    :filters="$activeFilters"
                    :reset-url="route('home')" />
            </div>
        </div>
    </section>

    {{-- Section 04: Browse by Vehicle Category --}}
    <section class="ms-section ms-section-white" aria-labelledby="categories-heading">
        <div class="ms-container">
            <div class="ms-section-head">
                <div>
                    <span class="ms-section-kicker">Vehicle Types</span>
                    <h2 id="categories-heading" class="ms-section-title">Browse by Vehicle Category</h2>
                    <p class="ms-section-subtitle">Select a category to jump directly into filtered vehicle listings.</p>
                </div>
                <a href="{{ route('vehicles.index') }}" class="ms-link-arrow">
                    All Categories
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M3.5 8H12.5M9 4.5L12.5 8L9 11.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

            <div class="ms-category-grid">
                @foreach ($browseCategories as $category)
                    <x-frontend.category-card :category="$category" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 05: Featured Vehicles --}}
    <section class="ms-section ms-section-muted" aria-labelledby="featured-heading">
        <div class="ms-container">
            <div class="ms-section-head">
                <div>
                    <div class="ms-title-badge-row">
                        <span class="ms-section-kicker">Curated Selection</span>
                        @if ($featuredAreSample)
                            <span class="ms-preview-pill">Development Preview Data</span>
                        @endif
                    </div>
                    <h2 id="featured-heading" class="ms-section-title">Featured Vehicles</h2>
                    <p class="ms-section-subtitle">Highlighted listings from authorized sellers ready for inspection and comparison.</p>
                </div>
                <a href="{{ route('vehicles.index') }}" class="ms-link-arrow">
                    Browse All Listings
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M3.5 8H12.5M9 4.5L12.5 8L9 11.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

            @if (count($featuredVehicles) > 0)
                <div class="ms-vehicle-grid">
                    @foreach ($featuredVehicles as $vehicle)
                        <x-frontend.vehicle-card :vehicle="$vehicle" :compare-ids="$compareIds" />
                    @endforeach
                </div>
            @else
                <div class="ms-empty-state">
                    <h3>No featured vehicles available right now</h3>
                    <p>Featured listings will appear here once approved vehicles are published to MotoSpace.</p>
                    <a href="{{ route('vehicles.index') }}" class="ms-btn ms-btn-primary ms-btn-sm">Browse All Vehicles</a>
                </div>
            @endif
        </div>
    </section>

    {{-- Section 06: Popular Vehicle Brands --}}
    <section class="ms-section ms-section-white" aria-labelledby="brands-heading">
        <div class="ms-container">
            <div class="ms-section-head">
                <div>
                    <div class="ms-title-badge-row">
                        <span class="ms-section-kicker">Trusted Manufacturers</span>
                        @if ($brandsAreSample)
                            <span class="ms-preview-pill">Presentation Brands</span>
                        @endif
                    </div>
                    <h2 id="brands-heading" class="ms-section-title">Popular Vehicle Brands</h2>
                    <p class="ms-section-subtitle">Explore vehicles from the world's most sought-after automotive marques.</p>
                </div>
            </div>

            <div class="ms-brand-grid">
                @foreach ($popularBrands as $brand)
                    <a href="{{ route('vehicles.index', ['brand' => $brand['slug']]) }}" class="ms-brand-card">
                        <span class="ms-brand-emblem" aria-hidden="true">{{ $brand['code'] }}</span>
                        <span class="ms-brand-info">
                            <span class="ms-brand-title">{{ $brand['name'] }}</span>
                            <span class="ms-brand-origin">{{ $brand['origin'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 07: Recently Added Vehicles --}}
    <section class="ms-section ms-section-muted" aria-labelledby="latest-heading">
        <div class="ms-container">
            <div class="ms-section-head">
                <div>
                    <div class="ms-title-badge-row">
                        <span class="ms-section-kicker">Fresh Arrivals</span>
                        @if ($latestAreSample)
                            <span class="ms-preview-pill">Development Preview Data</span>
                        @endif
                    </div>
                    <h2 id="latest-heading" class="ms-section-title">Recently Added Vehicles</h2>
                    <p class="ms-section-subtitle">The latest approved vehicle advertisements sorted by published date.</p>
                </div>
                <a href="{{ route('vehicles.index') }}" class="ms-btn ms-btn-outline ms-btn-sm">
                    View All Vehicles
                </a>
            </div>

            @if (count($latestVehicles) > 0)
                <div class="ms-vehicle-grid">
                    @foreach ($latestVehicles as $vehicle)
                        <x-frontend.vehicle-card :vehicle="$vehicle" :compare-ids="$compareIds" />
                    @endforeach
                </div>
            @else
                <div class="ms-empty-state">
                    <h3>No recent vehicle listings yet</h3>
                    <p>Check back soon or be the first to advertise your vehicle on MotoSpace.</p>
                    <a href="{{ route('vehicles.create') }}" class="ms-btn ms-btn-primary ms-btn-sm">Post Your Advertisement</a>
                </div>
            @endif
        </div>
    </section>

    {{-- Section 08: Vehicle Comparison Promotion --}}
    <section class="ms-section ms-section-white" aria-labelledby="compare-promo-heading">
        <div class="ms-container">
            <div class="ms-promo-split">
                <div class="ms-promo-content">
                    <span class="ms-section-kicker">Side-by-Side Analysis</span>
                    <h2 id="compare-promo-heading" class="ms-section-title">Compare Vehicles. Make Smarter Decisions.</h2>
                    <p class="ms-promo-text">
                        Compare specifications, prices, features and performance to find the vehicle that best matches your needs.
                    </p>
                    <ul class="ms-check-list">
                        <li>Evaluate engine specs, fuel efficiency &amp; transmission side by side</li>
                        <li>Spot price-to-mileage value across multiple authorized listings</li>
                        <li>Shortlist up to four vehicles directly from your search results</li>
                    </ul>
                    <div class="ms-promo-actions">
                        <a href="{{ route('compare.index') }}" class="ms-btn ms-btn-primary">
                            Compare Vehicles
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4.5 10H15.5M11 5.5L15.5 10L11 14.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="ms-promo-visual">
                    <img src="{{ asset('images/promo-compare.svg') }}"
                         alt="Side-by-side vehicle comparison preview on MotoSpace"
                         class="ms-promo-img"
                         loading="lazy"
                         width="800"
                         height="600">
                </div>
            </div>
        </div>
    </section>

    {{-- Section 09: AI Vehicle Assistant Promotion --}}
    <section class="ms-section ms-section-navy" aria-labelledby="ai-promo-heading">
        <div class="ms-container">
            <div class="ms-ai-grid">
                <div class="ms-ai-copy">
                    <div class="ms-title-badge-row">
                        <span class="ms-ai-pill">AI Discovery &bull; Upcoming Module Preview</span>
                    </div>
                    <h2 id="ai-promo-heading" class="ms-section-title ms-text-white">Find Your Perfect Vehicle with AI.</h2>
                    <p class="ms-ai-text">
                        Get intelligent vehicle recommendations based on your budget, preferences and requirements.
                    </p>
                    <p class="ms-ai-note">
                        Interactive AI backend integration is scheduled for an upcoming release. Preview the planned capabilities below.
                    </p>
                    <div class="ms-promo-actions">
                        <a href="{{ route('ai-assistant.index') }}" class="ms-btn ms-btn-primary">
                            Explore AI Assistant
                            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4.5 10H15.5M11 5.5L15.5 10L11 14.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="ms-ai-cards">
                    <div class="ms-ai-card">
                        <span class="ms-ai-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3l2.1 5.4L19.5 10l-5.4 2.1L12 17.5l-2.1-5.4L4.5 10l5.4-1.6L12 3z" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <h3>Smart Vehicle Recommendations</h3>
                        <p>Tailored vehicle shortlists matched to your daily commute, family size, and target budget.</p>
                    </div>

                    <div class="ms-ai-card">
                        <span class="ms-ai-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M7 4v16M7 4L4 7M7 4l3 3M17 20V4m0 16l-3-3m3 3l3-3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <h3>AI Vehicle Comparison</h3>
                        <p>Clear summaries highlighting trade-offs between comfort, running costs, and performance.</p>
                    </div>

                    <div class="ms-ai-card">
                        <span class="ms-ai-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 17l5-5 4 4 7-8" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 8h4v4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <h3>Vehicle Price Insights</h3>
                        <p>Market-aligned value context across similar model years, mileages, and trim levels.</p>
                    </div>

                    <div class="ms-ai-card">
                        <span class="ms-ai-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="M20 20l-3.5-3.5" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <h3>Personalized Vehicle Discovery</h3>
                        <p>Natural preference filtering across fuel types, body styles, and authorized sellers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 10: Sell Your Vehicle Promotion --}}
    <section class="ms-section ms-section-white" aria-labelledby="sell-promo-heading">
        <div class="ms-container">
            <div class="ms-sell-banner">
                <div class="ms-sell-copy">
                    <span class="ms-section-kicker ms-kicker-light">Seller Marketplace</span>
                    <h2 id="sell-promo-heading" class="ms-sell-title">Ready to Sell Your Vehicle?</h2>
                    <p class="ms-sell-text">
                        Reach potential buyers and showcase your vehicle to a wider audience with MotoSpace.
                    </p>
                </div>
                <div class="ms-sell-cta">
                    <a href="{{ route('vehicles.create') }}" class="ms-btn ms-btn-white ms-btn-lg">
                        Post Your Advertisement
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 11: Why Choose MotoSpace? --}}
    <section class="ms-section ms-section-muted" aria-labelledby="why-heading">
        <div class="ms-container">
            <div class="ms-section-head ms-section-head-center">
                <span class="ms-section-kicker">The MotoSpace Advantage</span>
                <h2 id="why-heading" class="ms-section-title">Why Choose MotoSpace?</h2>
                <p class="ms-section-subtitle">Built for transparent discovery, smarter comparisons, and direct seller connections.</p>
            </div>

            <div class="ms-features-grid">
                <article class="ms-feature-card">
                    <div class="ms-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="8" height="7" rx="1.5"/>
                            <rect x="13" y="4" width="8" height="7" rx="1.5"/>
                            <rect x="3" y="13" width="8" height="7" rx="1.5"/>
                            <rect x="13" y="13" width="8" height="7" rx="1.5"/>
                        </svg>
                    </div>
                    <h3>All Vehicles in One Place</h3>
                    <p>Explore cars, SUVs, motorcycles, vans, trucks, and buses from multiple authorized sources in one unified search.</p>
                </article>

                <article class="ms-feature-card">
                    <div class="ms-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M7 4v16M7 4L4 7M7 4l3 3M17 20V4m0 16l-3-3m3 3l3-3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3>Smart Vehicle Comparison</h3>
                    <p>Line up specifications, pricing, mileage, and drivetrain details side by side to narrow your shortlist confidently.</p>
                </article>

                <article class="ms-feature-card">
                    <div class="ms-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 3l2.1 5.4L19.5 10l-5.4 2.1L12 17.5l-2.1-5.4L4.5 10l5.4-1.6L12 3z" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3>AI-Powered Discovery</h3>
                    <p>Designed for intelligent vehicle recommendations and price insights tailored to your real-world driving needs.</p>
                </article>

                <article class="ms-feature-card">
                    <div class="ms-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3>Easy Seller Connections</h3>
                    <p>Connect directly with verified dealerships and private sellers when you are ready to inspect or purchase.</p>
                </article>
            </div>
        </div>
    </section>
@endsection
