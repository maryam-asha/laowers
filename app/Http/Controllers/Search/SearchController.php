<?php

namespace App\Http\Controllers\Search;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Search\SearchRequest;
use App\Models\Law;
use App\Models\Member;
use App\Models\Post;
use App\Services\Search\SearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class SearchController extends BaseCRUDController
{

    public function __construct(SearchService $service)
    {
        $this->service = $service;
    }

    public function Search(SearchRequest $request){
        $arr = Arr::only($request->validated(),['search']);
        $res = $this->service->Search($arr);
        return $this->sendResponse(__('custom.Success'), $res);

    }
}
