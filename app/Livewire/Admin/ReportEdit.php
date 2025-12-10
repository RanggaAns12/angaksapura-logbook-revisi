<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\DailyReport;
use App\Models\ReportActivity;
use App\Models\ReportAttachment;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Carbon\Carbon;

#[Layout('components.layouts.admin')]
#[Title('Edit Laporan')]
class ReportEdit extends Component
{
    use WithFileUploads;

    public DailyReport $report;

    // Form properties
    public $report_date;
    public $handover_notes;
    public $status;

    // Dynamic Activity Inputs
    // Struktur array: ['id' => ID_Existing/null, 'time' => '', 'activity' => '', 'condition' => '', 'new_files' => []]
    public $activityInputs = []; 

    public function mount($id)
    {
        $this->report = DailyReport::with(['activities.attachments', 'user', 'location', 'shift'])->findOrFail($id);
        
        // Initialize form values
        $this->report_date = $this->report->report_date->format('Y-m-d');
        $this->handover_notes = $this->report->handover_notes;
        $this->status = $this->report->status;

        // Load existing activities into the inputs array
        foreach ($this->report->activities as $activity) {
            $this->activityInputs[] = [
                'id' => $activity->id, // Simpan ID untuk update
                'time' => Carbon::parse($activity->time)->format('H:i'),
                'activity' => $activity->activity,
                'condition' => $activity->condition_status,
                'new_files' => [], // Array kosong untuk upload file baru
                'existing_attachments' => $activity->attachments // Untuk display file lama
            ];
        }

        // Jika tidak ada aktivitas, tambahkan satu baris kosong
        if (empty($this->activityInputs)) {
            $this->addActivity();
        }
    }

    // Menambah baris aktivitas baru di form
    public function addActivity()
    {
        $this->activityInputs[] = [
            'id' => null, // Menandakan ini aktivitas baru
            'time' => '',
            'activity' => '',
            'condition' => 'Normal',
            'new_files' => [],
            'existing_attachments' => collect()
        ];
    }

    // Menghapus baris aktivitas dari form
    public function removeActivity($index)
    {
        // Jika aktivitas sudah ada di DB (punya ID), kita perlu menghapusnya saat save nanti.
        // Untuk kesederhanaan di sini, kita hapus dari array input saja dulu.
        // Jika ingin hapus permanen dari DB saat tombol 'hapus' diklik, perlu logika tambahan.
        // Cara paling aman: Tandai untuk dihapus, lalu hapus di method save().
        
        unset($this->activityInputs[$index]);
        $this->activityInputs = array_values($this->activityInputs); // Re-index array
    }

    public function save()
    {
        $this->validate([
            'report_date' => 'required|date',
            'handover_notes' => 'nullable|string',
            'status' => 'required|in:submitted,approved,revision_needed',
            'activityInputs.*.time' => 'required',
            'activityInputs.*.activity' => 'required|string|max:255',
            'activityInputs.*.condition' => 'required|in:Normal,Rusak,Perlu Perbaikan',
            'activityInputs.*.new_files.*' => 'nullable|file|max:10240', // Max 10MB per file
        ]);

        // 1. Update Data Utama Laporan
        $this->report->update([
            'report_date' => $this->report_date,
            'handover_notes' => $this->handover_notes,
            'status' => $this->status,
        ]);

        // 2. Proses Aktivitas (Update Existing & Create New)
        // Kita perlu melacak ID aktivitas yang ada di form untuk mengetahui mana yang dihapus dari DB
        $submittedActivityIds = [];

        foreach ($this->activityInputs as $input) {
            if (!empty($input['id'])) {
                // --- UPDATE EXISTING ACTIVITY ---
                $activity = ReportActivity::find($input['id']);
                if ($activity) {
                    $activity->update([
                        'time' => $input['time'],
                        'activity' => $input['activity'],
                        'condition_status' => $input['condition'],
                    ]);
                    $submittedActivityIds[] = $activity->id;
                    $this->processNewFiles($activity, $input['new_files']);
                }
            } else {
                // --- CREATE NEW ACTIVITY ---
                $newActivity = $this->report->activities()->create([
                    'time' => $input['time'],
                    'activity' => $input['activity'],
                    'condition_status' => $input['condition'],
                ]);
                $this->processNewFiles($newActivity, $input['new_files']);
            }
        }

        // 3. Hapus aktivitas yang ada di DB tapi tidak ada di form submission
        $activitiesToDelete = $this->report->activities()->whereNotIn('id', $submittedActivityIds)->get();
        foreach ($activitiesToDelete as $actToDelete) {
            // Hapus file fisiknya dulu
            foreach ($actToDelete->attachments as $att) {
                 Storage::disk('public')->delete($att->file_path);
            }
            $actToDelete->delete(); // Cascade delete attachments di DB (pastikan migration diset)
        }

        session()->flash('success', 'Laporan berhasil diperbarui.');
        return redirect()->route('admin.reports');
    }

    // Helper function untuk upload file baru
    private function processNewFiles(ReportActivity $activity, $newFiles)
    {
        if (empty($newFiles)) return;

        foreach ($newFiles as $file) {
            // Simpan file ke storage (folder 'attachments')
            $path = $file->store('attachments', 'public');
            
            // Buat record di database
            $activity->attachments()->create([
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getMimeType(),
            ]);
        }
    }

    public function render()
    {
        return view('livewire.admin.report-edit');
    }
}