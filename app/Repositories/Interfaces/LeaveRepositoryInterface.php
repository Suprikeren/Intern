<?php

namespace App\Repositories\Interfaces;

interface LeaveRepositoryInterface
{
    public function create(array $data);
    public function findById(int $id);
    public function getByUserId(int $userId);
    public function getAllWithUser(); //untuk admin melihat semua cuti dengan data user
    public function updateStatus(int $id, string $status);
}
