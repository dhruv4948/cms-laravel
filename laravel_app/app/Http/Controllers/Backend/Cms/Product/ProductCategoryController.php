<?php

namespace App\Http\Controllers\Backend\Cms\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Cms\Product\ProductCategoryRequest;
use App\Repositories\Backend\Cms\Product\ProductCategoryRepository;
use App\Transformers\Backend\Cms\Product\ProductCategoryTransformer;
use App\Response\Response;

class ProductCategoryController extends Controller
{
    protected $repository;
    protected $transformer;

    public function __construct(ProductCategoryRepository $repository, ProductCategoryTransformer $transformer)
    {
        $this->repository = $repository;
        $this->transformer = $transformer;
    }

    public function index()
    {
        $data = $this->repository->all();
        return Response::successArray($this->transformer->transformCollection($data));
    }

    public function store(ProductCategoryRequest $request)
    {
        $data = $this->repository->create($request->validated());
        return Response::successArray(
            $this->transformer->transform($data),
            'ProductCategory created successfully',
            201
        );
    }

    public function show(int $id)
    {
        $data = $this->repository->find($id);
        return Response::successArray($this->transformer->transform($data));
    }

    public function update(ProductCategoryRequest $request, int $id)
    {
        $data = $this->repository->update($id, $request->validated());
        return Response::successArray(
            $this->transformer->transform($data),
            'ProductCategory updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->repository->delete($id);
        return Response::successArray('ProductCategory deleted successfully');
    }
}