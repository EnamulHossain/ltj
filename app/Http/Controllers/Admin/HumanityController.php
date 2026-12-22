<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Humanity\Models\HumanityDonationRule;
use App\Modules\Humanity\Models\HumanityFundLedger;
use App\Modules\Humanity\Models\HumanityImpact;
use App\Modules\Humanity\Models\HumanityTerritory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HumanityController extends Controller
{
    public function index(): View
    {
        $impacts = HumanityImpact::with(['user:id,name,email', 'order:id,order_number,total_amount'])
            ->latest()
            ->get();

        $summary = [
            'allocated' => $impacts->where('status', 'allocated')->count(),
            'procured' => $impacts->where('status', 'procured')->count(),
            'distributed' => $impacts->where('status', 'distributed')->count(),
            'verified' => $impacts->where('status', 'verified')->count(),
        ];

        $fundTotals = [
            'allocated' => (float) HumanityFundLedger::where('entry_type', 'allocation')->sum('amount'),
            'procured' => (float) HumanityFundLedger::where('entry_type', 'procurement')->sum('amount'),
            'distributed' => (float) HumanityFundLedger::where('entry_type', 'distribution')->sum('amount'),
        ];

        $territories = HumanityTerritory::with('partners')->orderBy('name')->get();
        $rules = HumanityDonationRule::orderBy('id')->get();

        return view('admin.humanity.index', compact('impacts', 'summary', 'fundTotals', 'territories', 'rules'));
    }

    public function updateStatus(Request $request, HumanityImpact $impact): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:allocated,procured,distributed,verified'],
        ]);

        $payload = ['status' => $data['status']];
        if ($data['status'] === 'verified' && ! $impact->verified_at) {
            $payload['verified_at'] = now();
        }

        $impact->update($payload);

        return back()->with('success', "Contribution {$impact->contribution_code} marked as {$data['status']}.");
    }

    public function export(): StreamedResponse
    {
        $impacts = HumanityImpact::with('order:id,order_number')->latest()->get();

        return response()->streamDownload(function () use ($impacts): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Contribution Code', 'Order #', 'Category', 'Territory', 'Partner', 'Status', 'Verified At']);

            foreach ($impacts as $impact) {
                fputcsv($handle, [
                    $impact->contribution_code,
                    $impact->order?->order_number ?? '—',
                    $impact->donated_item_category,
                    $impact->territory,
                    $impact->partner_name,
                    $impact->status,
                    $impact->verified_at?->toIso8601String() ?? '',
                ]);
            }

            fclose($handle);
        }, 'ltj-humanity-audit-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
