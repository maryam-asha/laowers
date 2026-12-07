<?php

namespace App\Http\Controllers\Law;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Law\CreateLawRequest;
use App\Http\Requests\Law\LawIdRequest;
use App\Http\Requests\Law\UpdateLawRequest;
use App\Services\Law\LawService;
use Illuminate\Http\Request;

class LawController extends BaseCRUDController
{

    public function __construct(LawService $service)
    {
        $this->service = $service;
        $this->createRequest = CreateLawRequest::class;
        $this->idRequest = LawIdRequest::class;
        $this->updateRequest = UpdateLawRequest::class;
        if (\request()->route()->getPrefix() === 'api/admin') {
            $this->middleware(['permission:Law'])->only(['store', 'destroy', 'update', 'closeOpenLaw', 'index', 'get_one','indexPagination']);
        }
    }

    public function closeOpenLaw($id){
        $data = app($this->idRequest)->validated();
        $res = $this->service->closeOpenLaw($id);
        return $this->sendResponse(__('custom.Success'), $res);
    }
}
