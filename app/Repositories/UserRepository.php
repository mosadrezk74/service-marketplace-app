<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function create(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findByPhone(string $phone): ?User
    {
        return User::where('phone', $phone)->first();
    }

    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    public function setVerifiedEmail(User $user, bool $isVerified = true): bool
    {
        return $user->update(['is_verified_email' => $isVerified]);
    }

    public function setLastActive(User $user, ?\DateTimeInterface $time = null): bool
    {
        return $user->update(['last_active_at' => $time ? $time : now()]);
    }

    public function findByFirebaseUid(string $firebaseUid): ?User
    {
        return User::where('firebase_uid', $firebaseUid)->first();
    }
}
