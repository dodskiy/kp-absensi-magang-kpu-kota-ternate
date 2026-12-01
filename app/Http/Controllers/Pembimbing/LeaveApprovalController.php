<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Intern;
use App\Models\LeaveRequest;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $internUserIds = Intern::where('supervisor_id', $request->user()->id)->pluck('user_id');

        $leaveRequests = LeaveRequest::whereIn('user_id', $internUserIds)
            ->with(['user.intern', 'approver'])
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('pembimbing.izin', compact('leaveRequests'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest, AttendanceService $attendanceService): RedirectResponse
    {
        $this->authorizeSupervisor($request, $leaveRequest);

        $leaveRequest->update([
            'status' => 'disetujui',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        $attendanceService->syncApprovedLeave($leaveRequest);

        ActivityLog::record(
            $request->user()->id,
            'leave_approved',
            "Menyetujui pengajuan {$leaveRequest->type} untuk {$leaveRequest->user->name} ({$leaveRequest->start_date->toDateString()} s/d {$leaveRequest->end_date->toDateString()})."
        );

        return redirect()->route('pembimbing.izin')->with('success', 'Pengajuan izin/sakit disetujui dan rekap absensi diperbarui.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorizeSupervisor($request, $leaveRequest);

        $leaveRequest->update([
            'status' => 'ditolak',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        ActivityLog::record(
            $request->user()->id,
            'leave_rejected',
            "Menolak pengajuan {$leaveRequest->type} untuk {$leaveRequest->user->name}."
        );

        return redirect()->route('pembimbing.izin')->with('success', 'Pengajuan izin/sakit ditolak.');
    }

    private function authorizeSupervisor(Request $request, LeaveRequest $leaveRequest): void
    {
        $isSupervised = Intern::where('supervisor_id', $request->user()->id)
            ->where('user_id', $leaveRequest->user_id)
            ->exists();

        if (! $isSupervised) {
            abort(403, 'Anda bukan pembimbing dari peserta ini.');
        }
    }
}
