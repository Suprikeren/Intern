<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\LeaveService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

class LeaveController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('leave.index'), only: ['index']),
            new Middleware(PermissionMiddleware::using('leave.approve'), only: ['updateStatus']),
            new Middleware(PermissionMiddleware::using('leave.reject'), only: ['updateStatus']),
        ];
    }
    protected $leaveService;

    public function __construct(LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function index()
    {
        $leaves = $this->leaveService->getAllLeaves();
        return response()->json([
            'message' => 'Semua data cuti berhasil diambil',
            'data' => $leaves
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        try {
            $leave = $this->leaveService->updateLeaveStatus($id, $request->status);
            return response()->json([
                'message' => "Status cuti berhasil diupdate menjadi {$request->status}",
                'data' => $leave
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
