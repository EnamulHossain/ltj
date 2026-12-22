<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Order;
use App\Modules\CommercialEngines\Models\Auction;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Humanity\Models\HumanityImpact;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $activeDrop = Collection::where('type', 'every_45')
            ->where('status', 'active')
            ->orderBy('launch_date')
            ->first();

        $kpis = [
            'total_sales' => (float) Order::where('payment_status', 'paid')->sum('total_amount'),
            'total_orders' => Order::count(),
            'active_drop_name' => $activeDrop?->name ?? 'No Active Drop',
            'active_drop_date' => $activeDrop?->launch_date,
            'pending_designs' => CommunityDesign::where('status', 'pending_review')->count(),
            'humanity_impacts' => HumanityImpact::count(),
            'active_auctions' => Auction::where('status', 'active')->count(),
        ];

        $recentOrders = Order::with('user:id,name,email')->latest()->take(5)->get();
        $pendingDesigns = CommunityDesign::with(['user:id,name', 'baseProduct:id,name,sku'])
            ->where('status', 'pending_review')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('kpis', 'recentOrders', 'pendingDesigns'));
    }
}
