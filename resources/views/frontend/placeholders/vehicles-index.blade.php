@extends('layouts.frontend')

@section('title', 'Browse Vehicles — MotoSpace')

@section('content')
    <section class="ms-subhero">
        <div class="ms-container">
            <div class="ms-subhero-head">
                <span class="ms-section-kicker ms-kicker-light">Vehicle Browsing Integration Point</span>
                <h1 class="ms-subhero-title">Browse Vehicles</h1>
                <p class="ms-subhero-text">
                    Search filters, category selections, and brand links route cleanly here with validated GET parameters.
                    The full multi-source inventory &amp; pagination module will be built in the next development phase.
                </p>
            </div>

            <x-frontend.search-form
                :categories="$searchCategories"
                :brands="$popularBrands"
                :filters="$activeFilters"
                :reset-url="route('vehicles.index')" />
        </div>
    </section>

    <section class="ms-section ms-section-muted">
        <div class="ms-container">
            <div class="ms-section-head">
                <div>
                    <div class="ms-title-badge-row">
                        <span class="ms-section-kicker">Search Results Preview</span>
                        @if ($vehiclesAreSample)
                            <span class="ms-preview-pill">Development Preview Data</span>
                        @endif
                    </div>
                    <h2 class="ms-section-title">
                        {{ count($vehicles) }} {{ count($vehicles) === 1 ? 'Vehicle' : 'Vehicles' }} Matched
                    </h2>
                    @if (! empty($activeFilters))
                        <div class="ms-filter-chips">
                            @foreach ($activeFilters as $key => $value)
                                <span class="ms-filter-chip">
                                    <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}
                                </span>
                            @endforeach
                            <a href="{{ route('vehicles.index') }}" class="ms-chip-clear">Clear all</a>
                        </div>
                    @endif
                </div>
                <a href="{{ route('home') }}" class="ms-btn ms-btn-outline ms-btn-sm">Back to Home</a>
            </div>

            @if (count($vehicles) > 0)
                <div class="ms-vehicle-grid">
                    @foreach ($vehicles as $vehicle)
                        <x-frontend.vehicle-card :vehicle="$vehicle" :compare-ids="$compareIds" />
                    @endforeach
                </div>
            @else
                <div class="ms-empty-state">
                    <h3>No vehicles match your current filters</h3>
                    <p>Try widening your price range, clearing the location filter, or browsing all categories.</p>
                    <a href="{{ route('vehicles.index') }}" class="ms-btn ms-btn-primary ms-btn-sm">Reset Filters</a>
                </div>
            @endif
        </div>
    </section>
@endsection
