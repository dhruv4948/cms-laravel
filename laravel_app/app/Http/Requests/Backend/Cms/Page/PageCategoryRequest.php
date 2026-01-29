<?php

namespace App\Http\Requests\Backend\Cms\Page;

use Illuminate\Foundation\Http\FormRequest;

class PageCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
            'slug' => 'nullable',
            'parent_id' => 'nullable',
            'canonical_url' => 'nullable',
            'short_description' => 'nullable',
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
            'order' => 'nullable',
            'status' => 'nullable'
        ];
    }
}