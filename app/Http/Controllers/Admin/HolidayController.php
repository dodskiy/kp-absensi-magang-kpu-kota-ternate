<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Holiday;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HolidayController extends Controller
{
    public function index(): View
    {
        $holidays = Holiday::orderByDesc('date')->paginate(15);

        return view('admin.hari_libur.index', compact('holidays'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'unique:holidays,date'],
            'description' => ['required', 'string', 'max:150'],
        ]);

        $holiday = Holiday::create($validated);

        ActivityLog::record($request->user()->id, 'holiday_created', "Menambahkan hari libur {$holiday->date->toDateString()} ({$holiday->description}).");

        return redirect()->route('admin.hari-libur.index')->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function destroy(Request $request, Holiday $holiday): RedirectResponse
    {
        $desc = "{$holiday->date->toDateString()} ({$holiday->description})";
        $holiday->delete();

        ActivityLog::record($request->user()->id, 'holiday_deleted', "Menghapus hari libur {$desc}.");

        return redirect()->route('admin.hari-libur.index')->with('success', 'Hari libur dihapus.');
    }
}
