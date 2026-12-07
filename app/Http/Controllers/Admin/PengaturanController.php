<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PengaturanController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Pengaturan', [
            'pengaturan' => Pengaturan::semua(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_puskesmas' => ['required', 'string', 'max:150'],
            'subjudul' => ['nullable', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'teks_pengumuman' => ['nullable', 'string', 'max:500'],
            'jam_buka' => ['nullable', 'string', 'max:10'],
            'jam_tutup' => ['nullable', 'string', 'max:10'],
            'hotline_darurat' => ['nullable', 'string', 'max:20'],
        ]);

        foreach ($data as $k => $v) {
            Pengaturan::simpan($k, $v);
        }

        return back()->with('success', 'Pengaturan Puskesmas berhasil disimpan.');
    }
}

