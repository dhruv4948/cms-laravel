<?php

use App\Http\Controllers\Backend\Cms\Page\PageCategoryController;
use App\Http\Controllers\Backend\Cms\Page\PageController;
use App\Http\Controllers\Backend\Cms\Product\ProductCategoryController;
use App\Http\Controllers\Backend\Cms\Product\ProductController;
use Illuminate\Support\Facades\Route;

// Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
//     Route::get(
//         '/student/dashboard',
//         fn() =>
//         response()->json(['message' => 'Student dashboard'])
//     );
// });

// Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
//     Route::get(
//         '/admin/manage-students',
//         fn() =>
//         response()->json(['message' => 'Admin access'])
//     );
// });

// Route::middleware(['auth:sanctum', 'role:super_admin'])->group(function () {
//     Route::get(
//         '/system/settings',
//         fn() =>
//         response()->json(['message' => 'Super admin access'])
//     );
// });


Route::prefix('page')->group(function () {

    Route::get('/', [PageController::class, 'index']);
    Route::post('/', [PageController::class, 'store']);
    Route::post('/slugexists', [PageController::class, 'uniqueSlugVerify']);
    Route::post('/upload', [PageController::class, 'uploadImage']);
    Route::post('/image', [PageController::class, 'updateImage']);
    Route::get('{id}', [PageController::class, 'show']);
    Route::put('{id}', [PageController::class, 'update']);
    Route::delete('{id}', [PageController::class, 'destroy']);

    Route::get('/categories', [PageCategoryController::class, 'index']);
    Route::post('/categories', [PageCategoryController::class, 'store']);
    Route::get('/categories/{id}', [PageCategoryController::class, 'show']);
    Route::put('/categories/{id}', [PageCategoryController::class, 'update']);
    Route::delete('/categories/{id}', [PageCategoryController::class, 'destroy']);
});

Route::prefix('product')->group(function () {

    Route::get("/", [ProductController::class, "index"]);
    Route::post("/", [ProductController::class, "store"]);
    Route::get("{id}", [ProductController::class, "show"]);
    Route::put("{id}", [ProductController::class, "update"]);
    Route::delete("{id}", [ProductController::class, "destroy"]);

    Route::get("/categories", [ProductCategoryController::class, "index"]);
    Route::post("/categories", [ProductCategoryController::class, "store"]);
    Route::get("/categories/{id}", [ProductCategoryController::class, "show"]);
    Route::put("/categories/{id}", [ProductCategoryController::class, "update"]);
    Route::delete("/categories/{id}", [ProductCategoryController::class, "destroy"]);
});
