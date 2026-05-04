<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login utama (Admin, Staff, Customer).
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    /**
     * Memproses percobaan masuk (authentication).
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email atau Kata Sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Menampilkan halaman pendaftaran untuk Pelanggan (Customer).
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran user baru khusus sebagai Customer.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Buat akun dengan role 'customer'
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        // Langsung login setelah daftar
        Auth::login($user);

        // Ambil nomor meja dari sesi (disimpan dari MenuController), fallback ke 1 jika kosong
        $tableNumber = session('current_table', 1);
        return redirect()->route('menu.index', ['table_number' => $tableNumber]);
    }

    /**
     * Fungsi pembantu untuk mengalihkan user berdasarkan role.
     */
    private function redirectBasedOnRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->intended('/admin');
        } elseif ($user->role === 'staff') { // Pastikan menggunakan 'staff' sesuai database
            return redirect()->intended('/kitchen');
        }

        // Untuk Customer: Ambil nomor meja dari sesi, kembali ke meja tempat mereka berasal
        $tableNumber = session('current_table', 1);
        return redirect()->intended('/menu/' . $tableNumber);
    }

    /**
     * Proses keluar (logout).
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Jika keluar, arahkan kembali ke halaman login utama
        return redirect()->route('login');
    }
}
