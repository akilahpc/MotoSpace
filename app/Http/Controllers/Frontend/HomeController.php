<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\VehicleSearchRequest;
use App\Services\Frontend\HomePageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly HomePageService $homePageService,
    ) {
    }

    /**
     * Display the MotoSpace homepage with all 12 curated marketplace sections.
     */
    public function index(Request $request): View
    {
        $brandData = $this->homePageService->popularBrands();
        $featuredData = $this->homePageService->featuredVehicles(6);
        $latestData = $this->homePageService->latestVehicles(6);

        return view('frontend.home', [
            'searchCategories' => $this->homePageService->searchCategories(),
            'browseCategories' => $this->homePageService->browseCategories(),
            'popularBrands' => $brandData['brands'],
            'brandsAreSample' => $brandData['isSample'],
            'featuredVehicles' => $featuredData['vehicles'],
            'featuredAreSample' => $featuredData['isSample'],
            'latestVehicles' => $latestData['vehicles'],
            'latestAreSample' => $latestData['isSample'],
            'compareIds' => $this->getSessionCompareIds($request),
            'activeFilters' => [],
        ]);
    }

    /**
     * Validate GET vehicle search parameters and redirect to the vehicle browsing page.
     */
    public function search(VehicleSearchRequest $request): RedirectResponse
    {
        return redirect()->route('vehicles.index', $request->sanitizedFilters());
    }

    /**
     * Vehicle browsing placeholder integration point preserving validated filter parameters.
     */
    public function browsePlaceholder(VehicleSearchRequest $request): View
    {
        $filters = $request->sanitizedFilters();
        $results = $this->homePageService->browseVehicles($filters);
        $brandData = $this->homePageService->popularBrands();

        return view('frontend.placeholders.vehicles-index', [
            'searchCategories' => $this->homePageService->searchCategories(),
            'popularBrands' => $brandData['brands'],
            'activeFilters' => $filters,
            'vehicles' => $results['vehicles'],
            'vehiclesAreSample' => $results['isSample'],
            'compareIds' => $this->getSessionCompareIds($request),
        ]);
    }

    /**
     * Vehicle detail placeholder integration point.
     */
    public function vehiclePlaceholder(Request $request, string $slug): View
    {
        $vehicle = $this->homePageService->findVehicleBySlugOrId($slug);

        return view('frontend.placeholders.vehicle-detail', [
            'vehicle' => $vehicle,
            'slug' => $slug,
            'compareIds' => $this->getSessionCompareIds($request),
        ]);
    }

    /**
     * Vehicle comparison placeholder page showing session-selected vehicles.
     */
    public function comparePlaceholder(Request $request): View
    {
        $compareIds = $this->getSessionCompareIds($request);
        $selectedVehicles = $this->homePageService->getComparisonVehicles($compareIds);

        return view('frontend.placeholders.compare', [
            'compareIds' => $compareIds,
            'selectedVehicles' => $selectedVehicles,
        ]);
    }

    /**
     * Toggle a vehicle inside the session-based comparison tray (up to 4 vehicles).
     */
    public function toggleCompare(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => ['required', 'string', 'max:64'],
        ]);

        $vehicleId = $validated['vehicle_id'];
        $compareIds = $this->getSessionCompareIds($request);
        $added = false;
        $limitReached = false;

        if (in_array($vehicleId, $compareIds, true)) {
            $compareIds = array_values(array_diff($compareIds, [$vehicleId]));
        } elseif (count($compareIds) >= 4) {
            $limitReached = true;
        } else {
            $compareIds[] = $vehicleId;
            $added = true;
        }

        $request->session()->put('compare_vehicles', $compareIds);

        $message = $limitReached
            ? 'You can compare up to 4 vehicles at a time.'
            : ($added ? 'Added to your comparison list.' : 'Removed from your comparison list.');

        if ($request->expectsJson()) {
            return response()->json([
                'added' => $added,
                'limit_reached' => $limitReached,
                'count' => count($compareIds),
                'compare_ids' => $compareIds,
                'message' => $message,
            ], $limitReached ? 422 : 200);
        }

        return back()->with('status', $message);
    }

    /**
     * Handle favorite toggle requests safely when auth/favorites module is not yet active.
     */
    public function toggleFavorite(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'vehicle_id' => ['required', 'string', 'max:64'],
        ]);

        if (! Auth::check()) {
            $message = 'Please sign in to save vehicles to your favorites. User accounts and favorites are coming in the next phase.';

            if ($request->expectsJson()) {
                return response()->json([
                    'requires_auth' => true,
                    'message' => $message,
                    'login_url' => route('auth.login'),
                ], 401);
            }

            return back()->with('status', $message);
        }

        $message = 'Favorites persistence will be activated once the vehicle database module is connected.';

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => false,
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }

    /**
     * Render clean, branded placeholder views for future MotoSpace modules and informational pages.
     */
    public function pagePlaceholder(string $page): View
    {
        $pages = [
            'ai-assistant' => [
                'eyebrow' => 'Future Module Preview',
                'title' => 'MotoSpace AI Vehicle Assistant',
                'description' => 'Our AI-powered discovery assistant will match your budget, driving habits, and preferences against verified listings across authorized sources. This interactive backend is scheduled for a future development phase.',
                'badge' => 'Coming Soon',
            ],
            'sell-vehicle' => [
                'eyebrow' => 'Seller Portal Preview',
                'title' => 'Sell Your Vehicle on MotoSpace',
                'description' => 'The vehicle advertisement submission and dealer onboarding workflow is planned for the upcoming Vehicle Management phase. Soon you will be able to publish rich listings directly to thousands of buyers.',
                'badge' => 'Upcoming Phase',
            ],
            'about' => [
                'eyebrow' => 'About MotoSpace',
                'title' => 'Your World of Vehicles.',
                'description' => 'MotoSpace brings vehicle advertisements from multiple authorized vehicle-selling sources into one unified, transparent discovery and comparison marketplace.',
                'badge' => 'Marketplace Overview',
            ],
            'contact' => [
                'eyebrow' => 'Contact MotoSpace',
                'title' => 'Get in Touch with Our Team',
                'description' => 'Dealer partnerships, authorized feed integrations, and buyer support channels will be published here as the platform launches.',
                'badge' => 'Support',
            ],
            'privacy-policy' => [
                'eyebrow' => 'Legal',
                'title' => 'Privacy Policy',
                'description' => 'MotoSpace is committed to protecting buyer and seller privacy across all vehicle searches, saved preferences, and dealer inquiries.',
                'badge' => 'Policy Placeholder',
            ],
            'terms' => [
                'eyebrow' => 'Legal',
                'title' => 'Terms & Conditions',
                'description' => 'Platform terms governing authorized vehicle listings, seller disclosures, and marketplace usage will be finalized prior to public launch.',
                'badge' => 'Terms Placeholder',
            ],
            'login' => [
                'eyebrow' => 'Account Access',
                'title' => 'Sign In to MotoSpace',
                'description' => 'User authentication, saved favorites, and personalized AI recommendations will be activated when the Authentication module is implemented.',
                'badge' => 'Auth Placeholder',
            ],
            'register' => [
                'eyebrow' => 'Create Account',
                'title' => 'Join MotoSpace',
                'description' => 'Register as a buyer or vehicle seller in the upcoming Authentication & Seller Onboarding phase.',
                'badge' => 'Auth Placeholder',
            ],
        ];

        $meta = $pages[$page] ?? $pages['about'];

        return view('frontend.placeholders.page', [
            'pageKey' => $page,
            'meta' => $meta,
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function getSessionCompareIds(Request $request): array
    {
        if (! $request->hasSession()) {
            return [];
        }

        $ids = $request->session()->get('compare_vehicles', []);

        return is_array($ids) ? array_values(array_map('strval', $ids)) : [];
    }
}
