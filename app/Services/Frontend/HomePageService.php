<?php

namespace App\Services\Frontend;

use Illuminate\Support\Facades\Schema;
use Throwable;

class HomePageService
{
    /**
     * Get the complete list of categories for the advanced search filter.
     *
     * @return array<int, array{slug: string, name: string}>
     */
    public function searchCategories(): array
    {
        return [
            ['slug' => 'cars', 'name' => 'Cars'],
            ['slug' => 'suvs', 'name' => 'SUVs'],
            ['slug' => 'vans', 'name' => 'Vans'],
            ['slug' => 'motorcycles', 'name' => 'Motorcycles'],
            ['slug' => 'trucks', 'name' => 'Trucks'],
            ['slug' => 'buses', 'name' => 'Buses'],
            ['slug' => 'other-vehicles', 'name' => 'Other Vehicles'],
        ];
    }

    /**
     * Get the six primary categories displayed in the Browse by Category grid.
     *
     * @return array<int, array{slug: string, name: string, subtitle: string, icon: string}>
     */
    public function browseCategories(): array
    {
        return [
            [
                'slug' => 'cars',
                'name' => 'Cars',
                'subtitle' => 'Sedans, hatchbacks & coupes',
                'icon' => 'car',
            ],
            [
                'slug' => 'suvs',
                'name' => 'SUVs',
                'subtitle' => 'Crossovers & 4x4 utility',
                'icon' => 'suv',
            ],
            [
                'slug' => 'vans',
                'name' => 'Vans',
                'subtitle' => 'MPVs, minivans & cargo',
                'icon' => 'van',
            ],
            [
                'slug' => 'motorcycles',
                'name' => 'Motorcycles',
                'subtitle' => 'Sport, touring & commuter',
                'icon' => 'motorcycle',
            ],
            [
                'slug' => 'trucks',
                'name' => 'Trucks',
                'subtitle' => 'Pickups & commercial rigs',
                'icon' => 'truck',
            ],
            [
                'slug' => 'buses',
                'name' => 'Buses',
                'subtitle' => 'Coaches & passenger shuttles',
                'icon' => 'bus',
            ],
        ];
    }

    /**
     * Get popular vehicle brands from database when available, or temporary presentation data.
     *
     * @return array{brands: array<int, array{slug: string, name: string, origin: string, code: string}>, isSample: bool}
     */
    public function popularBrands(): array
    {
        $brandModel = 'App\\Models\\Brand';

        if (class_exists($brandModel)) {
            try {
                if (Schema::hasTable('brands')) {
                    $records = $brandModel::query()
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->limit(8)
                        ->get(['slug', 'name'])
                        ->map(static fn ($brand): array => [
                            'slug' => (string) $brand->slug,
                            'name' => (string) $brand->name,
                            'origin' => 'Verified Brand',
                            'code' => strtoupper(substr((string) $brand->name, 0, 2)),
                        ])
                        ->all();

                    return [
                        'brands' => $records,
                        'isSample' => false,
                    ];
                }
            } catch (Throwable) {
                // Fall back to presentation brands if schema is not ready.
            }
        }

        return [
            'brands' => [
                ['slug' => 'toyota', 'name' => 'Toyota', 'origin' => 'Japan', 'code' => 'TY'],
                ['slug' => 'honda', 'name' => 'Honda', 'origin' => 'Japan', 'code' => 'HD'],
                ['slug' => 'nissan', 'name' => 'Nissan', 'origin' => 'Japan', 'code' => 'NS'],
                ['slug' => 'suzuki', 'name' => 'Suzuki', 'origin' => 'Japan', 'code' => 'SZ'],
                ['slug' => 'mitsubishi', 'name' => 'Mitsubishi', 'origin' => 'Japan', 'code' => 'MT'],
                ['slug' => 'bmw', 'name' => 'BMW', 'origin' => 'Germany', 'code' => 'BM'],
                ['slug' => 'mercedes-benz', 'name' => 'Mercedes-Benz', 'origin' => 'Germany', 'code' => 'MB'],
                ['slug' => 'audi', 'name' => 'Audi', 'origin' => 'Germany', 'code' => 'AU'],
            ],
            'isSample' => true,
        ];
    }

