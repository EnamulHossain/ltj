<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\CommercialEngines\Models\BargainOffer;
use App\Modules\CommercialEngines\Services\BargainPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BargainController extends Controller
{
    public function __construct(public BargainPricingService $pricing) {}

    public function index(): View
    {
        $offers = BargainOffer::with(['product:id,sku,name,base_price,min_bargain_price', 'user:id,name,email'])
            ->latest()
            ->get()
            ->each(function (BargainOffer $offer): void {
                if ($offer->product) {
                    $offer->setAttribute('floor_price', $this->pricing->maxDiscountFloor($offer->product));
                    $offer->setAttribute('discount_pct', $this->pricing->discountPercent($offer->product, (float) $offer->offered_price));
                }
            });

        return view('admin.bargains.index', compact('offers'));
    }

    public function update(Request $request, BargainOffer $offer): RedirectResponse
    {
        abort_if($offer->redeemed_at !== null, 422, 'Redeemed bargain offers can no longer be modified.');

        $data = $request->validate([
            'status' => ['required', 'in:pending,countered,accepted,rejected,expired'],
            'counter_price' => ['nullable', 'numeric', 'min:0.01', 'required_if:status,countered'],
            'rejection_reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($data['status'] === 'countered' && $offer->product) {
            $counter = round((float) $data['counter_price'], 2);
            if ($counter >= (float) $offer->product->base_price) {
                throw ValidationException::withMessages([
                    'counter_price' => 'Counter price must be below the product list price.',
                ]);
            }
        }

        $payload = [
            'status' => $data['status'],
            'counter_price' => $data['status'] === 'countered' ? round((float) $data['counter_price'], 2) : null,
            'rejection_reason' => $data['status'] === 'rejected' ? ($data['rejection_reason'] ?? null) : null,
        ];

        $offer->update($payload);

        return back()->with('success', "Offer #{$offer->id} updated to {$data['status']}.");
    }
}
