<?php

namespace App\Modules\Auth\DTO;

use App\Models\User;

final readonly class AuthTokenData
{
    public function __construct(
        public User $user,
        public string $token,
    ) {}
}
