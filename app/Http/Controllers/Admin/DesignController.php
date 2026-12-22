<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\LoyaltyPoints\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DesignController extends Controller
{
    public function index(): View
    {
        $designs = CommunityDesign::with(['user:id,name,email,membership_tier', 'baseProduct:id,name,sku,tier'])
            ->latest()
            ->get();

        return view('admin.designs.index', compact('designs'));
    }

    public function updateStatus(Request $request, CommunityDesign $design): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:draft,pending_review,approved,rejected,in_production'],
            'studio_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($design, $data): void {
            $design->update($data);

            // Strategic plan §7.3 milestone LTJ Points (non-duplicating)
            $milestonePoints = match ($data['status']) {
                'approved' => 2500,
                'in_production' => 10000,
                default => 0,
            };

            if ($milestonePoints > 0 && $design->user) {
                $reason = "Design {$design->design_code} milestone: {$data['status']}";
                $exists = WalletTransaction::where('user_id', $design->user_id)
                    ->where('reason', $reason)
                    ->exists();

                if (! $exists) {
                    $design->user->increment('points_balance', $milestonePoints);
                    WalletTransaction::create([
                        'user_id' => $design->user_id,
                        'wallet_type' => 'ltj_points',
                        'type' => 'credit',
                        'amount' => $milestonePoints,
                        'reason' => $reason,
                        'reference_type' => CommunityDesign::class,
                        'reference_id' => $design->id,
                    ]);
                }
            }
        });

        return back()->with('success', "Design {$design->design_code} updated to {$data['status']}.");
    }
}
