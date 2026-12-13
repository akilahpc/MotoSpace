@extends('layouts.frontend')

@section('title', $meta['title'] . ' — MotoSpace')

@section('content')
    <section class="ms-section ms-section-muted">
        <div class="ms-container">
            <div class="ms-page-placeholder">
                <span class="ms-preview-pill">{{ $meta['badge'] }}</span>
                <span class="ms-section-kicker">{{ $meta['eyebrow'] }}</span>
                <h1 class="ms-section-title">{{ $meta['title'] }}</h1>
                <p class="ms-placeholder-desc">{{ $meta['description'] }}</p>

                <div class="ms-placeholder-actions">
                    <a href="{{ route('home') }}" class="ms-btn ms-btn-primary">Return to Homepage</a>
                    <a href="{{ route('vehicles.index') }}" class="ms-btn ms-btn-outline">Browse Vehicles</a>
                </div>
            </div>
        </div>
    </section>
@endsection
