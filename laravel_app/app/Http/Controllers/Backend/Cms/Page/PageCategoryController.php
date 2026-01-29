<?php

namespace App\Http\Controllers\Backend\Cms\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Cms\Page\PageCategoryRequest;
use App\Repositories\Backend\Cms\Page\PageCategoryRepository;
use App\Transformers\Backend\Cms\Page\PageCategoryTransformer;
use App\Response\Response;

class PageCategoryController extends Controller
{
    protected $repository;
    protected $transformer;

    public function __construct(PageCategoryRepository $repository, PageCategoryTransformer $transformer)
    {
        $this->repository = $repository;
        $this->transformer = $transformer;
    }

    public function index()
    {
        $data = $this->repository->all();
        return Response::successArray($this->transformer->transformCollection($data));
    }

    public function store(PageCategoryRequest $request)
    {
        $data = $this->repository->create($request->validated());
        return Response::successArray(
            $this->transformer->transform($data),
            'PageCategory created successfully',
            201
        );
    }

    public function show(int $id)
    {
        $data = $this->repository->find($id);
        return Response::successArray($this->transformer->transform($data));
    }

    public function update(PageCategoryRequest $request, int $id)
    {
        $data = $this->repository->update($id, $request->validated());
        return Response::successArray(
            $this->transformer->transform($data),
            'PageCategory updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->repository->delete($id);
        return Response::successArray('PageCategory deleted successfully');
    }
}