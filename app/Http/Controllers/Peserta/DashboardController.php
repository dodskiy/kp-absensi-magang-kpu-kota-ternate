<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\OfficeSetting;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, AttendanceService $attendanceService): View
    {
        $user = $request->user();
        $today = now();
        $settings = OfficeSetting::current();

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today->toDateString())
            ->first();

        $monthlyAttendances = Attendance::where('user_id', $user->id)
            ->whereYear('date', $today->year)
            ->whereMonth('date', $today->month)
            ->get();

        $summary = [
            'hadir' => $monthlyAttendances->where('status', 'hadir')->count(),
            'terlambat' => $monthlyAttendances->where('status', 'terlambat')->count(),
            'izin' => $monthlyAttendances->whereIn('status', ['izin', 'sakit'])->count(),
            'alpha' => $monthlyAttendances->where('status', 'alpha')->count(),
        ];

        $pendingLeaves = LeaveRequest::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->count();

        $recentAttendances = Attendance::where('user_id', $user->id)
            ->orderByDesc('date')
            ->take(5)
            ->get();

        $isWorkingDay = $attendanceService->isWorkingDay($today, $settings);

        return view('peserta.dashboard', compact(
            'user',
            'todayAttendance',
            'summary',
            'pendingLeaves',
            'settings',
            'isWorkingDay',
            'recentAttendances'
        ));
    }
}
