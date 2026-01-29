<?php

namespace App\Models\Backend\Cms\Page;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'meta_title', 'meta_description', 'slug', 'parent_id', 'canonical_url', 'short_description', 'description', 'thumbnail_alt_text', 'thumbnail_type', 'thumbnail_name', 'thumbnail_path', 'thumbnail_link', 'banner_alt_text', 'banner_type', 'banner_name', 'banner_path', 'banner_link', 'order', 'status'];
}