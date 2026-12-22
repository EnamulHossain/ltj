<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Product;
use App\Modules\Creators\Models\CommunityDesign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class StudioController extends Controller
{
    public function index(): Response
    {
        $customizableProducts = Product::with('collection')
            ->where('is_customizable', true)
            ->where('status', 'active')
            ->get();

        $communityDesigns = CommunityDesign::with(['user:id,name,membership_tier', 'baseProduct:id,name,sku,tier'])
            ->latest()
            ->take(6)
            ->get();

        return Inertia::render('Studio', [
            'products' => $customizableProducts,
            'recentDesigns' => $communityDesigns,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'base_product_id' => ['required', 'exists:products,id'],
            'title' => ['required', 'string', 'max:120'],
            'customization_payload' => ['nullable', 'array'],
        ]);

        $designCode = 'LTJ-CD-'.strtoupper(Str::random(5));

        $design = CommunityDesign::create([
            'design_code' => $designCode,
            'user_id' => $request->user()->id,
            'base_product_id' => $data['base_product_id'],
            'title' => $data['title'],
            'customization_payload' => $data['customization_payload'] ?? [],
            'status' => 'pending_review',
            'votes_count' => 0,
        ]);

        return redirect()->route('creators.index')
            ->with('success', "Design {$design->design_code} submitted for studio review!");
    }
}
