<?php

namespace App\Http\Controllers\UserAnswer;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserAnswer\CreateUserAnswerRequest;
use App\Services\UserAnswer\UserAnswerService;
use Illuminate\Http\Request;

class UserAnswerController extends BaseCRUDController
{

    public function __construct(UserAnswerService $service)
    {
        $this->service = $service;
        $this->createRequest = CreateUserAnswerRequest::class;
    }
}
