<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\UserList;
use App\Livewire\Admin\DepartmentList;
use App\Livewire\Admin\ReportList;
//use App\Livewire\Admin\ReportDetail;
use App\Livewire\Admin\ReportEdit;
use App\Livewire\Admin\Rekapitulasi;
use App\Livewire\Admin\LocationList;
use App\Livewire\Admin\ShiftList;
use App\Livewire\Admin\Settings;
use App\Livewire\Logbook\CreateReport as StaffCreateReport;
use App\Livewire\Admin\CreateReport as AdminCreateReport;
use App\Livewire\Logbook\StaffDashboard;
use App\Livewire\Logbook\MyReports;
use App\Http\Controllers\ReportExportController;
use Illuminate\Support\Facades\Auth;

// Redirect halaman awal ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

// Logout Route (POST request)
Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // GROUP ADMIN (Menggunakan Middleware CheckRole yang Anda buat)
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', Dashboard::class)->name('dashboard');
        Route::get('/users', UserList::class)->name('users'); // Menu Pegawai
        Route::get('/reports/print-rekap', [ReportExportController::class, 'printRecap'])->name('reports.print-rekap');
        Route::get('/reports', ReportList::class)->name('reports'); // Menu Laporan Masuk
        //Route::get('/reports/{id}', ReportDetail::class)->name('reports.show');
        Route::get('/reports/{id}/edit', ReportEdit::class)->name('reports.edit');
        Route::get('/rekap', Rekapitulasi::class)->name('rekap'); // Menu Rekapitulasi
        Route::get('/departments', DepartmentList::class)->name('departments');
        Route::get('/locations', LocationList::class)->name('locations');
        Route::get('/shifts', ShiftList::class)->name('shifts');
        Route::get('/settings', Settings::class)->name('settings');
        Route::get('/create-report', AdminCreateReport::class)->name('create-report');
    });

    // GROUP STAFF
    Route::middleware(['auth', 'role:staff', 'maintenance'])->prefix('logbook')->name('logbook.')->group(function () {
        Route::get('/dashboard', \App\Livewire\Logbook\StaffDashboard::class)->name('dashboard');
        Route::get('/create', StaffCreateReport::class)->name('create');
        Route::get('/history', \App\Livewire\Logbook\MyReports::class)->name('history');
    });

    // Export Route (Bisa diakses Admin/Staff tergantung kebutuhan, di sini saya buka untuk auth user)
    Route::get('/report/export/{id}/{type}', [ReportExportController::class, 'export'])
        ->name('report.export');
});