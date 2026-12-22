<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\CommercialEngines\Models\Auction;
use App\Modules\CommercialEngines\Models\AuctionBid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AuctionController extends Controller
{
    public function index(): Response
    {
        $auctions = Auction::with(['product:id,sku,name,tier,base_price', 'bids' => fn ($q) => $q->latest()->take(5)])
            ->orderByDesc('status')
            ->orderBy('ends_at')
            ->get();

        return Inertia::render('Auctions', [
            'auctions' => $auctions,
        ]);
    }

    public function bid(Request $request, Auction $auction): RedirectResponse
    {
        abort_if($auction->status !== 'active', 422, 'This auction is not active.');

        $minBid = max((float) $auction->starting_bid, (float) $auction->current_bid) + 1;

        $data = $request->validate([
            'bid_amount' => ['required', 'numeric', "min:{$minBid}"],
        ]);

        DB::transaction(function () use ($auction, $data, $request): void {
            AuctionBid::where('auction_id', $auction->id)->update(['is_winning' => false]);

            AuctionBid::create([
                'auction_id' => $auction->id,
                'user_id' => $request->user()->id,
                'bid_amount' => $data['bid_amount'],
                'is_winning' => true,
            ]);

            $auction->update(['current_bid' => $data['bid_amount']]);
        });

        return back()->with('success', "Bid of \${$data['bid_amount']} placed on {$auction->title}!");
    }
}
