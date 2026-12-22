<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Order;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Exchange\Models\ExchangeListing;
use App\Modules\Passport\Models\RfidFittingEvent;
use Illuminate\View\View;

class IntelligenceController extends Controller
{
    public function index(): View
    {
        $since = now()->subDays(15);

        $interactions = RfidFittingEvent::where('event_type', 'interaction')->count();
        $tries = RfidFittingEvent::where('event_type', 'try')->count();
        $purchases = RfidFittingEvent::where('event_type', 'purchase')->count();

        $conversion = $tries > 0 ? round(($purchases / $tries) * 100, 1) : 0;

        $signals = [
            'community_votes' => (int) CommunityDesign::sum('votes_count'),
            'paid_orders' => Order::where('payment_status', 'paid')->count(),
            'orders_15d' => Order::where('payment_status', 'paid')->where('created_at', '>=', $since)->count(),
            'designs_15d' => CommunityDesign::where('created_at', '>=', $since)->count(),
            'exchange_listings' => ExchangeListing::count(),
            'rfid_interactions' => $interactions,
            'rfid_tries' => $tries,
            'rfid_purchases' => $purchases,
            'trial_to_purchase_pct' => $conversion,
        ];

        $topDesigns = CommunityDesign::with('baseProduct:id,name,sku')
            ->orderByDesc('votes_count')
            ->take(5)
            ->get();

        return view('admin.intelligence.index', compact('signals', 'topDesigns'));
    }
}
