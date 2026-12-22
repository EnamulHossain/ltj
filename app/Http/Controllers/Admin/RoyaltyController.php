<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Creators\Models\CreatorRoyaltyAgreement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoyaltyController extends Controller
{
    public function index(): View
    {
        $agreements = CreatorRoyaltyAgreement::with(['user:id,name,email', 'design:id,design_code,title,status'])
            ->latest()
            ->get();

        $designs = CommunityDesign::with('user:id,name')
            ->orderByDesc('votes_count')
            ->get(['id', 'user_id', 'design_code', 'title']);

        $summary = [
            'total' => $agreements->count(),
            'active' => $agreements->where('status', 'active')->count(),
            'draft' => $agreements->where('status', 'draft')->count(),
            'avg_rate' => $agreements->count() ? round((float) $agreements->avg('royalty_rate'), 2) : 0,
        ];

        return view('admin.royalties.index', compact('agreements', 'designs', 'summary'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'community_design_id' => ['required', 'exists:community_designs,id'],
            'royalty_rate' => ['required', 'numeric', 'min:0.5', 'max:10'],
            'contract_ref' => ['required', 'string', 'max:64', 'unique:creator_royalty_agreements,contract_ref'],
            'status' => ['required', 'in:draft,active,expired'],
        ]);

        $design = CommunityDesign::findOrFail($data['community_design_id']);
        $data['user_id'] = $design->user_id;

        CreatorRoyaltyAgreement::create($data);

        return back()->with('success', "Royalty agreement {$data['contract_ref']} created.");
    }

    public function update(Request $request, CreatorRoyaltyAgreement $agreement): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:draft,active,expired'],
            'royalty_rate' => ['required', 'numeric', 'min:0.5', 'max:10'],
        ]);

        $agreement->update($data);

        return back()->with('success', "Agreement {$agreement->contract_ref} updated.");
    }
}
