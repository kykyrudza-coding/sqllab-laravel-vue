<?php

namespace App\Modules\Auth\Services;

use App\Models\User;
use App\Modules\Auth\DTO\AuthTokenData;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): AuthTokenData
    {
        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return new AuthTokenData(
            user: $user,
            token: $user->createToken('api')->plainTextToken,
        );
    }

    /**
     * @throws AuthenticationException
     */
    public function login(string $email, string $password): AuthTokenData
    {
        $user = User::query()
            ->where('email', $email)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new AuthenticationException('Invalid credentials.');
        }

        return new AuthTokenData(
            user: $user,
            token: $user->createToken('api')->plainTextToken,
        );
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()
            ->delete();
    }
}
