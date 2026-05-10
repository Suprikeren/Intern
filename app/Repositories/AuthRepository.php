<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\AuthRepositoryInterface;

class AuthRepository implements AuthRepositoryInterface
{
    protected $model;
    public function __construct(User $user)
    {
        $this->model = $user;
    }
    public function findById(int $id)
    {
        return $this->model->findOrFail($id);
    }
    public function findByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }

    public function create(array $data)
    {
        return User::create($data);
    }
    public function findByGoogleId(string $googleId)
    {
        return User::where('google_id', $googleId)->first();
    }
}
