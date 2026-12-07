<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseRequest;
use App\Http\Requests\Setting\CreateSettingRequest;
use App\Http\Requests\Setting\SettingIdRequest;
use App\Http\Requests\Setting\UpdateAboutUsRequest;
use App\Http\Requests\Setting\UpdateLogoRequest;
use App\Http\Requests\Setting\UpdateShortAboutUsRequest;
use App\Services\Setting\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class SettingController extends BaseCRUDController
{
    public function __construct(SettingService $service)
    {
        $this->service = $service;
        $this->createRequest = CreateSettingRequest::class;
        $this->idRequest = SettingIdRequest::class;
        if (\request()->route()->getPrefix() === 'api/admin') {
            $this->middleware(['permission:Setting'])->only(['store', 'GetSettings', 'UpdateLogo', 'UpdateAboutUs', 'UpdateShortAboutUs', 'index']);
        }
    }

    public function GetSettings()
    {
        $res = $this->service->getSettings();
        return $this->sendResponse(__('custom.Success'), $res);
    }

    public function UpdateLogo(UpdateLogoRequest $request)
    {
        $arr = Arr::only($request->validated(), ['logo']);
        $res = $this->service->UpdateLogo($arr);
        return $this->sendResponse(__('custom.Success'), $res);
    }

    /** @noinspection PhpUnused */
    public function UpdateAboutUs(UpdateAboutUsRequest $request)
    {
        $arr = Arr::only($request->validated(), ['about_us_ar', 'about_us_en', 'about_us_tr']);
        $res = $this->service->UpdateAboutUs($arr);
        return $this->sendResponse(__('custom.Success'));
    }

    /** @noinspection PhpUnused */
    public function UpdateShortAboutUs(UpdateShortAboutUsRequest $request)
    {
        $arr = Arr::only($request->validated(), ['short_about_us_ar', 'short_about_us_en', 'short_about_us_tr']);
        $res = $this->service->UpdateShortAboutUs($arr);
        return $this->sendResponse(__('custom.Success'));
    }
}
