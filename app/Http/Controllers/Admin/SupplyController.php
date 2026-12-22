<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Supply\Models\Factory;
use App\Modules\Supply\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplyController extends Controller
{
    public function index(): View
    {
        $factories = Factory::orderByDesc('target_allocation_pct')->get();
        $materials = Material::orderBy('stock_days_coverage')->get();

        $lowStockCount = $materials->where('stock_days_coverage', '<', 60)->count();
        $totalAllocation = (int) $factories->sum('target_allocation_pct');

        return view('admin.supply.index', compact('factories', 'materials', 'lowStockCount', 'totalAllocation'));
    }

    public function storeFactory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:255'],
            'target_allocation_pct' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $data['is_active'] = true;
        Factory::create($data);

        return back()->with('success', "Factory {$data['name']} added.");
    }

    public function destroyFactory(Factory $factory): RedirectResponse
    {
        $factory->delete();

        return back()->with('success', 'Factory removed.');
    }

    public function storeMaterial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:64', 'unique:materials,sku'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
            'stock_days_coverage' => ['required', 'integer', 'min:0', 'max:365'],
            'unit' => ['required', 'string', 'max:30'],
            'quantity_on_hand' => ['required', 'numeric', 'min:0'],
        ]);

        Material::create($data);

        return back()->with('success', "Material {$data['sku']} added to Central Material Bank.");
    }

    public function updateMaterial(Request $request, Material $material): RedirectResponse
    {
        $data = $request->validate([
            'stock_days_coverage' => ['required', 'integer', 'min:0', 'max:365'],
            'quantity_on_hand' => ['required', 'numeric', 'min:0'],
        ]);

        $material->update($data);

        return back()->with('success', "Material {$material->sku} stock updated.");
    }

    public function destroyMaterial(Material $material): RedirectResponse
    {
        $material->delete();

        return back()->with('success', 'Material removed.');
    }
}
