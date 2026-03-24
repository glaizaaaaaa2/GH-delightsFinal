<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'brand'         => 'nullable|string|max:255',
            'type'          => 'required|in:product,service',
            'category_id'   => 'required|exists:categories,id',
            'is_featured'   => 'boolean',
            'status'        => 'required|in:active,inactive',
            'primary_photo' => $productId ? 'nullable|image|max:2048' : 'nullable|image|max:2048',
            'photos'        => 'nullable|array|max:10',
            'photos.*'      => 'image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'price.required'       => 'Please enter a price.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'Selected category does not exist.',
        ];
    }
}
