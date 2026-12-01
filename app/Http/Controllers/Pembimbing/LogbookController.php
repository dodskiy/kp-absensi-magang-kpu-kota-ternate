<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Intern;
use App\Models\Logbook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogbookController extends Controller
{
    public function index(Request $request): View
    {
        $internUserIds = Intern::where('supervisor_id', $request->user()->id)->pluck('user_id');

        $logbooks = Logbook::whereIn('user_id', $internUserIds)
            ->with('user.intern')
            ->orderByDesc('date')
            ->paginate(15);

        return view('pembimbing.logbook', compact('logbooks'));
    }

    public function addNote(Request $request, Logbook $logbook): RedirectResponse
    {
        $isSupervised = Intern::where('supervisor_id', $request->user()->id)
            ->where('user_id', $logbook->user_id)
            ->exists();

        if (! $isSupervised) {
            abort(403, 'Anda bukan pembimbing dari peserta ini.');
        }

        $validated = $request->validate([
            'supervisor_note' => ['required', 'string', 'max:1000'],
        ]);

        $logbook->update([
            'supervisor_note' => $validated['supervisor_note'],
        ]);

        return redirect()->route('pembimbing.logbook')->with('success', 'Catatan pembimbing berhasil disimpan.');
    }
}
