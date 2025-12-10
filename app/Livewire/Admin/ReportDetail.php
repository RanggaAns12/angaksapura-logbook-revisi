<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\DailyReport;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.admin')]
#[Title('Detail Laporan Operasional')]
class ReportDetail extends Component
{
    public DailyReport $report;

    /**
     * Dijalankan saat halaman pertama kali dimuat.
     * Mengambil data laporan berdasarkan ID dari URL.
     */
    public function mount($id)
    {
        // 1. Cari laporan berdasarkan ID
        // 2. Load relasi yang dibutuhkan agar hemat query (Eager Loading)
        $this->report = DailyReport::with([
            'user',                     // Data petugas pelapor
            'location',                 // Data lokasi
            'shift',                    // Data shift
            'activities.attachments',   // Aktivitas beserta foto buktinya
            'approver'                  // Data supervisor yang menyetujui (jika ada)
        ])->findOrFail($id);
    }

    /**
     * Logika untuk menyetujui laporan.
     */
    public function approve()
    {
        // Cek keamanan: Jika sudah diapprove, jangan proses lagi
        if ($this->report->status === 'approved') {
            return;
        }

        // Update database
        $this->report->update([
            'status' => 'approved',
            'approved_by' => Auth::id(), // Simpan ID admin yang login
            'approved_at' => now()       // Simpan waktu persetujuan
        ]);

        // Kirim pesan sukses ke tampilan
        session()->flash('success', 'Laporan berhasil DISETUJUI.');
    }

    /**
     * Logika untuk menolak/mengembalikan laporan (Revisi).
     */
    public function reject()
    {
        // Cek keamanan: Jika sudah status revisi, jangan proses lagi
        if ($this->report->status === 'revision_needed') {
            return;
        }

        // Update database
        $this->report->update([
            'status' => 'revision_needed',
            // Kita bisa kosongkan approved_by/at jika sebelumnya sudah diapprove lalu direvisi ulang
            'approved_by' => null,
            'approved_at' => null
        ]);

        // Kirim pesan sukses ke tampilan
        session()->flash('success', 'Laporan dikembalikan untuk REVISI.');
    }

    /**
     * Render tampilan blade.
     */
    public function render()
    {
        return view('livewire.admin.report-detail');
    }
}