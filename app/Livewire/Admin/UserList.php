<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class UserList extends Component
{
    use WithPagination;

    // --- Properties ---
    public $search = '';
    public $filterRole = '';

    // Form Input
    public $userId;
    public $name, $email, $nip, $role = 'staff', $position, $department_id, $password;
    public $is_active = true; // Default aktif saat create

    // Modal Control
    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $deleteId;

    // Reset pagination saat search berubah agar hasil pencarian akurat
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // --- FUNGSI UTAMA: RENDER ---
    public function render()
    {
        // 1. Query Data User dengan Eager Loading (biar ringan)
        $users = User::with('department')
            ->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%')
                  ->orWhere('nip', 'like', '%'.$this->search.'%');
            })
            ->when($this->filterRole, function($q) {
                $q->where('role', $this->filterRole);
            })
            ->latest()
            ->paginate(10);

        // 2. Data Departemen untuk Dropdown di Modal
        $departments = Department::all();

        // 3. Kirim Variable ke View
        return view('livewire.admin.user-list', [
            'users' => $users,
            'departments' => $departments
        ]);
    }

    // --- FUNGSI MODAL & CRUD ---

    public function create()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        
        // Isi form dengan data user yang dipilih
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->nip = $user->nip;
        $this->role = $user->role;
        $this->position = $user->position;
        $this->department_id = $user->department_id;
        $this->is_active = (bool) $user->is_active; // Pastikan boolean
        $this->password = ''; // Kosongkan password (biar gak keganti accidental)
        
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->isDeleteModalOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->reset(['userId', 'name', 'email', 'nip', 'role', 'position', 'department_id', 'password']);
        $this->is_active = true;
        $this->resetValidation(); // Hapus pesan error merah
    }

    public function store()
    {
        // Validasi
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $this->userId, // Ignore unique saat edit diri sendiri
            'nip' => 'required|unique:users,nip,' . $this->userId,
            'role' => 'required',
            'position' => 'required',
            'department_id' => 'required', // Wajib pilih departemen
        ];

        // Password hanya wajib saat CREATE user baru
        if (!$this->userId) {
            $rules['password'] = 'required|min:6';
        }

        $this->validate($rules);

        // Siapkan Data
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'nip' => $this->nip,
            'role' => $this->role,
            'position' => $this->position,
            'department_id' => $this->department_id,
            'is_active' => $this->is_active,
        ];

        // Jika password diisi (saat edit), maka update password. 
        // Jika kosong (saat edit), password lama tetap aman.
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(['id' => $this->userId], $data);

        session()->flash('message', $this->userId ? 'Data pegawai berhasil diperbarui.' : 'Pegawai baru berhasil ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            User::find($this->deleteId)->delete();
            session()->flash('message', 'Pegawai berhasil dihapus.');
        }
        $this->closeModal();
    }

    // Fitur Toggle Status Langsung di Tabel
    public function toggleStatus($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->is_active = !$user->is_active;
            $user->save();
            
            // Optional: Kasih notifikasi kecil
            // session()->flash('message', 'Status pegawai diperbarui.');
        }
    }
}