<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    public function index(Request $request): Response
    {
        $tier = $request->query('tier');

        $products = Product::with('collection')
            ->where('status', 'active')
            ->when(in_array($tier, ['fast', 'prestige'], true), function ($query) use ($tier): void {
                $query->where('tier', $tier);
            })
            ->orderByDesc('tier')
            ->orderBy('name')
            ->get();

        return Inertia::render('Shop', [
            'products' => $products,
            'collections' => Collection::where('status', 'active')->get(['id', 'name', 'slug', 'type']),
            'activeTier' => $tier ?: 'all',
        ]);
    }
}
