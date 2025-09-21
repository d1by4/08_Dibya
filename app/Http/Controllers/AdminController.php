<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengajuan;

class AdminController extends Controller
{
    // Form Login Admin
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Proses Login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.index')->with('success', 'Login berhasil!');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    // Logout
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    // Dashboard Admin: Daftar semua pengajuan
    public function index()
    {
        $pengajuans = Pengajuan::with('user')->latest()->get();
        return view('admin.index', compact('pengajuans'));
    }

    // Form edit status
    public function edit($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        return view('admin.edit', compact('pengajuan'));
    }

    // Update status & keterangan
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'keterangan' => 'nullable|string'
        ]);

        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->status = $request->status;
        $pengajuan->keterangan = $request->keterangan;
        $pengajuan->save();

        return redirect()->route('admin.index')->with('success', 'Pengajuan berhasil diperbarui.');
    }
}
