<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Requests\Member\CreateMemberRequest;
use App\Http\Requests\Member\MemberIdRequest;
use App\Http\Requests\Member\UpdateMemberRequest;
use App\Models\Position;
use App\Services\Member\MemberService;

class MemberController extends BaseCRUDController
{

    public function __construct(MemberService $service)
    {
        $this->service = $service;
        $this->createRequest = CreateMemberRequest::class;
        $this->updateRequest = UpdateMemberRequest::class;
        $this->idRequest = MemberIdRequest::class;
        if (\request()->route()->getPrefix() === 'api/admin') {
            $this->middleware(['permission:Member'])->only(['store','update', 'destroy', 'update', 'closeOpenMember', 'index', 'get_one','indexPagination', 'GetPositions']);
        }
    }

    public function closeOpenMember($id){
        $data = app($this->idRequest)->validated();
        $res = $this->service->closeOpenMember($id);
        return $this->sendResponse(__('custom.Success'), $res);
    }

    public function GetPositions()
    {
        $positions = Position::query()->get();

        return $this->sendResponse(__('custom.Success'), $positions);
    }

}
