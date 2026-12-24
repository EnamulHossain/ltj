<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Modules\Commerce\Models\CartItem;
use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\OrderItem;
use App\Modules\Humanity\Models\HumanityImpact;
use App\Modules\LoyaltyPoints\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function show(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        $items = CartItem::where('user_id', $user->id)
            ->with('product:id,sku,name,tier,base_price')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your bag is empty.');
        }

        $subtotal = round($items->sum(fn (CartItem $item) => (float) $item->unit_price * $item->quantity), 2);

        return Inertia::render('Checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'maxPointsRedeemable' => min((int) ($user->points_balance ?? 0), (int) floor($subtotal * 100)),
            'availableCredit' => (float) $user->anniversary_credit_balance,
        ]);
    }

    public function process(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'points_to_redeem' => ['nullable', 'integer', 'min:0'],
            'use_anniversary_credit' => ['nullable', 'boolean'],
            'delivery_mode' => ['nullable', 'in:standard,express_24h,outlet_collection,my_fashion_day'],
            'preferred_delivery_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $items = CartItem::where('user_id', $user->id)->with(['product', 'bargainOffer'])->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your bag is empty.');
        }

        $order = DB::transaction(function () use ($user, $items, $data, $request): Order {
            $hasBargainItem = false;
            foreach ($items as $item) {
                if ($item->bargain_offer_id !== null) {
                    $offer = $item->bargainOffer;
                    if (! $offer || ! $offer->isRedeemable()) {
                        abort(422, 'A bargain offer in your bag is no longer valid or has already been redeemed.');
                    }
                    $hasBargainItem = true;
                }
            }

            $subtotal = round($items->sum(fn (CartItem $item) => (float) $item->unit_price * $item->quantity), 2);

            // Closed-loop points rule: 100 LTJ Points = $1 USD
            $pointsRequested = (int) ($data['points_to_redeem'] ?? 0);
            $maxPoints = min((int) ($user->points_balance ?? 0), (int) floor($subtotal * 100));
            $pointsRedeemed = max(0, min($pointsRequested, $maxPoints));
            $pointsDiscount = round($pointsRedeemed / 100, 2);

            $remainingAfterPoints = max(0, round($subtotal - $pointsDiscount, 2));

            $creditUsed = 0.00;
            if (! empty($data['use_anniversary_credit']) && (float) $user->anniversary_credit_balance > 0) {
                $creditUsed = min((float) $user->anniversary_credit_balance, $remainingAfterPoints);
            }

            $total = max(0, round($remainingAfterPoints - $creditUsed, 2));
            $contributionCode = 'LTJ-HUM-'.strtoupper(Str::random(6));
            $orderNumber = 'LTJ-ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'order_type' => $hasBargainItem ? 'bargain' : 'standard',
                'subtotal' => $subtotal,
                'points_redeemed' => $pointsRedeemed,
                'total_amount' => $total,
                'payment_status' => 'paid',
                'fulfillment_status' => 'processing',
                'humanity_contribution_id' => $contributionCode,
                'delivery_mode' => $data['delivery_mode'] ?? 'standard',
                'preferred_delivery_date' => $data['preferred_delivery_date'] ?? null,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'sku' => $item->product?->sku ?? 'UNKNOWN',
                    'product_name' => $item->product?->name ?? 'LTJ Item',
                    'tier' => $item->product?->tier ?? 'fast',
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => round((float) $item->unit_price * $item->quantity, 2),
                    'customization_snapshot' => $item->customization_snapshot,
                ]);

                if ($item->bargainOffer) {
                    $item->bargainOffer->update(['redeemed_at' => now()]);
                }
            }

            if ($pointsRedeemed > 0) {
                $user->decrement('points_balance', $pointsRedeemed);
                WalletTransaction::create([
                    'user_id' => $user->id,
                    'wallet_type' => 'ltj_points',
                    'type' => 'debit',
                    'amount' => $pointsRedeemed,
                    'reason' => "Order {$orderNumber} Redemption",
                    'reference_type' => Order::class,
                    'reference_id' => $order->id,
                ]);
            }

            if ($creditUsed > 0) {
                $user->decrement('anniversary_credit_balance', $creditUsed);
                WalletTransaction::create([
                    'user_id' => $user->id,
                    'wallet_type' => 'ltj_365_credit',
                    'type' => 'debit',
                    'amount' => $creditUsed,
                    'reason' => "Order {$orderNumber} LTJ 365 Credit",
                    'reference_type' => Order::class,
                    'reference_id' => $order->id,
                ]);
            }

            // Strategic plan §6: Auto-register Buy One, Give One humanitarian impact
            HumanityImpact::create([
                'contribution_code' => $contributionCode,
                'order_id' => $order->id,
                'user_id' => $user->id,
                'donated_item_category' => 'Essential Clothing Set',
                'territory' => 'Kenya',
                'partner_name' => 'Global Warmth Collective',
                'status' => 'allocated',
            ]);

            // Strategic plan §8.1: First qualifying purchase -> 200 LTJ Points
            $hasFirstPurchaseBonus = WalletTransaction::where('user_id', $user->id)
                ->where('reason', 'First qualifying purchase')
                ->exists();
            if (! $hasFirstPurchaseBonus) {
                $user->increment('points_balance', 200);
                WalletTransaction::create([
                    'user_id' => $user->id,
                    'wallet_type' => 'ltj_points',
                    'type' => 'credit',
                    'amount' => 200,
                    'reason' => 'First qualifying purchase',
                    'reference_type' => Order::class,
                    'reference_id' => $order->id,
                ]);
            }

            CartItem::where('user_id', $user->id)->delete();

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'order.placed',
                'auditable_type' => Order::class,
                'auditable_id' => $order->id,
                'meta' => [
                    'order_number' => $orderNumber,
                    'total' => $total,
                    'humanity_contribution_id' => $contributionCode,
                ],
                'ip_address' => $request->ip(),
            ]);

            return $order;
        });

        return redirect()->route('dashboard')
            ->with('success', "Order {$order->order_number} placed! Humanity Impact ID: {$order->humanity_contribution_id}");
    }
}
