<?php

namespace App\Http\Controllers\Council;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Requests\Council\AssignCouncilMembersRequest;
use App\Http\Requests\Council\CouncilIdRequest;
use App\Http\Requests\Council\CreateCouncilRequest;
use App\Http\Requests\Council\DetachCouncilMemberRequest;
use App\Http\Requests\Council\UpdateCouncilRequest;
use App\Services\Council\CouncilService;

class CouncilController extends BaseCRUDController
{
    public function __construct(CouncilService $service)
    {
        $this->service = $service;
        $this->createRequest = CreateCouncilRequest::class;
        $this->updateRequest = UpdateCouncilRequest::class;
        $this->idRequest = CouncilIdRequest::class;
        if (\request()->route()->getPrefix() === 'api/admin') {
            $this->middleware(['permission:Member'])->only([
                'store', 'update', 'destroy', 'closeOpenCouncil', 'indexPagination', 'get_one',
                'assignMembers', 'detachMember',
            ]);
        }
    }

    public function indexPagination()
    {
        $res = $this->service->getAllPagination();
        if ((string) (\request()->header('perPage') ?? '10') === '0') {
            return $this->sendResponse(__('custom.Success'), $res['data']);
        }

        return $this->sendPagination(__('custom.Success'), $res);
    }

    public function closeOpenCouncil($id)
    {
        app($this->idRequest)->validated();
        $res = $this->service->closeOpenCouncil($id);

        return $this->sendResponse(__('custom.Success'), $res);
    }

    public function assignMembers($id)
    {
        $data = app(AssignCouncilMembersRequest::class)->validated();
        $res = $this->service->assignMembers($id, $data);

        return $this->sendResponse(__('custom.Success'), $res);
    }

    public function detachMember($id)
    {
        $data = app(DetachCouncilMemberRequest::class)->validated();
        $res = $this->service->detachMember($id, (int) $data['member_id']);

        return $this->sendResponse(__('custom.Success'), $res);
    }
}
