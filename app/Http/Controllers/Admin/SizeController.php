<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Size;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SizeController extends Controller
{
    public function index(): View
    {
        $sizes = Size::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.sizes.index', compact('sizes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:sizes,name'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'status' => ['required', 'in:active,inactive'],
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Size::create($data);

        return redirect()->route('admin.sizes.index')->with('success', 'Size created.');
    }

    public function updateStatus(Request $request, Size $size): RedirectResponse
    {
        $size->update($request->validate(['status' => ['required', 'in:active,inactive']]));

        return redirect()->route('admin.sizes.index')->with('success', 'Size status updated.');
    }

    public function destroy(Size $size): RedirectResponse
    {
        $size->delete();

        return redirect()->route('admin.sizes.index')->with('success', 'Size deleted.');
    }
}
