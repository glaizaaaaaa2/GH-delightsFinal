<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row): ?Product
    {
        // Find or create category
        $category = Category::firstOrCreate(
            ['name' => $row['category']],
            ['slug' => Str::slug($row['category'])]
        );

        return new Product([
            'name'        => $row['name'],
            'description' => $row['description'] ?? null,
            'price'       => $row['price'],
            'stock'       => $row['stock'] ?? 0,
            'brand'       => $row['brand'] ?? null,
            'type'        => $row['type'] ?? 'product',
            'category_id' => $category->id,
            'status'      => 'active',
        ]);
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string',
            'price'    => 'required|numeric|min:0',
            'category' => 'required|string',
        ];
    }

    /**
     * Expected Excel columns:
     * name | description | price | stock | brand | type | category
     */
}
