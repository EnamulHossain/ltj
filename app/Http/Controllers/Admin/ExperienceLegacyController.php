<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Experience\Models\Outlet;
use App\Modules\Legacy\Models\LegacyRightsClearance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceLegacyController extends Controller
{
    public function index(): View
    {
        $outlets = Outlet::orderBy('launch_year')->orderBy('country')->get();
        $clearances = LegacyRightsClearance::with('collection:id,name')->latest()->get();
        $collections = Collection::orderBy('name')->get(['id', 'name']);

        return view('admin.experience_legacy.index', compact('outlets', 'clearances', 'collections'));
    }

    public function storeOutlet(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:outlets,code'],
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'outlet_type' => ['required', 'in:flagship,partner_franchise'],
            'launch_year' => ['required', 'integer', 'min:2025', 'max:2035'],
            'has_humanity_wall' => ['nullable', 'boolean'],
        ]);

        $data['has_humanity_wall'] = $request->boolean('has_humanity_wall');
        $data['is_active'] = true;

        Outlet::create($data);

        return back()->with('success', "Outlet {$data['code']} added.");
    }

    public function destroyOutlet(Outlet $outlet): RedirectResponse
    {
        $outlet->delete();

        return back()->with('success', 'Outlet removed.');
    }

    public function storeClearance(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'collection_id' => ['nullable', 'exists:collections,id'],
            'rights_holder' => ['required', 'string', 'max:255'],
            'reference_code' => ['required', 'string', 'max:80', 'unique:legacy_rights_clearances,reference_code'],
            'status' => ['required', 'in:pending,cleared,restricted'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['status'] === 'cleared') {
            $data['rights_cleared_at'] = now();
        }

        LegacyRightsClearance::create($data);

        return back()->with('success', "Rights clearance {$data['reference_code']} recorded.");
    }

    public function updateClearance(Request $request, LegacyRightsClearance $clearance): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,cleared,restricted'],
        ]);

        $payload = ['status' => $data['status']];
        if ($data['status'] === 'cleared' && ! $clearance->rights_cleared_at) {
            $payload['rights_cleared_at'] = now();
        } elseif ($data['status'] !== 'cleared') {
            $payload['rights_cleared_at'] = null;
        }

        $clearance->update($payload);

        return back()->with('success', "Clearance {$clearance->reference_code} updated to {$data['status']}.");
    }

    public function destroyClearance(LegacyRightsClearance $clearance): RedirectResponse
    {
        $clearance->delete();

        return back()->with('success', 'Clearance record deleted.');
    }
}
