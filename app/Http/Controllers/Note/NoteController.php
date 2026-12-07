<?php

namespace App\Http\Controllers\Note;

use App\Http\Controllers\BaseCRUDController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Note\CreateNoteRequest;
use App\Services\Note\NoteService;
use Illuminate\Http\Request;

class NoteController extends BaseCRUDController
{
    public function __construct(NoteService $service)
    {
        $this->service = $service;
        $this->createRequest = CreateNoteRequest::class;
        if (\request()->route()->getPrefix() === 'api/admin') {
            $this->middleware(['permission:Note'])->only(['index', 'indexPagination', 'get_one', 'destroy']);
        }
    }

}
