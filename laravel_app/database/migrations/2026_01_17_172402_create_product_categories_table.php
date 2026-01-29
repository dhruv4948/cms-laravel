<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->integer('id');
            $table->string('name');
            $table->string('slug');
            $table->integer('parent_id');
            $table->string('meta_title');
            $table->string('meta_description');
            $table->string('short_description');
            $table->string('canonical_url');
            $table->text('description');
            $table->string('thumbnail_alt_text');
            $table->string('thumbnail_type');
            $table->string('thumbnail_name');
            $table->string('thumbnail_path');
            $table->string('thumbnail_link');
            $table->string('banner_alt_text');
            $table->string('banner_type');
            $table->string('banner_name');
            $table->string('banner_path');
            $table->string('banner_link');
            $table->string('video_link');
            $table->integer('order');
            $table->integer('status');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_categories');
    }
};