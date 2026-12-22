<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Humanity\Models\HumanityDonationRule;
use App\Modules\Humanity\Models\HumanityImpact;
use App\Modules\Humanity\Models\HumanityTerritory;
use Inertia\Inertia;
use Inertia\Response;

class HumanityWallController extends Controller
{
    public function index(): Response
    {
        $territories = HumanityTerritory::with('partners')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (HumanityTerritory $territory) {
                $count = HumanityImpact::where('territory', $territory->name)->count();

                return [
                    'id' => $territory->id,
                    'name' => $territory->name,
                    'region' => $territory->region,
                    'impact_count' => $count,
                    'verified_count' => HumanityImpact::where('territory', $territory->name)->where('status', 'verified')->count(),
                    'partner_count' => $territory->partners->where('is_verified', true)->count(),
                ];
            });

        $rules = HumanityDonationRule::where('is_active', true)->orderBy('id')->get();

        return Inertia::render('HumanityWall', [
            'totals' => [
                'all' => HumanityImpact::count(),
                'verified' => HumanityImpact::where('status', 'verified')->count(),
                'distributed' => HumanityImpact::where('status', 'distributed')->count(),
                'territories' => $territories->count(),
            ],
            'territories' => $territories,
            'rules' => $rules,
        ]);
    }
}
