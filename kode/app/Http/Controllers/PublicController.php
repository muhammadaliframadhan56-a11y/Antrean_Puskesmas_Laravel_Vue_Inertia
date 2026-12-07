<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Poli;
use App\Support\PapanAntrean;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function home()
    {
        return Inertia::render('Home', ['papan' => PapanAntrean::data()]);
    }

    public function ambilForm()
    {
        return Inertia::render('Ambil', [
            'polis' => PapanAntrean::data(),
        ]);
    }

    public function ambilSimpan(Request $request)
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
            'no_hp.regex' => 'Nomor HP tidak valid (9–15 digit).',
            'poli_id.required' => 'Pilih poliklinik tujuan.',
            'poli_id.exists' => 'Poliklinik tidak tersedia.',
        ]);

        if (! empty($data['nik'])) {
            $aktif = Antrean::hariIni()
                ->where('nik', $data['nik'])
                ->where('poli_id', $data['poli_id'])
                ->whereIn('status', ['menunggu', 'dipanggil'])
                ->first();

            if ($aktif) {
                return redirect()->route('tiket', $aktif->token)
                    ->with('error', 'Anda sudah memiliki antrean aktif di poli ini. Berikut tiket Anda.');
            }
        }

        $antrean = Antrean::buat(Poli::findOrFail($data['poli_id']), $data, 'online');

        return redirect()->route('tiket', $antrean->token)
            ->with('success', 'Pendaftaran berhasil. Simpan halaman ini untuk memantau antrean Anda.');
    }

    public function tiket(string $token)
    {
        $antrean = Antrean::with('poli')->where('token', $token)->firstOrFail();

        return Inertia::render('Tiket', ['tiket' => $antrean->toPublik()]);
    }

    public function cekTiket(Request $request)
    {
        $q = trim((string) $request->input('q'));
        if (empty($q)) {
            return back()->with('error', 'Masukkan nomor antrean, token, NIK, atau nomor HP.');
        }

        // Cari berdasarkan token lengkap
        $antrean = Antrean::where('token', $q)->first();

        // Atau cari berdasarkan kode antrean hari ini (contoh: A001), NIK, atau no HP
        if (! $antrean) {
            $antrean = Antrean::hariIni()
                ->where(function ($query) use ($q) {
                    $query->where('kode', strtoupper($q))
                        ->orWhere('nik', $q)
                        ->orWhere('no_hp', $q);
                })
                ->latest('id')
                ->first();
        }

        if (! $antrean) {
            return back()->with('error', "Antrean dengan kata kunci '{$q}' tidak ditemukan untuk hari ini.");
        }

        return redirect()->route('tiket', $antrean->token);
    }

    public function display()
    {
        return Inertia::render('Display', ['papan' => PapanAntrean::data()]);
    }
}
