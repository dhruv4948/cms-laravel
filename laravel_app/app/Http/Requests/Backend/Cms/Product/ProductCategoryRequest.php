<?php

namespace App\Http\Requests\Backend\Cms\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable',
            'slug' => 'nullable',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
            'short_description' => 'nullable',
            'canonical_url' => 'nullable',
            'description' => 'nullable',
            'thumbnail_alt_text' => 'nullable',
            'thumbnail_type' => 'nullable',
            'thumbnail_name' => 'nullable',
            'thumbnail_path' => 'nullable',
            'thumbnail_link' => 'nullable',
            'banner_alt_text' => 'nullable',
            'banner_type' => 'nullable',
            'banner_name' => 'nullable',
            'banner_path' => 'nullable',
            'banner_link' => 'nullable',
            'video_link' => 'nullable',
            'order' => 'nullable',
            'status' => 'nullable'
        ];
    }
}