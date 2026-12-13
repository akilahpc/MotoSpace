@extends('layouts.frontend')

@section('title', 'Compare Vehicles — MotoSpace')

@section('content')
    <section class="ms-section ms-section-muted">
        <div class="ms-container">
            <div class="ms-section-head">
                <div>
                    <span class="ms-section-kicker">Session Comparison Preview</span>
                    <h1 class="ms-section-title">Compare Vehicles</h1>
                    <p class="ms-section-subtitle">
                        Your selected vehicles are persisted in your Laravel session. Full specification matrix &amp; AI comparison insights will be completed in the Comparison phase.
                    </p>
                </div>
                <a href="{{ route('vehicles.index') }}" class="ms-btn ms-btn-outline ms-btn-sm">Browse Vehicles</a>
            </div>

            @if (count($selectedVehicles) > 0)
                <div class="ms-compare-table-wrap">
                    <table class="ms-compare-table">
                        <thead>
                            <tr>
                                <th>Specification</th>
                                @foreach ($selectedVehicles as $vehicle)
                                    <th>
                                        <div class="ms-compare-head-cell">
                                            <img src="{{ asset($vehicle['image']) }}" alt="{{ $vehicle['brand'] }} {{ $vehicle['model'] }}" class="ms-compare-thumb">
                                            <span class="ms-compare-name">{{ $vehicle['year'] }} {{ $vehicle['brand'] }} {{ $vehicle['model'] }}</span>
                                            <form action="{{ route('compare.toggle') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="vehicle_id" value="{{ $vehicle['id'] }}">
                                                <button type="submit" class="ms-compare-remove">Remove</button>
                                            </form>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>Price</th>
                                @foreach ($selectedVehicles as $vehicle)
                                    <td><strong>${{ number_format((int) $vehicle['price']) }}</strong></td>
                                @endforeach
                            </tr>
                            <tr>
                                <th>Category</th>
                                @foreach ($selectedVehicles as $vehicle)
                                    <td>{{ $vehicle['category_name'] }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th>Mileage</th>
                                @foreach ($selectedVehicles as $vehicle)
                                    <td>{{ number_format((int) $vehicle['mileage']) }} km</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th>Fuel Type</th>
                                @foreach ($selectedVehicles as $vehicle)
                                    <td>{{ $vehicle['fuel_type'] }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th>Transmission</th>
                                @foreach ($selectedVehicles as $vehicle)
                                    <td>{{ $vehicle['transmission'] }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th>Location</th>
                                @foreach ($selectedVehicles as $vehicle)
                                    <td>{{ $vehicle['location'] }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="ms-empty-state">
                    <h3>No vehicles selected for comparison</h3>
                    <p>Click the "Compare" button on any vehicle card on the homepage to build a side-by-side comparison shortlist.</p>
                    <a href="{{ route('home') }}" class="ms-btn ms-btn-primary ms-btn-sm">Explore Vehicles on Home</a>
                </div>
            @endif
        </div>
    </section>
@endsection
