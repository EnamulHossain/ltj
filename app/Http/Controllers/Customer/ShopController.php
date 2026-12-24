<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Product;
use App\Modules\CommercialEngines\Models\BargainOffer;
use App\Modules\CommercialEngines\Services\BargainPricingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    public function __construct(public BargainPricingService $pricing) {}

    public function index(Request $request): Response
    {
        $tier = $request->query('tier');

        $products = Product::with('collection')
            ->where('status', 'active')
            ->when(in_array($tier, ['fast', 'prestige'], true), function ($query) use ($tier): void {
                $query->where('tier', $tier);
            })
            ->orderByDesc('tier')
            ->orderBy('name')
            ->get()
            ->map(function (Product $product): array {
                return [
                    ...$product->toArray(),
                    'bargain_floor_price' => $product->min_bargain_price ? $this->pricing->maxDiscountFloor($product) : null,
                ];
            });

        $userBargains = [];
        if ($request->user()) {
            $userBargains = BargainOffer::where('user_id', $request->user()->id)
                ->whereNull('redeemed_at')
                ->where('status', '!=', 'expired')
                ->where(function ($query): void {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->latest()
                ->get()
                ->unique('product_id')
                ->keyBy('product_id')
                ->map(fn (BargainOffer $offer): array => [
                    'id' => $offer->id,
                    'status' => $offer->status,
                    'offered_price' => (float) $offer->offered_price,
                    'counter_price' => $offer->counter_price !== null ? (float) $offer->counter_price : null,
                    'effective_price' => $offer->effectivePrice(),
                    'attempts' => $offer->attempts,
                    'rejection_reason' => $offer->rejection_reason,
                    'is_redeemable' => $offer->isRedeemable(),
                ])
                ->all();
        }

        return Inertia::render('Shop', [
            'products' => $products,
            'collections' => Collection::where('status', 'active')->get(['id', 'name', 'slug', 'type']),
            'activeTier' => $tier ?: 'all',
            'userBargains' => $userBargains,
        ]);
    }
}
