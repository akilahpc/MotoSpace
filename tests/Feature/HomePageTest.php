<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_homepage_renders_all_required_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        // Brand & Hero
        $response->assertSee('MotoSpace');
        $response->assertSee('Your World of Vehicles');
        $response->assertSee('Discover. Compare. Buy. Sell.');
        $response->assertSee('Find Your Perfect Vehicle.');
        $response->assertSee('Explore thousands of vehicle listings, compare your options, and make smarter buying decisions with MotoSpace.');
        $response->assertSee('Explore Vehicles');
        $response->assertSee('Sell Your Vehicle');

        // Navigation & Search
        $response->assertSee('Browse Vehicles');
        $response->assertSee('Compare Vehicles');
        $response->assertSee('AI Assistant');
        $response->assertSee('Search Vehicles');
        $response->assertSee('Clear Filters');
        $response->assertSee('Other Vehicles');

        // Categories & Brands
        $response->assertSee('Browse by Vehicle Category');
        $response->assertSee('Motorcycles');
        $response->assertSee('Popular Vehicle Brands');
        $response->assertSee('Mercedes-Benz');
        $response->assertSee('Toyota');

        // Featured & Recently Added
        $response->assertSee('Featured Vehicles');
        $response->assertSee('Recently Added Vehicles');
        $response->assertSee('View All Vehicles');
        $response->assertSee('Development Preview Data');

        // Promotional Sections & Why Choose MotoSpace
        $response->assertSee('Compare Vehicles. Make Smarter Decisions.');
        $response->assertSee('Find Your Perfect Vehicle with AI.');
        $response->assertSee('Smart Vehicle Recommendations');
        $response->assertSee('Explore AI Assistant');
        $response->assertSee('Ready to Sell Your Vehicle?');
        $response->assertSee('Post Your Advertisement');
        $response->assertSee('Why Choose MotoSpace?');
        $response->assertSee('All Vehicles in One Place');
        $response->assertSee('Easy Seller Connections');

        // Footer
        $response->assertSee('© 2026 MotoSpace. All Rights Reserved.', false);
    }

    public function test_search_submits_get_parameters_and_redirects_to_browse_page(): void
    {
        $response = $this->get(route('vehicles.search', [
            'category' => 'cars',
            'brand' => 'toyota',
            'model' => 'Camry',
            'min_price' => '20000',
            'max_price' => '50000',
            'location' => 'Colombo',
        ]));

        $response->assertRedirect(route('vehicles.index', [
            'category' => 'cars',
            'brand' => 'toyota',
            'model' => 'Camry',
            'min_price' => 20000,
            'max_price' => 50000,
            'location' => 'Colombo',
        ]));
    }

    public function test_search_validation_rejects_invalid_category_and_price_range(): void
    {
        $response = $this->from(route('home'))->get(route('vehicles.search', [
            'category' => 'spaceships',
            'min_price' => '60000',
            'max_price' => '20000',
        ]));

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['category', 'max_price']);
    }

    public function test_browse_page_preserves_filter_values_and_escapes_xss(): void
    {
        $xssPayload = '<script>alert(1)</script>';

        $response = $this->get(route('vehicles.index', [
            'category' => 'cars',
            'brand' => 'toyota',
            'model' => $xssPayload,
            'min_price' => '10000',
            'max_price' => '90000',
            'location' => 'Colombo',
        ]));

        $response->assertOk();
        $response->assertSee('value="10000"', false);
        $response->assertSee('value="90000"', false);
        $response->assertSee('value="Colombo"', false);
        $response->assertDontSee($xssPayload, false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_combined_filters_return_matching_preview_vehicles_or_empty_state(): void
    {
        $matchResponse = $this->get(route('vehicles.index', [
            'category' => 'suvs',
            'brand' => 'bmw',
            'location' => 'Kandy',
        ]));

        $matchResponse->assertOk();
        $matchResponse->assertSee('1 Vehicle Matched');
        $matchResponse->assertSee('X5 xDrive40i');

        $emptyResponse = $this->get(route('vehicles.index', [
            'category' => 'buses',
            'location' => 'NonExistentCity',
        ]));

        $emptyResponse->assertOk();
        $emptyResponse->assertSee('No vehicles match your current filters');
    }

    public function test_navigation_and_placeholder_routes_return_success(): void
    {
        $routes = [
            route('vehicles.index'),
            route('vehicles.show', '2025-toyota-camry-xse-hybrid'),
            route('compare.index'),
            route('ai-assistant.index'),
            route('vehicles.create'),
            route('pages.about'),
            route('pages.contact'),
            route('pages.privacy'),
            route('pages.terms'),
            route('auth.login'),
            route('auth.register'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_session_based_compare_toggle_adds_removes_and_limits_at_four(): void
    {
        $this->postJson(route('compare.toggle'), ['vehicle_id' => 'sample-1'])
            ->assertOk()
            ->assertJson([
                'added' => true,
                'count' => 1,
                'compare_ids' => ['sample-1'],
            ]);

        $this->postJson(route('compare.toggle'), ['vehicle_id' => 'sample-2'])->assertOk();
        $this->postJson(route('compare.toggle'), ['vehicle_id' => 'sample-3'])->assertOk();
        $this->postJson(route('compare.toggle'), ['vehicle_id' => 'sample-4'])->assertOk();

        // Fifth item hits the 4-vehicle cap
        $this->postJson(route('compare.toggle'), ['vehicle_id' => 'sample-5'])
            ->assertStatus(422)
            ->assertJson([
                'limit_reached' => true,
                'count' => 4,
            ]);

        // Compare page renders the selected vehicles
        $this->get(route('compare.index'))
            ->assertOk()
            ->assertSee('Camry XSE Hybrid')
            ->assertSee('X5 xDrive40i');

        // Toggling an existing ID removes it
        $this->postJson(route('compare.toggle'), ['vehicle_id' => 'sample-1'])
            ->assertOk()
            ->assertJson([
                'added' => false,
                'count' => 3,
            ]);
    }

    public function test_favorite_toggle_requires_authentication_gracefully(): void
    {
        $this->postJson(route('favorites.toggle'), ['vehicle_id' => 'sample-1'])
            ->assertStatus(401)
            ->assertJson([
                'requires_auth' => true,
            ]);
    }
}
