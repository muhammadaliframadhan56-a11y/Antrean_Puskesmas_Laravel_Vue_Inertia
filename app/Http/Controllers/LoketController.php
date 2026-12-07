<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class LoketController extends Controller
{
    public function index(Request $request)
    {
        $poliId = $request->integer('poli_id') ?: null;

        $daftar = Antrean::with('poli')->hariIni()
            ->when($poliId, fn ($q) => $q->where('poli_id', $poliId))
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Antrean $a) => [
                'id' => $a->id,
                'token' => $a->token,
                'kode' => $a->kode,
                'nama_pasien' => $a->nama_pasien,
                'jenis_pasien' => $a->jenis_pasien ?? 'umum',
                'no_bpjs' => $a->no_bpjs,
                'kategori_usia' => $a->kategori_usia ?? 'dewasa',
                'poli' => $a->poli->nama,
                'status' => $a->status,
                'sumber' => $a->sumber,
                'jam' => $a->created_at->format('H:i'),
            ]);

        return Inertia::render('Loket/Index', [
            'polis' => Poli::where('aktif', true)->orderBy('kode')->get(['id', 'kode', 'nama']),
            'daftar' => $daftar,
            'filterPoli' => $poliId,
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama_pasien' => ['required', 'string', 'min:3', 'max:100'],
            'nik' => ['nullable', 'digits:16'],
            'no_hp' => ['nullable', 'regex:/^[0-9+]{9,15}$/'],
            'poli_id' => ['required', Rule::exists('polis', 'id')->where('aktif', true)],
            'keluhan' => ['nullable', 'string', 'max:255'],
            'jenis_pasien' => ['nullable', 'in:bpjs,umum'],
            'no_bpjs' => ['nullable', 'string', 'max:30'],
            'kategori_usia' => ['nullable', 'in:dewasa,anak,lansia'],
        ], [
            'nama_pasien.required' => 'Nama pasien wajib diisi.',
            'nama_pasien.min' => 'Nama minimal 3 karakter.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'no_hp.regex' => 'Nomor HP tidak valid.',
            'poli_id.required' => 'Pilih poliklinik tujuan.',
        ]);

        $antrean = Antrean::buat(Poli::findOrFail($data['poli_id']), $data, 'loket');

        return redirect()->route('tiket', $antrean->token)
            ->with('success', 'Tiket '.$antrean->kode.' berhasil dibuat. Silakan cetak untuk pasien.');
    }

    public function batal(Antrean $antrean)
    {
        if (! in_array($antrean->status, ['menunggu', 'dilewati'], true)) {
            return back()->with('error', 'Antrean ini tidak dapat dibatalkan.');
        }

        $antrean->update(['status' => 'batal']);

        return back()->with('success', 'Antrean '.$antrean->kode.' dibatalkan.');
    }
}