    /**
     * Retrieve approved and active featured vehicles from DB if implemented, or sample preview data.
     * Never mixes sample data with real production listings.
     *
     * @return array{vehicles: array<int, array<string, mixed>>, isSample: bool}
     */
    public function featuredVehicles(int $limit = 6): array
    {
        $vehicleModel = 'App\\Models\\Vehicle';

        if (class_exists($vehicleModel)) {
            try {
                if (Schema::hasTable('vehicles')) {
                    $records = $vehicleModel::query()
                        ->where('status', 'approved')
                        ->where('is_active', true)
                        ->where('is_featured', true)
                        ->latest('published_at')
                        ->limit($limit)
                        ->get()
                        ->map(fn ($vehicle): array => $this->mapDatabaseVehicle($vehicle))
                        ->all();

                    return [
                        'vehicles' => $records,
                        'isSample' => false,
                    ];
                }
            } catch (Throwable) {
                // Database schema for vehicles is not yet initialized.
            }
        }

        $featured = array_values(array_filter(
            $this->sampleVehicles(),
            static fn (array $vehicle): bool => $vehicle['is_featured'] === true
        ));

        return [
            'vehicles' => array_slice($featured, 0, $limit),
            'isSample' => true,
        ];
    }

    /**
     * Retrieve latest approved and active vehicles sorted by published date, or sample preview data.
     * Never mixes sample data with real production listings.
     *
     * @return array{vehicles: array<int, array<string, mixed>>, isSample: bool}
     */
    public function latestVehicles(int $limit = 6): array
    {
        $vehicleModel = 'App\\Models\\Vehicle';

        if (class_exists($vehicleModel)) {
            try {
                if (Schema::hasTable('vehicles')) {
                    $records = $vehicleModel::query()
                        ->where('status', 'approved')
                        ->where('is_active', true)
                        ->latest('published_at')
                        ->limit($limit)
                        ->get()
                        ->map(fn ($vehicle): array => $this->mapDatabaseVehicle($vehicle))
                        ->all();

                    return [
                        'vehicles' => $records,
                        'isSample' => false,
                    ];
                }
            } catch (Throwable) {
                // Database schema for vehicles is not yet initialized.
            }
        }

        $sorted = $this->sampleVehicles();
        usort(
            $sorted,
            static fn (array $a, array $b): int => strcmp($b['published_at'], $a['published_at'])
        );

        return [
            'vehicles' => array_slice($sorted, 0, $limit),
            'isSample' => true,
        ];
    }

    /**
     * Filter development preview vehicles for the browse placeholder integration point.
     *
     * @param  array<string, mixed>  $filters
     * @return array{vehicles: array<int, array<string, mixed>>, isSample: bool}
     */
    public function browseVehicles(array $filters): array
    {
        $vehicleModel = 'App\\Models\\Vehicle';

        if (class_exists($vehicleModel)) {
            try {
                if (Schema::hasTable('vehicles')) {
                    $query = $vehicleModel::query()
                        ->where('status', 'approved')
                        ->where('is_active', true)
                        ->latest('published_at');

                    if (! empty($filters['category'])) {
                        $query->where('category_slug', $filters['category']);
                    }
                    if (! empty($filters['brand'])) {
                        $query->where('brand_slug', $filters['brand']);
                    }
                    if (! empty($filters['model'])) {
                        $query->where('model', 'like', '%'.$filters['model'].'%');
                    }
                    if (isset($filters['min_price'])) {
                        $query->where('price', '>=', (int) $filters['min_price']);
                    }
                    if (isset($filters['max_price'])) {
                        $query->where('price', '<=', (int) $filters['max_price']);
                    }
                    if (! empty($filters['location'])) {
                        $query->where('location', 'like', '%'.$filters['location'].'%');
                    }

                    return [
                        'vehicles' => $query->limit(24)->get()->map(fn ($v): array => $this->mapDatabaseVehicle($v))->all(),
                        'isSample' => false,
                    ];
                }
            } catch (Throwable) {
                // Fall back to sample preview filter.
            }
        }

        $filtered = array_values(array_filter(
            $this->sampleVehicles(),
            static function (array $vehicle) use ($filters): bool {
                if (! empty($filters['category']) && $vehicle['category_slug'] !== $filters['category']) {
                    return false;
                }

                if (! empty($filters['brand']) && strtolower($vehicle['brand_slug']) !== strtolower((string) $filters['brand'])) {
                    return false;
                }

                if (! empty($filters['model']) && stripos($vehicle['model'].' '.$vehicle['brand'], (string) $filters['model']) === false) {
                    return false;
                }

                if (isset($filters['min_price']) && $vehicle['price'] < (int) $filters['min_price']) {
                    return false;
                }

                if (isset($filters['max_price']) && $vehicle['price'] > (int) $filters['max_price']) {
                    return false;
                }

                if (! empty($filters['location']) && stripos($vehicle['location'], (string) $filters['location']) === false) {
                    return false;
                }

                return true;
            }
        ));

        return [
            'vehicles' => $filtered,
            'isSample' => true,
        ];
    }

