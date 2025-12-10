<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Location;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class LocationList extends Component
{
    use WithPagination;

    // Filter
    public $search = '';

    // Form Properties
    public $locId;
    public $name;
    public $area_code;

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
        // Ambil data lokasi + hitung jumlah laporan terkait
        $locations = Location::withCount('dailyReports')
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('area_code', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.location-list', [
            'locations' => $locations
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $loc = Location::findOrFail($id);
        $this->locId = $loc->id;
        $this->name = $loc->name;
        $this->area_code = $loc->area_code;
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'area_code' => 'required|string|max:20|unique:locations,area_code,' . $this->locId,
        ], [
            'name.required' => 'Nama lokasi wajib diisi.',
            'area_code.required' => 'Kode area wajib diisi.',
            'area_code.unique' => 'Kode area ini sudah digunakan.',
        ]);

        Location::updateOrCreate(['id' => $this->locId], [
            'name' => $this->name,
            'area_code' => strtoupper($this->area_code),
        ]);

        session()->flash('success', $this->locId ? 'Lokasi berhasil diperbarui.' : 'Lokasi baru ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function delete()
    {
        $loc = Location::withCount('dailyReports')->find($this->deleteId);
        
        if ($loc) {
            // Opsional: Cek apakah sudah ada laporan dari lokasi ini
            if ($loc->daily_reports_count > 0) {
                session()->flash('error', 'Gagal! Lokasi ini memiliki ' . $loc->daily_reports_count . ' riwayat laporan.');
            } else {
                $loc->delete();
                session()->flash('success', 'Lokasi berhasil dihapus.');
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
        $this->reset(['locId', 'name', 'area_code', 'deleteId']);
        $this->resetValidation();
    }
}