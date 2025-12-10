<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\DailyReport;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.admin')]
#[Title('Arsip Laporan PDF')]
class Rekapitulasi extends Component
{
    use WithPagination;

    public $startDate;
    public $endDate;
    public $search = '';

    public function mount()
    {
        // Default: Bulan ini
        $this->startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    // Reset halaman ke 1 jika filter berubah
    public function updatedStartDate() { $this->resetPage(); }
    public function updatedEndDate() { $this->resetPage(); }
    public function updatedSearch() { $this->resetPage(); }

    public function render()
    {
        // Query Laporan berdasarkan filter
        $reports = DailyReport::with(['user', 'location', 'shift'])
            ->whereBetween('report_date', [$this->startDate, $this->endDate])
            ->when($this->search, function($q) {
                $q->whereHas('user', function($u) {
                    $u->where('name', 'like', '%' . $this->search . '%');
                })->orWhereHas('location', function($l) {
                    $l->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->latest('report_date')
            ->paginate(12); // Tampilkan 12 file per halaman (Grid 3x4 atau 4x3)

        // Hitung ringkasan kecil untuk header (opsional, biar tidak kosong banget)
        $totalCount = DailyReport::whereBetween('report_date', [$this->startDate, $this->endDate])->count();

        return view('livewire.admin.rekapitulasi', [
            'reports' => $reports,
            'totalCount' => $totalCount
        ]);
    }
}