<?php

namespace App\Http\Controllers\Question;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Question\CreateQuestionRequest;
use App\Http\Requests\Question\QuestionIdRequest;
use App\Services\Question\QuestionService;
use Illuminate\Http\Request;

class QuestionController extends BaseCRUDController
{
     public function __construct(QuestionService $service)
     {
         $this->service = $service;
         $this->createRequest = CreateQuestionRequest::class;
         $this->idRequest = QuestionIdRequest::class;
         if (\request()->route()->getPrefix() === 'api/admin') {
             $this->middleware(['permission:Question'])->only(['store', 'destroy', 'closeOpenQuestion', 'index', 'get_one','indexPagination']);
         }
     }

    /** @noinspection PhpUnused */
    public function closeOpenQuestion($id){
        $data = app($this->idRequest)->validated();
        $res = $this->service->closeOpenQuestion($id);
        return $this->sendResponse(__('custom.Success'), $res);
    }
}
