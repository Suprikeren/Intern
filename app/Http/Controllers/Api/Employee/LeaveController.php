<?php

namespace App\Http\Controllers\Api\Employee;

use App\Http\Controllers\Controller;
use App\Services\LeaveService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Middleware\PermissionMiddleware;

class LeaveController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('leave.index'), only: ['index']),
            new Middleware(PermissionMiddleware::using('leave.store'), only: ['store']),
        ];
    }

    protected $leaveService;

    public function __construct(LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function index(Request $request)
    {
        // Ambil riwayat cuti user yang sedang login
        $history = $this->leaveService->getEmployeeLeaveHistory($request->user()->id);

        return response()->json([
            'message' => 'Riwayat cuti berhasil diambil',
            'data' => $history,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $leave = $this->leaveService->applyLeave($request->all(), $request->user()->id);

            return response()->json([
                'message' => 'Pengajuan cuti berhasil dikirim',
                'data' => $leave,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
