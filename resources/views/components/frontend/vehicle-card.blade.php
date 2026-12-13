@props([
    'vehicle',
    'compareIds' => [],
])

@php
    $isInCompare = in_array((string) $vehicle['id'], $compareIds, true);
    $vehicleTitle = trim(($vehicle['brand'] ?? '') . ' ' . ($vehicle['model'] ?? ''));
@endphp

<article class="ms-vehicle-card">
    <div class="ms-vehicle-media">
        <a href="{{ route('vehicles.show', $vehicle['slug']) }}" class="ms-vehicle-img-link">
            <img src="{{ asset($vehicle['image']) }}"
                 alt="{{ $vehicle['year'] }} {{ $vehicleTitle }}"
                 class="ms-vehicle-img"
                 loading="lazy"
                 width="800"
                 height="500">
        </a>

        <div class="ms-vehicle-badges">
            @if (! empty($vehicle['is_featured']))
                <span class="ms-badge ms-badge-featured">Featured</span>
            @endif
            @if (! empty($vehicle['is_sample']))
                <span class="ms-badge ms-badge-sample">Preview</span>
            @endif
        </div>

        <button type="button"
                class="ms-icon-btn ms-fav-btn"
                data-favorite-toggle
                data-vehicle-id="{{ $vehicle['id'] }}"
                aria-pressed="false"
                aria-label="Save {{ $vehicle['year'] }} {{ $vehicleTitle }} to favorites"
                title="Save to favorites">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M12 20.5s-7.5-4.6-9.5-9.2C.9 7.6 3.5 4.5 7 4.5c2 0 3.7 1 5 2.6 1.3-1.6 3-2.6 5-2.6 3.5 0 6.1 3.1 4.5 6.8-2 4.6-9.5 9.2-9.5 9.2z" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>

    <div class="ms-vehicle-body">
        <div class="ms-vehicle-meta-top">
            <span class="ms-vehicle-year">{{ $vehicle['year'] }}</span>
            <span class="ms-vehicle-category">{{ $vehicle['category_name'] }}</span>
        </div>

        <h3 class="ms-vehicle-title">
            <a href="{{ route('vehicles.show', $vehicle['slug']) }}">{{ $vehicleTitle }}</a>
        </h3>

        <div class="ms-vehicle-price-row">
            <span class="ms-vehicle-price">${{ number_format((int) $vehicle['price']) }}</span>
            <span class="ms-vehicle-location">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path d="M8 14s5-4.4 5-8a5 5 0 1 0-10 0c0 3.6 5 8 5 8z"/>
                    <circle cx="8" cy="6" r="1.6"/>
                </svg>
                {{ $vehicle['location'] }}
            </span>
        </div>

        <dl class="ms-vehicle-specs">
            <div class="ms-spec-item">
                <dt class="ms-sr-only">Mileage</dt>
                <dd>{{ number_format((int) $vehicle['mileage']) }} km</dd>
            </div>
            <div class="ms-spec-item">
                <dt class="ms-sr-only">Fuel Type</dt>
                <dd>{{ $vehicle['fuel_type'] }}</dd>
            </div>
            <div class="ms-spec-item">
                <dt class="ms-sr-only">Transmission</dt>
                <dd>{{ $vehicle['transmission'] }}</dd>
            </div>
        </dl>

        <div class="ms-vehicle-actions">
            <a href="{{ route('vehicles.show', $vehicle['slug']) }}" class="ms-btn ms-btn-primary ms-btn-sm ms-vehicle-details-btn">
                View Details
            </a>
            <button type="button"
                    class="ms-btn ms-btn-outline ms-btn-sm ms-compare-btn {{ $isInCompare ? 'is-selected' : '' }}"
                    data-compare-toggle
                    data-vehicle-id="{{ $vehicle['id'] }}"
                    aria-pressed="{{ $isInCompare ? 'true' : 'false' }}">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M6 4v12M6 4L3 7M6 4l3 3M14 16V4m0 12l-3-3m3 3l3-3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="ms-compare-btn-text">{{ $isInCompare ? 'In Compare' : 'Compare' }}</span>
            </button>
        </div>
    </div>
</article>
