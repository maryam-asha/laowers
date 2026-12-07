<?php

namespace App\Http\Controllers\Comment;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\CommentIdRequest;
use App\Http\Requests\Comment\CreateCommentRequest;
use App\Services\Comment\CommentService;
use Illuminate\Http\Request;

class CommentController extends BaseCRUDController
{
    public function __construct(CommentService $service)
    {
        $this->service = $service;
        $this->idRequest = CommentIdRequest::class;
        $this->createRequest = CreateCommentRequest::class;
    }


}
