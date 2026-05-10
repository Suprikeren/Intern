<?php

namespace App\Services;

use App\Repositories\Interfaces\AuthRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    protected $authRepo;

    public function __construct(AuthRepositoryInterface $authRepo)
    {
        $this->authRepo = $authRepo;
    }

    public function register(array $data)
    {

        $data['password'] = Hash::make($data['password']);
        $data['leave_quota'] = 12;

        $user = $this->authRepo->create($data);

        $user->assignRole('employee');

        return $user;
    }

    public function login(array $credentials)
    {
        $user = $this->authRepo->findByEmail($credentials['email']);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw new Exception('Kredensial yang Anda masukkan salah.');
        }

        return [
            'token' => $user->createToken('auth_token')->plainTextToken,
            'user' => $user,
        ];
    }

    public function loginOAuth($googleUser)
    {
        $user = $this->authRepo->findByGoogleId($googleUser->getId());

        if (!$user) {
            $user = $this->authRepo->findByEmail($googleUser->getEmail());
        }

        if (!$user) {
            $user = $this->authRepo->create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password' => null,
                'leave_quota' => 12
            ]);

            $user->assignRole('employee');
        } else {
            if (!$user->google_id) {
                $user->update(['google_id' => $googleUser->getId()]);
            }
        }

        return [
            'token' => $user->createToken('auth_token')->plainTextToken,
            'user' => $user
        ];
    }
}
