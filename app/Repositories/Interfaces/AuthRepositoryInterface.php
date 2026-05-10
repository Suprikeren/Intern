<?php


namespace App\Repositories\Interfaces;

interface AuthRepositoryInterface {
    public function findById(int $id);
    public function findByEmail(string $email);
    public function create(array $data);
    public function findByGoogleId(string $googleId);
}
