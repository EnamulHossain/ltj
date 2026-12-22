<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Creators\Models\DesignVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CreatorController extends Controller
{
    public function index(Request $request): Response
    {
        $votedIds = $request->user()
            ? DesignVote::where('user_id', $request->user()->id)->pluck('community_design_id')->all()
            : [];

        $designs = CommunityDesign::with(['user:id,name,membership_tier', 'baseProduct:id,name,sku,tier'])
            ->orderByDesc('votes_count')
            ->latest()
            ->get()
            ->map(function (CommunityDesign $design) use ($votedIds) {
                return [
                    'id' => $design->id,
                    'design_code' => $design->design_code,
                    'title' => $design->title,
                    'status' => $design->status,
                    'votes_count' => $design->votes_count,
                    'customization_payload' => $design->customization_payload,
                    'user' => $design->user,
                    'base_product' => $design->baseProduct,
                    'has_voted' => in_array($design->id, $votedIds, true),
                ];
            });

        return Inertia::render('Creators', [
            'designs' => $designs,
        ]);
    }

    public function vote(Request $request, CommunityDesign $design): RedirectResponse
    {
        $vote = DesignVote::firstOrCreate([
            'community_design_id' => $design->id,
            'user_id' => $request->user()->id,
        ]);

        if (! $vote->wasRecentlyCreated) {
            return back()->with('error', 'You have already voted for this design.');
        }

        $design->increment('votes_count');

        return back()->with('success', "Vote recorded for {$design->design_code}!");
    }
}
