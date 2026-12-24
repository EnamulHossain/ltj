<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\CartItem;
use App\Modules\Commerce\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function index(Request $request): Response
    {
        $items = $this->cartQuery($request)
            ->with(['product:id,sku,name,slug,tier,base_price,stock_qty,is_customizable', 'bargainOffer:id,status,offered_price,counter_price,redeemed_at,expires_at'])
            ->get();

        $subtotal = $items->sum(fn (CartItem $item) => (float) $item->unit_price * $item->quantity);

        return Inertia::render('Cart', [
            'items' => $items,
            'subtotal' => round($subtotal, 2),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'customization_snapshot' => ['nullable', 'array'],
        ]);

        $product = Product::where('status', 'active')->findOrFail($data['product_id']);
        $qty = $data['quantity'] ?? 1;

        $existing = $this->cartQuery($request)
            ->where('product_id', $product->id)
            ->whereNull('bargain_offer_id')
            ->first();

        if ($existing) {
            $existing->update([
                'quantity' => min(20, $existing->quantity + $qty),
                'unit_price' => $product->base_price,
            ]);
        } else {
            CartItem::create([
                'user_id' => $request->user()?->id,
                'session_id' => $request->user() ? null : $request->session()->getId(),
                'product_id' => $product->id,
                'quantity' => $qty,
                'unit_price' => $product->base_price,
                'customization_snapshot' => $data['customization_snapshot'] ?? null,
            ]);
        }

        return back()->with('success', "{$product->name} added to your bag.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorizeItem($request, $cartItem);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        if ($cartItem->bargain_offer_id !== null && (int) $data['quantity'] !== 1) {
            abort(422, 'Negotiated bargain items are limited to quantity 1.');
        }

        $cartItem->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Bag updated.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorizeItem($request, $cartItem);
        $cartItem->delete();

        return back()->with('success', 'Item removed from bag.');
    }

    private function cartQuery(Request $request)
    {
        if ($request->user()) {
            return CartItem::where('user_id', $request->user()->id);
        }

        return CartItem::where('session_id', $request->session()->getId());
    }

    private function authorizeItem(Request $request, CartItem $item): void
    {
        $allowed = $request->user()
            ? $item->user_id === $request->user()->id
            : $item->session_id === $request->session()->getId();

        abort_unless($allowed, 403);
    }
}
