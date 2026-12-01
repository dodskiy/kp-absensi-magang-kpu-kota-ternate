<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\OfficeSetting;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request, AttendanceService $attendanceService): View
    {
        $user = $request->user();
        $today = now();
        $settings = OfficeSetting::current();

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today->toDateString())
            ->first();

        $isWorkingDay = $attendanceService->isWorkingDay($today, $settings);

        return view('peserta.absensi', compact('todayAttendance', 'settings', 'isWorkingDay'));
    }

    public function checkIn(Request $request, AttendanceService $attendanceService): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $attendance = $attendanceService->checkIn(
            $request->user(),
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null,
            $request->file('photo')
        );

        return redirect()->route('peserta.absensi')->with(
            'success',
            'Absen masuk berhasil dicatat pada '.$attendance->check_in.' WIT (Status: '.$attendance->statusLabel().').'
        );
    }

    public function checkOut(Request $request, AttendanceService $attendanceService): RedirectResponse
    {
        $attendance = $attendanceService->checkOut($request->user());

        return redirect()->route('peserta.absensi')->with(
            'success',
            'Absen pulang berhasil dicatat pada '.$attendance->check_out.' WIT.'
        );
    }

    public function history(Request $request): View
    {
        $month = $request->input('month', now()->format('Y-m'));
        $date = $request->input('date');

        $query = Attendance::where('user_id', $request->user()->id)
            ->orderByDesc('date');

        if ($date) {
            $query->whereDate('date', $date);
        } elseif ($month) {
            [$year, $m] = explode('-', $month);
            $query->whereYear('date', $year)->whereMonth('date', $m);
        }

        $attendances = $query->paginate(15)->withQueryString();

        return view('peserta.riwayat', compact('attendances', 'month', 'date'));
    }
}
