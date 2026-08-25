<?php

namespace App\Repositories;

use App\Models\Note;
use App\Models\User;

class NoteRepository
{
    public function create(User $user, string $content): Note
    {
        return Note::create([
            'content' => $content,
            'user_id' => $user->id,
        ]);
    }
}
