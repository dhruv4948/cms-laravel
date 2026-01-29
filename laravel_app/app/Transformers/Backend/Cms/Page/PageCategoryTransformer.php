<?php

namespace App\Transformers\Backend\Cms\Page;

use App\Models\Backend\Cms\Page\PageCategory;
use Illuminate\Support\Collection;

class PageCategoryTransformer
{
    public function transform(PageCategory $model): array
    {
        return [
            'id' => $model->id,
            'name' => $model->name,
            'meta_title' => $model->meta_title,
            'meta_description' => $model->meta_description,
            'slug' => $model->slug,
            'parent_id' => $model->parent_id,
            'canonical_url' => $model->canonical_url,
            'short_description' => $model->short_description,
            'description' => $model->description,
            'thumbnail_alt_text' => $model->thumbnail_alt_text,
            'thumbnail_type' => $model->thumbnail_type,
            'thumbnail_name' => $model->thumbnail_name,
            'thumbnail_path' => $model->thumbnail_path,
            'thumbnail_link' => $model->thumbnail_link,
            'banner_alt_text' => $model->banner_alt_text,
            'banner_type' => $model->banner_type,
            'banner_name' => $model->banner_name,
            'banner_path' => $model->banner_path,
            'banner_link' => $model->banner_link,
            'order' => $model->order,
            'status' => $model->status,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at
        ];
    }

    public function transformCollection(Collection $collection): array
    {
        return $collection->map(function ($item) {
            return $this->transform($item);
        })->toArray();
    }
}