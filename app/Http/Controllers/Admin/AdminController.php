<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminIdRequest;
use App\Http\Requests\Admin\AdminLoginRequest;
use App\Http\Requests\Admin\CreateAdminRequest;
use App\Http\Requests\Admin\UpdateAdminPermissionRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Services\Admin\AdminService;
use Database\Seeders\AdminSeeder;
use Illuminate\Http\Request;

class AdminController extends BaseCRUDController
{
    public function __construct(AdminService $service)
    {
        $this->service = $service;
        $this->createRequest = CreateAdminRequest::class;
        $this->idRequest = AdminIdRequest::class;
        $this->updateRequest = UpdateAdminRequest::class;
        $this->middleware(['permission:Admin'])->only(['store', 'destroy','update','closeOpenAdmin','GetSubAdminPermissions','UpdateSubAdminPermissions','index','indexPagination','get_one']);
    }

    public function Login()
    {
        $data = \app(AdminLoginRequest::class);
        $res = $this->service->Login($data);
        return $this->sendResponse(__('custom.Success'), $res);
    }

    public function Logout()
    {
        $this->service->Logout();
        return $this->sendResponse(__('custom.Success'));
    }

    public function closeOpenAdmin($id)
    {
        $data = app($this->idRequest)->validated();
        $res = $this->service->closeOpenAdmin($id);
        return $this->sendResponse(__('custom.Success'), $res);
    }

    public function GetSubAdminPermissions($id)
    {
        $data = app($this->idRequest)->validated();
        $res = $this->service->GetSubAdminPermissions($id);
        return $this->sendResponse(__('custom.Success'), $res);
    }

    public function UpdateSubAdminPermissions($id)
    {
        $data = app(UpdateAdminPermissionRequest::class);
        $this->service->UpdateSubAdminPermissions($id, $data);
        return $this->sendResponse(__('custom.Success'));
    }


}
