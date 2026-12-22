<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Product;
use App\Modules\CommercialEngines\Models\BargainOffer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BargainController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_if(! $product->min_bargain_price, 422, 'Bargain engine is not enabled for this product.');

        $data = $request->validate([
            'offered_price' => ['required', 'numeric', 'min:1'],
        ]);

        $offered = (float) $data['offered_price'];

        $status = 'pending';
        if ($product->auto_accept_bargain_price && $offered >= (float) $product->auto_accept_bargain_price) {
            $status = 'accepted';
        } elseif ($offered < (float) $product->min_bargain_price) {
            $status = 'rejected';
        }

        BargainOffer::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'offered_price' => $offered,
            'status' => $status,
            'expires_at' => now()->addHours(48),
        ]);

        $message = match ($status) {
            'accepted' => "Your offer of \${$offered} on {$product->name} was auto-accepted!",
            'rejected' => "Your offer of \${$offered} was below the minimum threshold.",
            default => "Your offer of \${$offered} on {$product->name} is pending review.",
        };

        return back()->with($status === 'rejected' ? 'error' : 'success', $message);
    }
}
