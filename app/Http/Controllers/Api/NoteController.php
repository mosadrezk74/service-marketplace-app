<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Services\NoteService;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function __construct(private NoteService $noteService) {}

    public function store(StoreNoteRequest $request)
    {
        $validated = $request->validated();

        $this->noteService->createNote(Auth::user(), $validated['content']);

        return api_success();
    }
}
