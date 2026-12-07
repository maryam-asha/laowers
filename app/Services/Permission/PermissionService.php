<?php

namespace App\Services\Permission;

use App\Services\BaseService;
use Spatie\Permission\Models\Permission;

class PermissionService extends BaseService
{
    public function __construct(Permission $model)
    {
        $this->model = $model;
    }
}
