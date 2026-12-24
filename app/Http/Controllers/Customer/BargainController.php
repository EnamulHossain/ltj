<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\CartItem;
use App\Modules\Commerce\Models\Product;
use App\Modules\CommercialEngines\Models\BargainOffer;
use App\Modules\CommercialEngines\Services\BargainPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BargainController extends Controller
{
    public function __construct(public BargainPricingService $pricing) {}

    public function options(Request $request, Product $product): JsonResponse
    {
        abort_if(! $product->min_bargain_price || $product->status !== 'active', 422, 'Bargain engine is not enabled for this product.');

        $activeOffer = $this->findActiveOffer($request->user()->id, $product->id);

        $sessionKey = "bargain_options.{$product->id}";
        $rawPrices = $request->session()->get($sessionKey);

        if (! is_array($rawPrices) || count($rawPrices) !== 3 || ! $this->allPricesValid($product, $rawPrices)) {
            $rawPrices = $this->pricing->generateThreeRandomPrices($product);
            $request->session()->put($sessionKey, $rawPrices);
        }

        $options = array_map(fn (float $price): array => [
            'price' => $price,
            'discount_pct' => $this->pricing->discountPercent($product, $price),
        ], $rawPrices);

        return response()->json([
            'product_id' => $product->id,
            'base_price' => (float) $product->base_price,
            'floor_price' => $this->pricing->maxDiscountFloor($product),
            'max_discount_pct' => BargainPricingService::MAX_DISCOUNT_PERCENT,
            'options' => $options,
            'active_offer' => $activeOffer ? $this->serializeOffer($activeOffer, $product) : null,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_if(! $product->min_bargain_price || $product->status !== 'active', 422, 'Bargain engine is not enabled for this product.');

        $existing = $this->findActiveOffer($request->user()->id, $product->id);
        if ($existing) {
            return back()->with('error', 'You already have an active bargain offer on this product.');
        }

        $data = $request->validate([
            'offered_price' => ['required', 'numeric', 'min:0.01'],
        ]);

        $offered = round((float) $data['offered_price'], 2);

        if (! $this->pricing->isPriceAllowed($product, $offered)) {
            $floor = number_format($this->pricing->maxDiscountFloor($product), 2);
            throw ValidationException::withMessages([
                'offered_price' => "Offer cannot exceed a 10% discount. Minimum allowed price is \${$floor}.",
            ]);
        }

        $sessionKey = "bargain_options.{$product->id}";
        $sessionPrices = $request->session()->get($sessionKey);

        if (is_array($sessionPrices) && count($sessionPrices) === 3) {
            $matchesOption = collect($sessionPrices)->contains(fn (mixed $opt): bool => abs((float) $opt - $offered) < 0.01);
            if (! $matchesOption) {
                throw ValidationException::withMessages([
                    'offered_price' => 'Please select one of the 3 generated bargain prices.',
                ]);
            }
        } else {
            $sessionPrices = $this->pricing->generateThreeRandomPrices($product);
        }

        BargainOffer::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'offered_price' => $offered,
            'suggested_prices' => $sessionPrices,
            'status' => 'pending',
            'attempts' => 1,
            'expires_at' => now()->addHours(48),
        ]);

        $request->session()->forget($sessionKey);

        return back()->with('success', 'Your offer of $'.number_format($offered, 2)." on {$product->name} has been sent to the seller.");
    }

    public function reoffer(Request $request, BargainOffer $offer): RedirectResponse
    {
        abort_unless($offer->user_id === $request->user()->id, 403);
        abort_if($offer->redeemed_at !== null, 422, 'This bargain offer has already been redeemed.');
        abort_if(! in_array($offer->status, ['rejected', 'countered'], true), 422, 'You can only set a new price after a rejection or counter-offer.');

        $product = $offer->product()->where('status', 'active')->firstOrFail();

        $data = $request->validate([
            'offered_price' => ['required', 'numeric', 'min:0.01'],
        ]);

        $offered = round((float) $data['offered_price'], 2);

        if (! $this->pricing->isPriceAllowed($product, $offered)) {
            $floor = number_format($this->pricing->maxDiscountFloor($product), 2);
            throw ValidationException::withMessages([
                'offered_price' => "Offer cannot exceed a 10% discount. Minimum allowed price is \${$floor}.",
            ]);
        }

        $offer->update([
            'offered_price' => $offered,
            'counter_price' => null,
            'rejection_reason' => null,
            'status' => 'pending',
            'attempts' => $offer->attempts + 1,
            'expires_at' => now()->addHours(48),
        ]);

        return back()->with('success', 'New price of $'.number_format($offered, 2)." submitted to the seller (Attempt #{$offer->attempts}).");
    }

    public function acceptCounter(Request $request, BargainOffer $offer): RedirectResponse
    {
        abort_unless($offer->user_id === $request->user()->id, 403);
        abort_if($offer->status !== 'countered' || ! $offer->counter_price || $offer->isExpired(), 422, 'No active counter-offer is available.');

        $offer->update(['status' => 'accepted']);

        return back()->with('success', 'Counter-offer of $'.number_format((float) $offer->counter_price, 2).' accepted! Add it to your bag to checkout.');
    }

    public function addToCart(Request $request, BargainOffer $offer): RedirectResponse
    {
        abort_unless($offer->user_id === $request->user()->id, 403);
        abort_if(! $offer->isRedeemable(), 422, 'This bargain offer is not eligible for purchase or has expired.');

        $product = $offer->product()->where('status', 'active')->firstOrFail();
        abort_if($product->stock_qty < 1, 422, 'This product is currently out of stock.');

        $agreedPrice = $offer->effectivePrice();

        $item = CartItem::firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'bargain_offer_id' => $offer->id,
            ],
            [
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => $agreedPrice,
            ],
        );

        if (! $item->wasRecentlyCreated) {
            $item->update([
                'quantity' => 1,
                'unit_price' => $agreedPrice,
            ]);
        }

        return redirect()->route('cart.index')->with('success', "{$product->name} added to your bag at \$".number_format($agreedPrice, 2).'.');
    }

    private function findActiveOffer(int $userId, int $productId): ?BargainOffer
    {
        return BargainOffer::where('user_id', $userId)
            ->where('product_id', $productId)
            ->whereNull('redeemed_at')
            ->where('status', '!=', 'expired')
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->first();
    }

    /**
     * @param  array<int, mixed>  $prices
     */
    private function allPricesValid(Product $product, array $prices): bool
    {
        foreach ($prices as $price) {
            if (! $this->pricing->isPriceAllowed($product, (float) $price)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeOffer(BargainOffer $offer, Product $product): array
    {
        return [
            'id' => $offer->id,
            'status' => $offer->status,
            'offered_price' => (float) $offer->offered_price,
            'counter_price' => $offer->counter_price !== null ? (float) $offer->counter_price : null,
            'effective_price' => $offer->effectivePrice(),
            'attempts' => $offer->attempts,
            'rejection_reason' => $offer->rejection_reason,
            'is_redeemable' => $offer->isRedeemable(),
            'floor_price' => $this->pricing->maxDiscountFloor($product),
        ];
    }
}
