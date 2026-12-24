<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Order;
use App\Modules\CommercialEngines\Models\Auction;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Humanity\Models\HumanityImpact;
use Illuminate\Support\Carbon;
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

        $monthlySales = $this->monthlySales();

        return view('admin.dashboard', compact('kpis', 'recentOrders', 'pendingDesigns', 'monthlySales'));
    }

    /**
     * Paid revenue for each of the last 12 months, oldest first.
     *
     * @return array{categories: list<string>, data: list<float>}
     */
    private function monthlySales(): array
    {
        $start = Carbon::now()->startOfMonth()->subMonths(11);

        $totals = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', $start)
            ->get(['total_amount', 'created_at'])
            ->groupBy(fn (Order $order): string => $order->created_at->format('Y-m'))
            ->map(fn ($orders): float => round((float) $orders->sum('total_amount'), 2));

        $categories = [];
        $data = [];
        for ($i = 0; $i < 12; $i++) {
            $month = $start->copy()->addMonths($i);
            $categories[] = $month->format('M');
            $data[] = $totals->get($month->format('Y-m'), 0.0);
        }

        return ['categories' => $categories, 'data' => $data];
    }
}
