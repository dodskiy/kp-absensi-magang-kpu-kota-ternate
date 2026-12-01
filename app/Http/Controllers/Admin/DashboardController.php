<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Intern;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $todayAttendances = Attendance::whereDate('date', $today)->get();

        $stats = [
            'total_peserta' => User::where('role', 'peserta')->where('is_active', true)->count(),
            'total_pembimbing' => User::where('role', 'pembimbing')->where('is_active', true)->count(),
            'hadir' => $todayAttendances->where('status', 'hadir')->count(),
            'terlambat' => $todayAttendances->where('status', 'terlambat')->count(),
            'izin_sakit' => $todayAttendances->whereIn('status', ['izin', 'sakit'])->count(),
            'alpha' => $todayAttendances->where('status', 'alpha')->count(),
            'pending_izin' => LeaveRequest::where('status', 'menunggu')->count(),
        ];

        $recentAttendances = Attendance::whereDate('date', $today)
            ->with('user.intern')
            ->orderByDesc('updated_at')
            ->take(10)
            ->get();

        $recentLogs = ActivityLog::with('user')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAttendances', 'recentLogs'));
    }
}
