<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Intern;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $supervisorId = $request->user()->id;
        $today = now()->toDateString();

        $internUserIds = Intern::where('supervisor_id', $supervisorId)->pluck('user_id');

        $todayAttendances = Attendance::whereIn('user_id', $internUserIds)
            ->whereDate('date', $today)
            ->get();

        $stats = [
            'total_peserta' => $internUserIds->count(),
            'hadir' => $todayAttendances->where('status', 'hadir')->count(),
            'terlambat' => $todayAttendances->where('status', 'terlambat')->count(),
            'izin_sakit' => $todayAttendances->whereIn('status', ['izin', 'sakit'])->count(),
            'alpha' => $todayAttendances->where('status', 'alpha')->count(),
        ];

        $pendingLeaves = LeaveRequest::whereIn('user_id', $internUserIds)
            ->where('status', 'menunggu')
            ->with('user')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $interns = Intern::where('supervisor_id', $supervisorId)
            ->with(['user.attendances' => fn ($q) => $q->whereDate('date', $today)])
            ->get();

        return view('pembimbing.dashboard', compact('stats', 'pendingLeaves', 'interns'));
    }
}
