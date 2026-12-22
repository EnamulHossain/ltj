<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $transactions = $user->walletTransactions()
            ->latest()
            ->take(10)
            ->get();

        $humanityImpacts = $user->humanityImpacts()
            ->latest()
            ->get();

        $designs = $user->communityDesigns()
            ->with('baseProduct:id,name,sku,tier')
            ->latest()
            ->get();

        $orders = $user->orders()
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('Dashboard', [
            'transactions' => $transactions,
            'humanityImpacts' => $humanityImpacts,
            'designs' => $designs,
            'orders' => $orders,
        ]);
    }
}
