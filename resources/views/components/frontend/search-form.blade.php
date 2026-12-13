@props([
    'categories' => [],
    'brands' => [],
    'filters' => [],
    'resetUrl' => null,
])

@php
    $selectedCategory = old('category', $filters['category'] ?? request('category', ''));
    $selectedBrand = old('brand', $filters['brand'] ?? request('brand', ''));
    $selectedModel = old('model', $filters['model'] ?? request('model', ''));
    $selectedMinPrice = old('min_price', $filters['min_price'] ?? request('min_price', ''));
    $selectedMaxPrice = old('max_price', $filters['max_price'] ?? request('max_price', ''));
    $selectedLocation = old('location', $filters['location'] ?? request('location', ''));
    $clearDestination = $resetUrl ?? route('home');
@endphp

<div class="ms-search-card">
    <div class="ms-search-header">
        <div>
            <span class="ms-search-kicker">Advanced Vehicle Search</span>
            <h2 class="ms-search-title">Search across categories, brands, price &amp; location</h2>
        </div>
        <span class="ms-search-hint">Combined multi-filter search</span>
    </div>

    @if ($errors->any())
        <div class="ms-form-errors" role="alert">
            <strong>Please review your search filters:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vehicles.search') }}"
          method="GET"
          class="ms-search-form"
          id="ms-vehicle-search-form"
          novalidate>
        <div class="ms-search-grid">
            {{-- 1. Vehicle Category --}}
            <div class="ms-field">
                <label for="search-category" class="ms-label">Vehicle Category</label>
                <select id="search-category" name="category" class="ms-input @error('category') is-invalid @enderror">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category['slug'] }}" @selected($selectedCategory === $category['slug'])>
                            {{ $category['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 2. Brand --}}
            <div class="ms-field">
                <label for="search-brand" class="ms-label">Brand</label>
                <select id="search-brand" name="brand" class="ms-input @error('brand') is-invalid @enderror">
                    <option value="">All Brands</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand['slug'] }}" @selected(strtolower((string) $selectedBrand) === strtolower($brand['slug']))>
                            {{ $brand['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 3. Model --}}
            <div class="ms-field">
                <label for="search-model" class="ms-label">Model</label>
                <input id="search-model"
                       type="text"
                       name="model"
                       value="{{ $selectedModel }}"
                       placeholder="e.g. Camry, X5, Swift"
                       maxlength="80"
                       class="ms-input @error('model') is-invalid @enderror">
            </div>

            {{-- 4. Minimum Price --}}
            <div class="ms-field">
                <label for="search-min-price" class="ms-label">Minimum Price ($)</label>
                <input id="search-min-price"
                       type="number"
                       name="min_price"
                       value="{{ $selectedMinPrice }}"
                       placeholder="e.g. 15000"
                       min="0"
                       step="500"
                       class="ms-input @error('min_price') is-invalid @enderror">
            </div>

            {{-- 5. Maximum Price --}}
            <div class="ms-field">
                <label for="search-max-price" class="ms-label">Maximum Price ($)</label>
                <input id="search-max-price"
                       type="number"
                       name="max_price"
                       value="{{ $selectedMaxPrice }}"
                       placeholder="e.g. 75000"
                       min="0"
                       step="500"
                       class="ms-input @error('max_price') is-invalid @enderror">
            </div>

            {{-- 6. Location --}}
            <div class="ms-field">
                <label for="search-location" class="ms-label">Location</label>
                <input id="search-location"
                       type="text"
                       name="location"
                       value="{{ $selectedLocation }}"
                       placeholder="City or region"
                       maxlength="100"
                       class="ms-input @error('location') is-invalid @enderror">
            </div>
        </div>

        <div class="ms-search-actions">
            <a href="{{ $clearDestination }}"
               class="ms-btn ms-btn-ghost"
               data-clear-search-form>
                Clear Filters
            </a>
            <button type="submit" class="ms-btn ms-btn-primary ms-btn-search" id="ms-search-submit">
                <svg class="ms-btn-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="9" cy="9" r="6"/>
                    <path d="M13.5 13.5L17.5 17.5" stroke-linecap="round"/>
                </svg>
                <span class="ms-btn-label">Search Vehicles</span>
                <span class="ms-btn-spinner" aria-hidden="true"></span>
            </button>
        </div>
    </form>
</div>
