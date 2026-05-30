<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show login page
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Process login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        // Find admin by email
        $admin = Admin::where('email', $credentials['email'])->first();

        // Check if admin exists and password is correct
        if (!$admin || !Hash::check($credentials['password'], $admin->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah',
            ])->onlyInput('email');
        }

        // Save to session
        session()->put('admin_id', $admin->id);
        session()->put('admin_name', $admin->nama);
        session()->put('admin_email', $admin->email);

        return redirect()->route('dashboard')->with('success', 'Login berhasil! Selamat datang ' . $admin->nama);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        session()->forget('admin_id');
        session()->forget('admin_name');
        session()->forget('admin_email');
        
        return redirect()->route('login')->with('success', 'Anda telah keluar');
    }

    /**
     * Show register page (for adding new admin)
     */
    public function showRegister()
    {
        // Check if user is authenticated as admin
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        return view('auth.register');
    }

    /**
     * Process register (add new admin)
     */
    public function register(Request $request)
    {
        // Check if user is authenticated as admin
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'nama.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
        ]);

        try {
            Admin::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            return redirect()->route('login')->with('success', 'Admin berhasil ditambahkan. Silakan login dengan akun baru.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menambahkan admin')->withInput();
        }
    }
}
