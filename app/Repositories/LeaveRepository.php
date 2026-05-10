<?php

namespace App\Repositories;


use App\Repositories\Interfaces\LeaveRepositoryInterface;
use App\Models\Leave;

class LeaveRepository implements LeaveRepositoryInterface
{
    protected $model;

    public function __construct(Leave $leave)
    {
        $this->model = $leave;
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function findById(int $id)
    {
        return $this->model->with('user')->find($id);
    }

    public function getByUserId(int $userId)
    {
        return $this->model->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getAllWithUser()
    {
        return $this->model->with('user')->orderBy('created_at', 'desc')->get();
    }

    public function updateStatus(int $id, string $status)
    {
        $leave = $this->model->findOrFail($id);
        $leave->update(['status' => $status]);
        return $leave;
    }
}
