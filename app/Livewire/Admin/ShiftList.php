<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Shift;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class ShiftList extends Component
{
    use WithPagination;

    // Filter
    public $search = '';

    // Form Properties
    public $shiftId;
    public $name;
    public $start_time;
    public $end_time;

    // Modal Controls
    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $deleteId;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Ambil data shift + hitung penggunaan di laporan
        $shifts = Shift::withCount('dailyReports')
            ->where('name', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.shift-list', [
            'shifts' => $shifts
        ]);
    }

    // --- CRUD METHODS ---

    public function create()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $shift = Shift::findOrFail($id);
        $this->shiftId = $shift->id;
        $this->name = $shift->name;
        // Format jam untuk input time HTML5 (H:i)
        $this->start_time = Carbon::parse($shift->start_time)->format('H:i');
        $this->end_time = Carbon::parse($shift->end_time)->format('H:i');
        
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|different:start_time',
        ], [
            'name.required' => 'Nama shift wajib diisi.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.different' => 'Jam selesai tidak boleh sama dengan jam mulai.',
        ]);

        Shift::updateOrCreate(['id' => $this->shiftId], [
            'name' => $this->name,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ]);

        session()->flash('success', $this->shiftId ? 'Jadwal shift diperbarui.' : 'Jadwal shift baru ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function delete()
    {
        $shift = Shift::withCount('dailyReports')->find($this->deleteId);
        
        if ($shift) {
            if ($shift->daily_reports_count > 0) {
                session()->flash('error', 'Gagal! Shift ini digunakan dalam ' . $shift->daily_reports_count . ' laporan.');
            } else {
                $shift->delete();
                session()->flash('success', 'Jadwal shift berhasil dihapus.');
            }
        }
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->isDeleteModalOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->reset(['shiftId', 'name', 'start_time', 'end_time', 'deleteId']);
        $this->resetValidation();
    }
}