<?php

namespace App\Livewire\Logbook;

use Livewire\Component;
use Livewire\WithFileUploads; // 1. Import Trait Upload
use App\Models\DailyReport;
use App\Models\Shift;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class CreateReport extends Component
{
    use WithFileUploads; // 2. Gunakan Trait

    public $report_date;
    public $shift_id;
    public $location_id;
    public $handover_notes;

    public $activities = [];
    
    // Dropdowns
    public $shifts;
    public $locations;

    public function mount()
    {
        $this->report_date = now()->format('Y-m-d');
        $this->shifts = Shift::all();
        $this->locations = Location::all();
        $this->addActivityRow();
    }

    public function addActivityRow()
    {
        $this->activities[] = [
            'time' => now()->format('H:i'),
            'activity' => '',
            'condition_status' => 'Normal',
            'file' => null, // 3. Siapkan slot file
        ];
    }

    public function removeActivityRow($index)
    {
        unset($this->activities[$index]);
        $this->activities = array_values($this->activities);
    }

    public function save()
    {
        // 4. Update Validasi
        $this->validate([
            'report_date' => 'required|date',
            'shift_id' => 'required',
            'location_id' => 'required',
            'handover_notes' => 'required|min:10',
            'activities' => 'required|array|min:1',
            'activities.*.time' => 'required',
            'activities.*.activity' => 'required|string',
            'activities.*.condition_status' => 'required',
            'activities.*.file' => 'nullable|image|max:10048', // Maks 2MB, gambar
        ], [
            'activities.*.activity.required' => 'Deskripsi aktivitas wajib diisi.',
            'activities.*.file.image' => 'File harus berupa gambar.',
            'activities.*.file.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $exists = DailyReport::where('user_id', Auth::id())
                    ->where('report_date', $this->report_date)
                    ->where('shift_id', $this->shift_id)
                    ->exists();

        if ($exists) {
            $this->addError('shift_id', 'Anda sudah membuat laporan untuk Shift ini di tanggal tersebut.');
            return;
        }

        DB::transaction(function () {
            $report = DailyReport::create([
                'user_id' => Auth::id(),
                'report_date' => $this->report_date,
                'shift_id' => $this->shift_id,
                'location_id' => $this->location_id,
                'handover_notes' => $this->handover_notes,
                'status' => 'submitted',
            ]);

            foreach ($this->activities as $item) {
                // A. Simpan Aktivitas
                $activity = $report->activities()->create([
                    'time' => $item['time'],
                    'activity' => $item['activity'],
                    'condition_status' => $item['condition_status'],
                ]);

                // B. Simpan File Jika Ada
                if (isset($item['file']) && $item['file']) {
                    // Simpan ke storage/app/public/attachments
                    $path = $item['file']->store('attachments', 'public');
                    
                    // Simpan ke tabel report_attachments
                    // Pastikan Anda sudah membuat tabel report_attachments sesuai model
                    $activity->attachments()->create([
                        'file_path' => $path,
                        // Jika di database ada kolom file_name atau file_type, tambahkan di sini
                    ]);
                }
            }
        });

        session()->flash('message', 'Laporan Operasional berhasil disimpan!');
        return redirect()->route('logbook.create');
    }

    public function render()
    {
        return view('livewire.logbook.create-report');
    }
}