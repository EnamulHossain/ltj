<?php

namespace Database\Seeders;

use App\Modules\Commerce\Models\Category;
use App\Modules\Commerce\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Outerwear' => [
                'description' => 'Jackets, coats and layers for every season.',
                'children' => ['Bombers', 'Trench Coats', 'Blazers', 'Hoodies'],
            ],
            'Bottoms' => [
                'description' => 'Trousers and lower-body essentials.',
                'children' => ['Trousers', 'Denim', 'Shorts'],
            ],
            'Tops' => [
                'description' => 'Shirts, tees and knitwear.',
                'children' => ['Shirts', 'T-Shirts', 'Knitwear'],
            ],
            'Couture' => [
                'description' => 'Prestige tier gowns and evening pieces.',
                'children' => ['Gowns', 'Evening Wear'],
            ],
            'Accessories' => [
                'description' => 'Finishing pieces to complete the look.',
                'children' => ['Bags', 'Scarves', 'Caps'],
            ],
        ];

        $ids = [];

        foreach ($tree as $name => $data) {
            $parent = Category::firstOrCreate(
                ['parent_id' => null, 'name' => $name],
                ['slug' => Str::slug($name), 'description' => $data['description'], 'status' => 'active'],
            );

            foreach ($data['children'] as $child) {
                $sub = Category::firstOrCreate(
                    ['parent_id' => $parent->id, 'name' => $child],
                    ['slug' => Str::slug($name.'-'.$child), 'status' => 'active'],
                );
                $ids[$child] = $sub->id;
            }
        }

        // Attach the existing catalog to the most fitting subcategory (only when not yet categorized).
        $map = [
            'LTJ-FAST-001' => 'Bombers',
            'LTJ-FAST-002' => 'Trench Coats',
            'LTJ-FAST-003' => 'Hoodies',
            'LTJ-FAST-004' => 'Trousers',
            'LTJ-PRES-001' => 'Blazers',
            'LTJ-PRES-002' => 'Gowns',
        ];

        foreach ($map as $sku => $sub) {
            Product::where('sku', $sku)->whereNull('category_id')->update(['category_id' => $ids[$sub]]);
        }
    }
}
