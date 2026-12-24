<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Models\Brand;
use App\Modules\Commerce\Models\Category;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['collection', 'category', 'brand'])->latest()->get();
        $collections = Collection::orderBy('name')->get();

        $categories = Category::with('parent')->where('status', 'active')->orderBy('name')->get()->sortBy('full_name')->values();

        $brands = Brand::where('status', 'active')->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'collections', 'categories', 'brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'collection_id' => ['nullable', 'exists:collections,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'sku' => ['required', 'string', 'max:64', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['required', 'in:fast,prestige'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'is_customizable' => ['nullable', 'boolean'],
            'enable_bargain' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(4));
        $data['is_customizable'] = $request->boolean('is_customizable');
        $data['min_bargain_price'] = $request->boolean('enable_bargain', true)
            ? round((float) $data['base_price'] * 0.90, 2)
            : null;
        unset($data['enable_bargain']);
        $data['status'] = 'active';

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function categories(): View
    {
        $categories = Category::whereNull('parent_id')
            ->withCount('products')
            ->with(['children' => fn ($q) => $q->withCount('products')])
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'parent_id' => ['nullable', Rule::exists('categories', 'id')->whereNull('parent_id')],
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name')->where(fn ($q) => $q->where('parent_id', $request->input('parent_id') ?: null)),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('categories', 'public');
        }
        unset($data['image']);

        $data['parent_id'] = $data['parent_id'] ?? null;
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(4));

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', $data['parent_id'] ? 'Subcategory created.' : 'Category created.');
    }

    public function updateCategoryStatus(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:active,inactive']]);

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category status updated.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $paths = $category->children()->pluck('image_path')->push($category->image_path)->filter();

        $category->delete();
        Storage::disk('public')->delete($paths->all());

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }
}
