@extends('layouts.frontend')

@section('title', ($vehicle ? $vehicle['year'] . ' ' . $vehicle['brand'] . ' ' . $vehicle['model'] : 'Vehicle Details') . ' — MotoSpace')

@section('content')
    <section class="ms-section ms-section-muted">
        <div class="ms-container">
            <div class="ms-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('vehicles.index') }}">Browse Vehicles</a>
                <span aria-hidden="true">/</span>
                <span>{{ $vehicle ? $vehicle['brand'] . ' ' . $vehicle['model'] : $slug }}</span>
            </div>

            @if ($vehicle)
                <div class="ms-detail-placeholder">
                    <div class="ms-detail-media">
                        <img src="{{ asset($vehicle['image']) }}"
                             alt="{{ $vehicle['year'] }} {{ $vehicle['brand'] }} {{ $vehicle['model'] }}"
                             class="ms-detail-img">
                        @if (! empty($vehicle['is_sample']))
                            <span class="ms-badge ms-badge-sample ms-detail-badge">Development Preview Listing</span>
                        @endif
                    </div>

                    <div class="ms-detail-info">
                        <span class="ms-section-kicker">{{ $vehicle['category_name'] }} &bull; {{ $vehicle['year'] }}</span>
                        <h1 class="ms-section-title">{{ $vehicle['brand'] }} {{ $vehicle['model'] }}</h1>
                        <p class="ms-detail-price">${{ number_format((int) $vehicle['price']) }}</p>

                        <dl class="ms-detail-specs">
                            <div><dt>Mileage</dt><dd>{{ number_format((int) $vehicle['mileage']) }} km</dd></div>
                            <div><dt>Fuel Type</dt><dd>{{ $vehicle['fuel_type'] }}</dd></div>
                            <div><dt>Transmission</dt><dd>{{ $vehicle['transmission'] }}</dd></div>
                            <div><dt>Location</dt><dd>{{ $vehicle['location'] }}</dd></div>
                        </dl>

                        <div class="ms-placeholder-notice">
                            <strong>Vehicle Detail Module Integration Point:</strong>
                            Full seller contact forms, multi-image galleries, and complete specification tables will be added in the Vehicle Management phase.
                        </div>

                        <div class="ms-detail-actions">
                            <a href="{{ route('vehicles.index') }}" class="ms-btn ms-btn-outline">Back to Browse</a>
                            <a href="{{ route('compare.index') }}" class="ms-btn ms-btn-primary">Go to Compare</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="ms-empty-state">
                    <h1>Vehicle Details Preview</h1>
                    <p>This vehicle detail route integration point (<code>{{ $slug }}</code>) will connect to live vehicle records in a future development phase.</p>
                    <a href="{{ route('home') }}" class="ms-btn ms-btn-primary ms-btn-sm">Return to Home</a>
                </div>
            @endif
        </div>
    </section>
@endsection
