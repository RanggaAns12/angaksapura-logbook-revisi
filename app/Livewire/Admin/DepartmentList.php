<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Department;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class DepartmentList extends Component
{
    use WithPagination;

    // Filter & Search
    public $search = '';

    // Form Properties
    public $deptId;
    public $name;
    public $code;

    // Modal Controls
    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $deleteId;

    // Reset pagination saat search berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Mengambil data departemen + menghitung jumlah user di dalamnya
        $departments = Department::withCount('users')
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('code', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.department-list', [
            'departments' => $departments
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
        $dept = Department::findOrFail($id);
        $this->deptId = $dept->id;
        $this->name = $dept->name;
        $this->code = $dept->code;
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:departments,code,' . $this->deptId,
        ], [
            'name.required' => 'Nama departemen wajib diisi.',
            'code.required' => 'Kode wajib diisi.',
            'code.unique' => 'Kode ini sudah digunakan departemen lain.',
        ]);

        Department::updateOrCreate(['id' => $this->deptId], [
            'name' => $this->name,
            'code' => strtoupper($this->code), // Force uppercase
        ]);

        session()->flash('success', $this->deptId ? 'Departemen berhasil diperbarui.' : 'Departemen baru berhasil ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function delete()
    {
        $dept = Department::withCount('users')->find($this->deleteId);
        
        if ($dept) {
            if ($dept->users_count > 0) {
                // Opsional: Cegah hapus jika masih ada pegawai
                session()->flash('error', 'Gagal! Masih ada ' . $dept->users_count . ' pegawai di departemen ini.');
            } else {
                $dept->delete();
                session()->flash('success', 'Departemen berhasil dihapus.');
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
        $this->reset(['deptId', 'name', 'code', 'deleteId']);
        $this->resetValidation();
    }
}