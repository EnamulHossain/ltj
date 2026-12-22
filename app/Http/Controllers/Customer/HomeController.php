<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Product;
use App\Modules\CommercialEngines\Models\Auction;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Humanity\Models\HumanityImpact;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $every45Drop = Collection::where('type', 'every_45')
            ->where('status', 'active')
            ->orderBy('launch_date')
            ->first();

        $featuredFast = Product::with('collection')
            ->where('tier', 'fast')
            ->where('status', 'active')
            ->take(4)
            ->get();

        $featuredPrestige = Product::with('collection')
            ->where('tier', 'prestige')
            ->where('status', 'active')
            ->take(2)
            ->get();

        return Inertia::render('Home', [
            'every45Drop' => $every45Drop,
            'featuredFast' => $featuredFast,
            'featuredPrestige' => $featuredPrestige,
            'metrics' => [
                'humanityImpacts' => HumanityImpact::count(),
                'communityDesigns' => CommunityDesign::count(),
                'activeAuctions' => Auction::where('status', 'active')->count(),
            ],
        ]);
    }
}
