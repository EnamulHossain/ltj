<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\Product;
use App\Modules\Exchange\Models\ExchangeListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ExchangeController extends Controller
{
    public function index(): Response
    {
        $listings = ExchangeListing::with(['seller:id,name,membership_tier', 'product:id,sku,name,tier,base_price'])
            ->latest()
            ->get();

        $products = Product::where('status', 'active')->orderBy('name')->get(['id', 'sku', 'name', 'base_price']);

        return Inertia::render('Exchange', [
            'listings' => $listings,
            'products' => $products,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'listing_type' => ['required', 'in:resale,swap,trade_in,repair'],
            'asking_price' => ['nullable', 'numeric', 'min:0'],
            'condition_grade' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['seller_id'] = $request->user()->id;
        $data['status'] = 'active';

        ExchangeListing::create($data);

        return back()->with('success', 'Listing published to LTJ Exchange.');
    }

    public function purchase(Request $request, ExchangeListing $listing): RedirectResponse
    {
        abort_if($listing->status !== 'active', 422, 'This listing is no longer available.');
        abort_if($listing->seller_id === $request->user()->id, 422, 'You cannot purchase your own listing.');

        $price = (float) ($listing->asking_price ?? 0);
        $commission = round($price * 0.10, 2);

        DB::transaction(function () use ($listing, $request, $price, $commission): void {
            $listing->update(['status' => 'in_escrow']);

            $order = Order::create([
                'order_number' => 'LTJ-EXC-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                'user_id' => $request->user()->id,
                'order_type' => 'exchange',
                'subtotal' => $price,
                'points_redeemed' => 0,
                'total_amount' => $price,
                'payment_status' => 'paid',
                'fulfillment_status' => 'escrow_hold',
            ]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'exchange.escrow_created',
                'auditable_type' => ExchangeListing::class,
                'auditable_id' => $listing->id,
                'meta' => [
                    'order_number' => $order->order_number,
                    'commission_10pct' => $commission,
                ],
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', "Escrow initiated for listing #{$listing->id} (10% fee: \${$commission}).");
    }
}
