<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Post\CreatePostRequest;
use App\Http\Requests\Post\PostIdRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Models\Location;
use App\Services\Post\PostService;
use Illuminate\Http\Request;

class PostController extends BaseCRUDController
{

    public function __construct(PostService $service)
    {
        $this->service = $service;
        $this->createRequest = CreatePostRequest::class;
        $this->updateRequest = UpdatePostRequest::class;
        $this->idRequest = PostIdRequest::class;
        if (\request()->route()->getPrefix() === 'api/admin') {
            $this->middleware(['permission:Post'])->only(['store', 'destroy', 'update', 'closeOpenPost', 'index', 'get_one','getPostComments','indexPagination']);
        }
    }

    public function closeOpenPost($id)
    {
        $data = app($this->idRequest)->validated();
        $res = $this->service->closeOpenPost($id);
        return $this->sendResponse(__('custom.Success'), $res);
    }

    public function getPostComments($id){
        $data = app($this->idRequest)->validated();
        $perPage = \request()->header('perPage') ?? 10;
        $res = $this->service->getPostComments($id);
        if ($perPage === '0'){
            return $this->sendResponse(__('custom.Success'), $res);
        }
        return $this->sendPagination(__('custom.Success'), $res);
    }


    public function GetLocations(){

        $locations = Location::get();
        return $this->sendResponse(__('custom.Success'), $locations);
    }
}
