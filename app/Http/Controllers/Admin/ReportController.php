<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AttendanceExport;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Intern;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $attendances = $this->filteredQuery($request)
            ->paginate(20)
            ->withQueryString();

        $pesertaList = User::where('role', 'peserta')->orderBy('name')->get();
        $institutions = Intern::distinct()->orderBy('institution')->pluck('institution');

        return view('admin.laporan.index', compact('attendances', 'pesertaList', 'institutions'));
    }

    public function correctAttendance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:hadir,terlambat,izin,sakit,alpha'],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'note' => ['required', 'string', 'max:500'],
        ]);

        $targetUser = User::findOrFail($validated['user_id']);

        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'date' => $validated['date'],
            ],
            [
                'status' => $validated['status'],
                'check_in' => ! empty($validated['check_in']) ? $validated['check_in'].':00' : null,
                'check_out' => ! empty($validated['check_out']) ? $validated['check_out'].':00' : null,
                'note' => 'Koreksi Admin: '.$validated['note'],
            ]
        );

        ActivityLog::record(
            $request->user()->id,
            'attendance_corrected',
            "Koreksi absensi {$targetUser->name} tanggal {$validated['date']} menjadi {$attendance->statusLabel()}. Alasan: {$validated['note']}"
        );

        return back()->with('success', 'Koreksi absensi berhasil disimpan dan dicatat ke log aktivitas.');
    }

    public function exportPdf(Request $request)
    {
        $attendances = $this->filteredQuery($request)->get();
        $filters = $request->only(['start_date', 'end_date', 'status', 'institution']);

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('attendances', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('rekap-absensi-kpu-ternate-'.now()->format('Ymd').'.pdf');
    }

    public function exportExcel(Request $request)
    {
        $attendances = $this->filteredQuery($request)->get();

        return Excel::download(
            new AttendanceExport($attendances),
            'rekap-absensi-kpu-ternate-'.now()->format('Ymd').'.xlsx'
        );
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Attendance::with(['user.intern'])
            ->orderByDesc('date')
            ->orderBy('user_id');

        if ($startDate = $request->input('start_date')) {
            $query->whereDate('date', '>=', $startDate);
        }

        if ($endDate = $request->input('end_date')) {
            $query->whereDate('date', '<=', $endDate);
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($institution = $request->input('institution')) {
            $query->whereHas('user.intern', fn ($q) => $q->where('institution', $institution));
        }

        return $query;
    }
}
