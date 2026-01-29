<?php

namespace App\Models\Backend\Cms\Product;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'meta_title', 'meta_description', 'short_description', 'canonical_url', 'description', 'thumbnail_alt_text', 'thumbnail_type', 'thumbnail_name', 'thumbnail_path', 'thumbnail_link', 'banner_alt_text', 'banner_type', 'banner_name', 'banner_path', 'banner_link', 'document_alt_text', 'document_type', 'document_name', 'document_path', 'document_link', 'video_link', 'order', 'status'];
}