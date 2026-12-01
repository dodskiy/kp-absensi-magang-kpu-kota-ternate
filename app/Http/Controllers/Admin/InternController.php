<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Intern;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InternController extends Controller
{
    public function index(Request $request): View
    {
        $query = Intern::with(['user', 'supervisor'])->orderByDesc('created_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nim_nis', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $interns = $query->paginate(15)->withQueryString();
        $supervisors = User::where('role', 'pembimbing')->where('is_active', true)->orderBy('name')->get();

        return view('admin.peserta.index', compact('interns', 'supervisors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'username' => ['nullable', 'string', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'supervisor_id' => ['nullable', 'exists:users,id'],
            'nim_nis' => ['required', 'string', 'max:30'],
            'institution' => ['required', 'string', 'max:150'],
            'major' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'] ?: $validated['nim_nis'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'peserta',
                'is_active' => true,
            ]);

            Intern::create([
                'user_id' => $user->id,
                'supervisor_id' => $validated['supervisor_id'] ?: null,
                'nim_nis' => $validated['nim_nis'],
                'institution' => $validated['institution'],
                'major' => $validated['major'],
                'phone' => $validated['phone'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
            ]);

            ActivityLog::record($request->user()->id, 'intern_created', "Menambahkan peserta magang {$user->name} ({$validated['institution']}).");
        });

        return redirect()->route('admin.peserta.index')->with('success', 'Peserta magang berhasil ditambahkan.');
    }

    public function update(Request $request, Intern $intern): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($intern->user_id)],
            'supervisor_id' => ['nullable', 'exists:users,id'],
            'nim_nis' => ['required', 'string', 'max:30'],
            'institution' => ['required', 'string', 'max:150'],
            'major' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $intern, $request) {
            $intern->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $intern->update([
                'supervisor_id' => $validated['supervisor_id'] ?: null,
                'nim_nis' => $validated['nim_nis'],
                'institution' => $validated['institution'],
                'major' => $validated['major'],
                'phone' => $validated['phone'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
            ]);

            ActivityLog::record($request->user()->id, 'intern_updated', "Memperbarui data peserta {$intern->user->name}.");
        });

        return redirect()->route('admin.peserta.index')->with('success', 'Data peserta magang diperbarui.');
    }

    public function destroy(Request $request, Intern $intern): RedirectResponse
    {
        $name = $intern->user->name;
        $intern->user->delete();

        ActivityLog::record($request->user()->id, 'intern_deleted', "Menghapus peserta magang {$name}.");

        return redirect()->route('admin.peserta.index')->with('success', 'Peserta magang berhasil dihapus.');
    }
}
