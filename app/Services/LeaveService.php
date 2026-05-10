<?php

namespace App\Services;


use App\Repositories\Interfaces\AuthRepositoryInterface;
use App\Repositories\Interfaces\LeaveRepositoryInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class LeaveService
{
    protected $leaveRepo;
    protected $userRepo;

    public function __construct(
        LeaveRepositoryInterface $leaveRepo,
        AuthRepositoryInterface $userRepo
    ) {
        $this->leaveRepo = $leaveRepo;
        $this->userRepo = $userRepo;
    }

    public function applyLeave(array $data, int $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            $user = $this->userRepo->findById($userId);

            $start = Carbon::parse($data['start_date']);
            $end = Carbon::parse($data['end_date']);

            $totalDays = $start->diffInDays($end) + 1;

            if ($totalDays <= 0) {
                throw new Exception("Tanggal akhir tidak boleh mendahului tanggal mulai.");
            }

            if ($user->leave_quota < $totalDays) {
                throw new Exception("Jatah cuti tidak cukup. Sisa kuota: {$user->leave_quota}, permintaan: {$totalDays} hari.");
            }


            $leaveData = array_merge($data, [
                'user_id' => $userId,
                'status' => 'pending'
            ]);
            $leave = $this->leaveRepo->create($leaveData);

            $user->update([
                'leave_quota' => $user->leave_quota - $totalDays
            ]);

            return $leave;
        });
    }

    public function getEmployeeLeaveHistory(int $userId)
    {
        return $this->leaveRepo->getByUserId($userId);
    }

    public function getAllLeaves()
    {
        return $this->leaveRepo->getAllWithUser();
    }

    public function updateLeaveStatus(int $id, string $status)
    {
        return $this->leaveRepo->updateStatus($id, $status);
    }
}
