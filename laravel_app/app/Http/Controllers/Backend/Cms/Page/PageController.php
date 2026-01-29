<?php

namespace App\Http\Controllers\Backend\Cms\Page;

use App\Helper\FileHandling;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Cms\Page\PageRequest;
use App\Repositories\Backend\Cms\Page\PageRepository;
use App\Transformers\Backend\Cms\Page\PageTransformer;
use App\Response\Response;

class PageController extends Controller
{
    protected $repository;
    protected $transformer;

    protected $path;

    public function __construct(PageRepository $repository, PageTransformer $transformer)
    {
        $this->repository = $repository;
        $this->transformer = $transformer;
        $this->path = public_path('uploads/pages/');
    }

    public function index()
    {
        $data = $this->repository->all();
        return Response::successArray($this->transformer->transformCollection($data));
    }

    public function store(PageRequest $request)
    {
        $data = $this->repository->create($request->validated());
        return Response::successArray(
            $this->transformer->transform($data),
            'Page created successfully',
            201
        );
    }

    public function uploadImage( PageRequest $request)
    {

        $tempPath = public_path('temp');

        $uploadResponce = FileHandling::uploadMedia($tempPath, $request);

        if ($uploadResponce['status'] = true) {
            $uploadResponce['url'] = asset('temp/' . $uploadResponce['file_name']);
        }
        
        return Response::success($uploadResponce);
    }

    public function show(int $id)
    {
        $data = $this->repository->find($id);
        return Response::successArray($this->transformer->transform($data));
    }

    public function update(PageRequest $request, int $id)
    {
        $data = $this->repository->update($id, $request->validated());
        return Response::successArray(
            $this->transformer->transform($data),
            'Page updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->repository->delete($id);
        return Response::successArray('Page deleted successfully');
    }
}
