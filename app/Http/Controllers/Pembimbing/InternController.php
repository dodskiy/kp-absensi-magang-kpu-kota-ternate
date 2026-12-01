<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Intern;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InternController extends Controller
{
    public function index(Request $request): View
    {
        $today = now()->toDateString();
        $interns = Intern::where('supervisor_id', $request->user()->id)
            ->with(['user.attendances' => fn ($q) => $q->whereDate('date', $today)])
            ->paginate(15);

        return view('pembimbing.peserta', compact('interns'));
    }

    public function recap(Request $request): View
    {
        $supervisorId = $request->user()->id;
        $internList = Intern::where('supervisor_id', $supervisorId)->with('user')->get();
        $internUserIds = $internList->pluck('user_id');

        $month = $request->input('month', now()->format('Y-m'));
        $selectedUserId = $request->input('user_id');

        $query = Attendance::whereIn('user_id', $internUserIds)
            ->with('user.intern')
            ->orderByDesc('date');

        if ($selectedUserId && $internUserIds->contains((int) $selectedUserId)) {
            $query->where('user_id', $selectedUserId);
        }

        if ($month) {
            [$year, $m] = explode('-', $month);
            $query->whereYear('date', $year)->whereMonth('date', $m);
        }

        $attendances = $query->paginate(20)->withQueryString();

        return view('pembimbing.rekap', compact('attendances', 'internList', 'month', 'selectedUserId'));
    }
}
