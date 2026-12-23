<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $brands = Brand::withCount('products')->orderBy('name')->get();

        return view('admin.brands.index', compact('brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,inactive'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('brands', 'public');
        }
        unset($data['logo']);

        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(4));

        Brand::create($data);

        return redirect()->route('admin.brands.index')->with('success', 'Brand created.');
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('brands', 'name')->ignore($brand->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,inactive'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $oldLogo = $brand->logo_path;
        $data['logo_path'] = $oldLogo;

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('brands', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $data['logo_path'] = null;
        }
        unset($data['logo'], $data['remove_logo']);

        $brand->update($data);

        if ($oldLogo && $oldLogo !== $brand->logo_path) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand updated.');
    }

    public function updateStatus(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($request->validate(['status' => ['required', 'in:active,inactive']]));

        return redirect()->route('admin.brands.index')->with('success', 'Brand status updated.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $logo = $brand->logo_path;
        $brand->delete();
        if ($logo) {
            Storage::disk('public')->delete($logo);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted.');
    }
}
