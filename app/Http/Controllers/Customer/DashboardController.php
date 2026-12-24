<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\CommercialEngines\Models\BargainOffer;
use App\Modules\CommercialEngines\Services\BargainPricingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(public BargainPricingService $pricing) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        $transactions = $user->walletTransactions()
            ->latest()
            ->take(10)
            ->get();

        $humanityImpacts = $user->humanityImpacts()
            ->latest()
            ->get();

        $designs = $user->communityDesigns()
            ->with('baseProduct:id,name,sku,tier')
            ->latest()
            ->get();

        $orders = $user->orders()
            ->latest()
            ->take(10)
            ->get();

        $bargainOffers = BargainOffer::with('product:id,sku,name,base_price,min_bargain_price,tier')
            ->where('user_id', $user->id)
            ->latest()
            ->take(15)
            ->get()
            ->map(fn (BargainOffer $offer): array => [
                'id' => $offer->id,
                'product_id' => $offer->product_id,
                'status' => $offer->status,
                'offered_price' => (float) $offer->offered_price,
                'counter_price' => $offer->counter_price !== null ? (float) $offer->counter_price : null,
                'effective_price' => $offer->effectivePrice(),
                'attempts' => $offer->attempts,
                'rejection_reason' => $offer->rejection_reason,
                'redeemed_at' => $offer->redeemed_at?->toIso8601String(),
                'is_redeemable' => $offer->isRedeemable(),
                'floor_price' => $offer->product ? $this->pricing->maxDiscountFloor($offer->product) : null,
                'product' => $offer->product,
            ]);

        return Inertia::render('Dashboard', [
            'transactions' => $transactions,
            'humanityImpacts' => $humanityImpacts,
            'designs' => $designs,
            'orders' => $orders,
            'bargainOffers' => $bargainOffers,
        ]);
    }
}
