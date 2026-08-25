<?php

namespace App\Services;

use App\Repositories\CustomerServiceRepository;
use Illuminate\Support\Facades\Auth;

class CustomerSupportService
{
    public function __construct(private CustomerServiceRepository $repo) {}

    public function sendMessage(string $message): void
    {
        $this->repo->create([
            'user_id'     => Auth::id(),
            'employee_id' => null,
            'message'     => $message,
            'status'      => 'pending',
        ]);
    }

    public function getUserChat(): array
    {
        $messages = $this->repo->getByUserId(Auth::id());
        $chatMessages = [];
        foreach ($messages as $message) {
            $chatMessages[] = [
                'id'      => $message->id,
                'sender'  => 'user',
                'message' => $message->message,
                'sent_at' => $message->created_at->format('Y-m-d H:i:s'),
            ];
            if ($message->replay) {
                $chatMessages[] = [
                    'id'      => $message->id,
                    'sender'  => 'employee',
                    'message' => $message->replay,
                    'sent_at' => $message->updated_at->format('Y-m-d H:i:s'),
                ];
            }
        }
        return $chatMessages;
    }
}
