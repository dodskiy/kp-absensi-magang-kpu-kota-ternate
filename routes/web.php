<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\InternController as AdminInternController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\Pembimbing\InternController as PembimbingInternController;
use App\Http\Controllers\Pembimbing\LeaveApprovalController;
use App\Http\Controllers\Pembimbing\LogbookController as PembimbingLogbookController;
use App\Http\Controllers\Peserta\AttendanceController;
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboardController;
use App\Http\Controllers\Peserta\LeaveRequestController;
use App\Http\Controllers\Peserta\LogbookController as PesertaLogbookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    if ($request->user()) {
        return redirect()->route($request->user()->dashboardRoute());
    }

    return redirect()->route('login');
});

Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/dashboard', [PesertaDashboardController::class, 'index'])->name('peserta.dashboard');
    Route::get('/absensi', [AttendanceController::class, 'index'])->name('peserta.absensi');
    Route::post('/absensi/masuk', [AttendanceController::class, 'checkIn'])->name('peserta.absensi.masuk');
    Route::post('/absensi/pulang', [AttendanceController::class, 'checkOut'])->name('peserta.absensi.pulang');
    Route::get('/riwayat', [AttendanceController::class, 'history'])->name('peserta.riwayat');
    Route::get('/izin', [LeaveRequestController::class, 'index'])->name('peserta.izin');
    Route::post('/izin', [LeaveRequestController::class, 'store'])->name('peserta.izin.store');
    Route::get('/logbook', [PesertaLogbookController::class, 'index'])->name('peserta.logbook');
    Route::post('/logbook', [PesertaLogbookController::class, 'store'])->name('peserta.logbook.store');
});

Route::middleware(['auth', 'role:pembimbing'])->prefix('pembimbing')->name('pembimbing.')->group(function () {
    Route::get('/dashboard', [PembimbingDashboardController::class, 'index'])->name('dashboard');
    Route::get('/peserta', [PembimbingInternController::class, 'index'])->name('peserta');
    Route::get('/izin', [LeaveApprovalController::class, 'index'])->name('izin');
    Route::post('/izin/{leaveRequest}/setujui', [LeaveApprovalController::class, 'approve'])->name('izin.approve');
    Route::post('/izin/{leaveRequest}/tolak', [LeaveApprovalController::class, 'reject'])->name('izin.reject');
    Route::get('/rekap', [PembimbingInternController::class, 'recap'])->name('rekap');
    Route::get('/logbook', [PembimbingLogbookController::class, 'index'])->name('logbook');
    Route::post('/logbook/{logbook}/catatan', [PembimbingLogbookController::class, 'addNote'])->name('logbook.note');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
    Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/peserta', [AdminInternController::class, 'index'])->name('peserta.index');
    Route::post('/peserta', [AdminInternController::class, 'store'])->name('peserta.store');
    Route::put('/peserta/{intern}', [AdminInternController::class, 'update'])->name('peserta.update');
    Route::delete('/peserta/{intern}', [AdminInternController::class, 'destroy'])->name('peserta.destroy');

    Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');

    Route::get('/hari-libur', [HolidayController::class, 'index'])->name('hari-libur.index');
    Route::post('/hari-libur', [HolidayController::class, 'store'])->name('hari-libur.store');
    Route::delete('/hari-libur/{holiday}', [HolidayController::class, 'destroy'])->name('hari-libur.destroy');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/koreksi', [ReportController::class, 'correctAttendance'])->name('laporan.koreksi');
    Route::get('/laporan/pdf', [ReportController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [ReportController::class, 'exportExcel'])->name('laporan.excel');

    Route::get('/log', [ActivityLogController::class, 'index'])->name('log.index');
});

Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile', [ProfileController::class, 'edit']);
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
