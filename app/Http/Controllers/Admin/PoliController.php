<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PoliController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Poli', [
            'polis' => Poli::withCount('antreans')->orderBy('kode')->get(),
        ]);
    }

    private function rules(?Poli $poli = null): array
    {
        return [
            'kode' => ['required', 'alpha', 'max:3', Rule::unique('polis', 'kode')->ignore($poli?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'ruangan' => ['nullable', 'string', 'max:50'],
            'rata_rata_menit' => ['required', 'integer', 'min:1', 'max:120'],
            'aktif' => ['boolean'],
        ];
    }

    private function pesan(): array
    {
        return [
            'kode.required' => 'Kode poli wajib diisi.',
            'kode.alpha' => 'Kode hanya boleh huruf.',
            'kode.unique' => 'Kode sudah dipakai poli lain.',
            'nama.required' => 'Nama poli wajib diisi.',
            'rata_rata_menit.required' => 'Estimasi menit per pasien wajib diisi.',
            'rata_rata_menit.min' => 'Minimal 1 menit.',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->pesan());
        $data['kode'] = strtoupper($data['kode']);
        Poli::create($data);

        return back()->with('success', 'Poli berhasil ditambahkan.');
    }

    public function update(Request $request, Poli $poli)
    {
        $data = $request->validate($this->rules($poli), $this->pesan());
        $data['kode'] = strtoupper($data['kode']);
        $poli->update($data);

        return back()->with('success', 'Poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli)
    {
        if ($poli->antreans()->exists()) {
            return back()->with('error', 'Poli sudah memiliki riwayat antrean. Nonaktifkan saja, jangan dihapus.');
        }
        $poli->delete();

        return back()->with('success', 'Poli dihapus.');
    }
}
