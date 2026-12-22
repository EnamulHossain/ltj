<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\CollectionPipelineStage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PipelineController extends Controller
{
    public function index(): View
    {
        $collections = Collection::with(['products:id,collection_id'])
            ->orderBy('launch_date')
            ->get()
            ->map(function (Collection $collection) {
                $stages = CollectionPipelineStage::where('collection_id', $collection->id)
                    ->orderBy('stage_order')
                    ->get();

                $completed = $stages->where('status', 'completed')->count();
                $progress = $stages->count() ? (int) round(($completed / $stages->count()) * 100) : 0;

                return [
                    'collection' => $collection,
                    'stages' => $stages,
                    'progress' => $progress,
                ];
            });

        return view('admin.pipeline.index', compact('collections'));
    }

    public function initialize(Collection $collection): RedirectResponse
    {
        $defaultStages = [
            [1, 'Trend analysis and concept selection', 3],
            [2, 'Digital and community design approval', 7],
            [3, 'Sampling and fitting approval', 12],
            [4, 'Material allocation', 15],
            [5, 'Cutting, sewing and finishing', 30],
            [6, 'Quality inspection, RFID and packaging', 35],
            [7, 'Regional transportation', 42],
            [8, 'E-commerce stock release', 45],
            [9, 'Physical outlet distribution', 60],
        ];

        foreach ($defaultStages as [$order, $name, $day]) {
            CollectionPipelineStage::firstOrCreate(
                ['collection_id' => $collection->id, 'stage_order' => $order],
                ['stage_name' => $name, 'target_day' => $day, 'status' => 'pending']
            );
        }

        return back()->with('success', "Initialized 9-stage Every 45 pipeline for {$collection->name}.");
    }

    public function updateStage(Request $request, CollectionPipelineStage $stage): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $stage->update([
            'status' => $data['status'],
            'completed_at' => $data['status'] === 'completed' ? now() : null,
        ]);

        return back()->with('success', "Stage {$stage->stage_order} updated to {$data['status']}.");
    }
}
