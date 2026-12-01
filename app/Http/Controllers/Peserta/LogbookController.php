<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogbookController extends Controller
{
    public function index(Request $request): View
    {
        $logbooks = Logbook::where('user_id', $request->user()->id)
            ->orderByDesc('date')
            ->paginate(10);

        $todayLogbook = Logbook::where('user_id', $request->user()->id)
            ->whereDate('date', now()->toDateString())
            ->first();

        return view('peserta.logbook', compact('logbooks', 'todayLogbook'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'activity' => ['required', 'string', 'max:2000'],
        ]);

        Logbook::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'date' => $validated['date'],
            ],
            [
                'activity' => $validated['activity'],
            ]
        );

        return redirect()->route('peserta.logbook')->with('success', 'Logbook kegiatan berhasil disimpan.');
    }
}
