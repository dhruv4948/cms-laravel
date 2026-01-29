<?php

namespace App\Http\Controllers\Backend\Cms\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Cms\Product\ProductRequest;
use App\Repositories\Backend\Cms\Product\ProductRepository;
use App\Transformers\Backend\Cms\Product\ProductTransformer;
use App\Response\Response;

class ProductController extends Controller
{
    protected $repository;
    protected $transformer;

    public function __construct(ProductRepository $repository, ProductTransformer $transformer)
    {
        $this->repository = $repository;
        $this->transformer = $transformer;
    }

    public function index()
    {
        $data = $this->repository->all();
        return Response::successArray($this->transformer->transformCollection($data));
    }

    public function store(ProductRequest $request)
    {
        $data = $this->repository->create($request->validated());
        return Response::successArray(
            $this->transformer->transform($data),
            'Product created successfully',
            201
        );
    }

    public function show(int $id)
    {
        $data = $this->repository->find($id);
        return Response::successArray($this->transformer->transform($data));
    }

    public function update(ProductRequest $request, int $id)
    {
        $data = $this->repository->update($id, $request->validated());
        return Response::successArray(
            $this->transformer->transform($data),
            'Product updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->repository->delete($id);
        return Response::successArray('Product deleted successfully');
    }
}