    /**
     * Find a single preview vehicle by slug or ID for placeholder detail/compare views.
     *
     * @return array<string, mixed>|null
     */
    public function findVehicleBySlugOrId(string $identifier): ?array
    {
        foreach ($this->sampleVehicles() as $vehicle) {
            if ($vehicle['slug'] === $identifier || $vehicle['id'] === $identifier) {
                return $vehicle;
            }
        }

        return null;
    }

    /**
     * Resolve selected vehicles stored in the session comparison list.
     *
     * @param  array<int, string>  $ids
     * @return array<int, array<string, mixed>>
     */
    public function getComparisonVehicles(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $indexed = [];
        foreach ($this->sampleVehicles() as $vehicle) {
            $indexed[$vehicle['id']] = $vehicle;
        }

        $selected = [];
        foreach ($ids as $id) {
            if (isset($indexed[$id])) {
                $selected[] = $indexed[$id];
            }
        }

        return $selected;
    }

    /**
     * Clearly identified sample vehicles for Step 01 development preview.
     *
     * @return array<int, array<string, mixed>>
     */
    private function sampleVehicles(): array
    {
        return [
            [
                'id' => 'sample-1',
                'slug' => '2025-toyota-camry-xse-hybrid',
                'brand' => 'Toyota',
                'brand_slug' => 'toyota',
                'model' => 'Camry XSE Hybrid',
                'category_slug' => 'cars',
                'category_name' => 'Cars',
                'year' => 2025,
                'price' => 34900,
                'mileage' => 11400,
                'fuel_type' => 'Hybrid',
                'transmission' => 'e-CVT',
                'location' => 'Colombo',
                'image' => 'images/vehicle-sedan.svg',
                'is_featured' => true,
                'published_at' => '2026-12-10',
                'source_label' => 'Sample Preview Listing',
                'is_sample' => true,
            ],
            [
                'id' => 'sample-2',
                'slug' => '2024-bmw-x5-xdrive40i',
                'brand' => 'BMW',
                'brand_slug' => 'bmw',
                'model' => 'X5 xDrive40i',
                'category_slug' => 'suvs',
                'category_name' => 'SUVs',
                'year' => 2024,
                'price' => 68500,
                'mileage' => 18200,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'location' => 'Kandy',
                'image' => 'images/vehicle-suv.svg',
                'is_featured' => true,
                'published_at' => '2026-12-09',
                'source_label' => 'Sample Preview Listing',
                'is_sample' => true,
            ],
            [
                'id' => 'sample-3',
                'slug' => '2025-audi-rs5-sportback',
                'brand' => 'Audi',
                'brand_slug' => 'audi',
                'model' => 'RS5 Sportback',
                'category_slug' => 'cars',
                'category_name' => 'Cars',
                'year' => 2025,
                'price' => 79200,
                'mileage' => 6800,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'location' => 'Colombo',
                'image' => 'images/vehicle-sports.svg',
                'is_featured' => true,
                'published_at' => '2026-12-08',
                'source_label' => 'Sample Preview Listing',
                'is_sample' => true,
            ],
            [
                'id' => 'sample-4',
                'slug' => '2024-mitsubishi-l200-triton-4x4',
                'brand' => 'Mitsubishi',
                'brand_slug' => 'mitsubishi',
                'model' => 'Triton Athlete 4x4',
                'category_slug' => 'trucks',
                'category_name' => 'Trucks',
                'year' => 2024,
                'price' => 42400,
                'mileage' => 24500,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'location' => 'Galle',
                'image' => 'images/vehicle-truck.svg',
                'is_featured' => true,
                'published_at' => '2026-12-11',
                'source_label' => 'Sample Preview Listing',
                'is_sample' => true,
            ],
            [
                'id' => 'sample-5',
                'slug' => '2025-honda-nt1100-tourer',
                'brand' => 'Honda',
                'brand_slug' => 'honda',
                'model' => 'NT1100 Sport Tourer',
                'category_slug' => 'motorcycles',
                'category_name' => 'Motorcycles',
                'year' => 2025,
                'price' => 15800,
                'mileage' => 3200,
                'fuel_type' => 'Petrol',
                'transmission' => '6-Speed Manual',
                'location' => 'Negombo',
                'image' => 'images/vehicle-motorcycle.svg',
                'is_featured' => true,
                'published_at' => '2026-12-12',
                'source_label' => 'Sample Preview Listing',
                'is_sample' => true,
            ],
            [
                'id' => 'sample-6',
                'slug' => '2024-mercedes-benz-v-class-avantgarde',
                'brand' => 'Mercedes-Benz',
                'brand_slug' => 'mercedes-benz',
                'model' => 'V-Class Avantgarde',
                'category_slug' => 'vans',
                'category_name' => 'Vans',
                'year' => 2024,
                'price' => 74000,
                'mileage' => 15900,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'location' => 'Colombo',
                'image' => 'images/vehicle-van.svg',
                'is_featured' => true,
                'published_at' => '2026-12-07',
                'source_label' => 'Sample Preview Listing',
                'is_sample' => true,
            ],
            [
                'id' => 'sample-7',
                'slug' => '2025-nissan-x-trail-e-power',
                'brand' => 'Nissan',
                'brand_slug' => 'nissan',
                'model' => 'X-Trail e-POWER',
                'category_slug' => 'suvs',
                'category_name' => 'SUVs',
                'year' => 2025,
                'price' => 45600,
                'mileage' => 5400,
                'fuel_type' => 'Hybrid',
                'transmission' => 'Automatic',
                'location' => 'Kurunegala',
                'image' => 'images/vehicle-suv.svg',
                'is_featured' => false,
                'published_at' => '2026-12-13',
                'source_label' => 'Sample Preview Listing',
                'is_sample' => true,
            ],
            [
                'id' => 'sample-8',
                'slug' => '2024-suzuki-swift-hybrid-rs',
                'brand' => 'Suzuki',
                'brand_slug' => 'suzuki',
                'model' => 'Swift Hybrid RS',
                'category_slug' => 'cars',
                'category_name' => 'Cars',
                'year' => 2024,
                'price' => 23500,
                'mileage' => 9800,
                'fuel_type' => 'Hybrid',
                'transmission' => 'CVT',
                'location' => 'Matara',
                'image' => 'images/vehicle-sedan.svg',
                'is_featured' => false,
                'published_at' => '2026-12-12',
                'source_label' => 'Sample Preview Listing',
                'is_sample' => true,
            ],
        ];
    }

