<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

// Mengatur Layout khusus untuk halaman Login (tanpa Sidebar/Navbar)
#[Layout('components.layouts.guest')]
#[Title('Login - Angsapura Logbook')]
class Login extends Component
{
    public $email;
    public $password;
    public $remember = false; // Checkbox "Ingat Saya"

    public function login()
    {
        // 1. Validasi Input Form
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 2. Proses Autentikasi ke Database
        // Auth::attempt akan mengembalikan true jika kombinasi email & password cocok
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            
            // Regenerate ID sesi untuk mencegah serangan "Session Fixation"
            session()->regenerate();

            // 3. Cek Status Aktif User
            // Jika user dinonaktifkan oleh admin (is_active = 0 atau false)
            if (Auth::user()->is_active == false) {
                Auth::logout(); // Keluarkan paksa
                $this->addError('email', 'Akun Anda telah dinonaktifkan. Silakan hubungi Admin.');
                return;
            }

            // 4. Redirect Berdasarkan Role (PENGALIHAN HALAMAN)
            // Menggunakan intended() agar user dikembalikan ke halaman yang 
            // sebelumnya ingin mereka akses (jika ada), atau default ke rute di bawah.
            
            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            // Jika Staff (atau role lain)
            return redirect()->intended(route('logbook.create'));
        }

        // 5. Jika Login Gagal (Password/Email Salah)
        $this->addError('email', 'Kombinasi email dan password tidak ditemukan.');
        
        // Kosongkan field password agar user mengetik ulang
        $this->reset('password');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}