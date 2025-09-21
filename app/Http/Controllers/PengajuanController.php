<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = auth()->user()->pengajuans;
        return view('pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        return view('pengajuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_layanan' => 'required',
            'deskripsi'     => 'required',
        ]);

        auth()->user()->pengajuans()->create([
            'jenis_layanan' => $request->jenis_layanan,
            'deskripsi'     => $request->deskripsi,
            'status'        => 'pending',
        ]);

        return redirect('/pengajuan')->with('success', 'Pengajuan berhasil dibuat');
    }

    public function show($id)
    {
        $pengajuan = Pengajuan::where('user_id', auth()->id())->findOrFail($id);
        return view('pengajuan.show', compact('pengajuan'));
    }
}
