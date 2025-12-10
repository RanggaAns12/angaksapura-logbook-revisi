<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads; // Wajib untuk upload file
use App\Models\DailyReport;
use App\Models\Shift;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class CreateReport extends Component
{
    use WithFileUploads; // Trait Upload

    // Form Properties
    public $report_date;
    public $shift_id;
    public $location_id;
    public $handover_notes;

    // Dynamic Activities (termasuk file)
    public $activities = [];

    public function mount()
    {
        $this->report_date = now()->format('Y-m-d');
        // Inisialisasi 1 baris
        $this->addActivityRow();
    }

    public function addActivityRow()
    {
        $this->activities[] = [
            'time' => now()->format('H:i'),
            'activity' => '',
            'condition_status' => 'Normal',
            'file' => null, // Placeholder untuk file upload
            'file_preview' => null // Placeholder preview (opsional)
        ];
    }

    public function removeActivityRow($index)
    {
        unset($this->activities[$index]);
        $this->activities = array_values($this->activities);
    }

    public function save()
    {
        $this->validate([
            'report_date' => 'required|date',
            'shift_id' => 'required',
            'location_id' => 'required',
            'activities.*.activity' => 'required',
            'activities.*.file' => 'nullable|file|max:10240', // Max 10MB
        ]);

        DB::transaction(function () {
            // 1. Simpan Header Laporan
            $report = DailyReport::create([
                'user_id' => Auth::id(),
                'report_date' => $this->report_date,
                'shift_id' => $this->shift_id,
                'location_id' => $this->location_id,
                'handover_notes' => $this->handover_notes,
                'status' => 'approved', // Admin langsung approved
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            // 2. Simpan Detail & File
            foreach ($this->activities as $item) {
                $activity = $report->activities()->create([
                    'time' => $item['time'],
                    'activity' => $item['activity'],
                    'condition_status' => $item['condition_status'],
                ]);

                // Proses Upload jika ada file
                if (isset($item['file']) && $item['file']) {
                    $path = $item['file']->store('attachments', 'public');
                    
                    $activity->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $item['file']->getClientOriginalName(),
                        'mime_type' => $item['file']->getMimeType(),
                    ]);
                }
            }
        });

        session()->flash('success', 'Laporan Operasional berhasil dibuat.');
        return redirect()->route('admin.reports');
    }

    public function render()
    {
        return view('livewire.admin.create-report', [
            'shifts' => Shift::all(),
            'locations' => Location::all(),
        ]);
    }
}