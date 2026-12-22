<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\CommercialEngines\Models\BargainOffer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BargainController extends Controller
{
    public function index(): View
    {
        $offers = BargainOffer::with(['product:id,sku,name,base_price,min_bargain_price', 'user:id,name,email'])
            ->latest()
            ->get();

        return view('admin.bargains.index', compact('offers'));
    }

    public function update(Request $request, BargainOffer $offer): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,countered,accepted,rejected,expired'],
            'counter_price' => ['nullable', 'numeric', 'min:1'],
        ]);

        $offer->update($data);

        return back()->with('success', "Offer #{$offer->id} updated to {$data['status']}.");
    }
}