    /**
     * Map an Eloquent Vehicle model into the view array contract.
     *
     * @return array<string, mixed>
     */
    private function mapDatabaseVehicle(mixed $vehicle): array
    {
        return [
            'id' => (string) $vehicle->id,
            'slug' => (string) ($vehicle->slug ?? $vehicle->id),
            'brand' => (string) ($vehicle->brand_name ?? $vehicle->brand ?? 'Vehicle'),
            'brand_slug' => (string) ($vehicle->brand_slug ?? ''),
            'model' => (string) ($vehicle->model ?? ''),
            'category_slug' => (string) ($vehicle->category_slug ?? 'cars'),
            'category_name' => (string) ($vehicle->category_name ?? 'Vehicle'),
            'year' => (int) ($vehicle->year ?? date('Y')),
            'price' => (int) ($vehicle->price ?? 0),
            'mileage' => (int) ($vehicle->mileage ?? 0),
            'fuel_type' => (string) ($vehicle->fuel_type ?? 'Petrol'),
            'transmission' => (string) ($vehicle->transmission ?? 'Automatic'),
            'location' => (string) ($vehicle->location ?? 'Available'),
            'image' => (string) ($vehicle->primary_image ?? 'images/vehicle-sedan.svg'),
            'is_featured' => (bool) ($vehicle->is_featured ?? false),
            'published_at' => (string) ($vehicle->published_at ?? now()->toDateString()),
            'source_label' => 'Verified Listing',
            'is_sample' => false,
        ];
    }
}
