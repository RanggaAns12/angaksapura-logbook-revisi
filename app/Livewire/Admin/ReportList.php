<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\DailyReport;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')] 
class ReportList extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';

    // Modal Handover
    public $isHandoverModalOpen = false;
    public $selectedHandoverNotes = '';
    public $selectedReportId = null;

    // Modal Delete
    public $isDeleteModalOpen = false;
    public $deleteId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    // --- FUNGSI DETAIL HANDOVER ---
    public function showHandover($id)
    {
        $report = DailyReport::findOrFail($id);
        $this->selectedReportId = $report->id;
        $this->selectedHandoverNotes = $report->handover_notes ?? 'Tidak ada catatan handover.';
        $this->isHandoverModalOpen = true;
    }

    public function closeHandoverModal()
    {
        $this->isHandoverModalOpen = false;
        $this->selectedHandoverNotes = '';
    }

    // --- FUNGSI DELETE ---
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function delete()
    {
        $report = DailyReport::with('activities.attachments')->find($this->deleteId);

        if ($report) {
            // Hapus file fisik dulu
            foreach ($report->activities as $activity) {
                foreach ($activity->attachments as $attachment) {
                    if (Storage::disk('public')->exists($attachment->file_path)) {
                        Storage::disk('public')->delete($attachment->file_path);
                    }
                }
            }
            // Hapus data di DB (Cascade delete akan menangani child records jika diset di migration, 
            // tapi manual delete activities lebih aman jika tidak)
            $report->delete();
            
            session()->flash('success', 'Laporan berhasil dihapus permanen.');
        }

        $this->isDeleteModalOpen = false;
        $this->deleteId = null;
    }

    public function cancelDelete()
    {
        $this->isDeleteModalOpen = false;
        $this->deleteId = null;
    }

    // --- APPROVAL ---
    public function approve($id)
    {
        $report = DailyReport::findOrFail($id);
        if ($report->status === 'approved') return;

        $report->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);
        
        session()->flash('success', 'Laporan berhasil disetujui.');
    }

    public function reject($id)
    {
        $report = DailyReport::findOrFail($id);
        if ($report->status === 'revision_needed') return;

        $report->update(['status' => 'revision_needed']); 
        session()->flash('success', 'Laporan dikembalikan untuk revisi.');
    }

    public function render()
    {
        $reports = DailyReport::with(['user', 'location', 'shift', 'activities.attachments'])
            ->when($this->filterStatus, function($q) {
                $q->where('status', $this->filterStatus);
            })
            ->when($this->search, function($q) {
                $q->where(function($subQuery) {
                    $subQuery->whereHas('user', function($u) {
                        $u->where('name', 'like', '%'.$this->search.'%');
                    })
                    ->orWhereHas('location', function($l) {
                        $l->where('name', 'like', '%'.$this->search.'%');
                    });
                });
            })
            ->latest('report_date')
            ->latest('created_at')
            ->paginate(10);

        return view('livewire.admin.report-list', compact('reports'));
    }
}