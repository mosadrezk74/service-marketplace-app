<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\NoteRepository;

class NoteService
{
    public function __construct(private NoteRepository $noteRepository) {}

    public function createNote(User $user, string $content): void
    {
        $this->noteRepository->create($user, $content);
    }
}
