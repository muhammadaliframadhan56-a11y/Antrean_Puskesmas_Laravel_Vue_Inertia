<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class LoketController extends Controller
{
    public function index(Request $request): Response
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
                'poli_id' => $a->poli_id,
                'nama_pasien' => $a->nama_pasien,
                'nik' => $a->nik,
                'no_hp' => $a->no_hp,
                'keluhan' => $a->keluhan,
                'jenis_pasien' => $a->jenis_pasien ?? 'umum',
                'no_bpjs' => $a->no_bpjs,
                'kategori_usia' => $a->kategori_usia ?? 'dewasa',
                'poli' => $a->poli->nama,
                'status' => $a->status,
                'sumber' => $a->sumber,
                'sudah_checkin' => $a->checkin_at !== null,
                'jam_checkin' => $a->checkin_at?->format('H:i'),
                'bisa_edit' => in_array($a->status, ['menunggu', 'dilewati'], true),
                'jam' => $a->created_at->format('H:i'),
            ]);

        return Inertia::render('Loket/Index', [
            'polis' => Poli::where('aktif', true)->orderBy('kode')->get(['id', 'kode', 'nama']),
            'daftar' => $daftar,
            'filterPoli' => $poliId,
        ]);
    }

    /**
     * Validasi input pendaftaran atau pembaruan antrean di loket.
     *
     * @return array<string, mixed>
     */
    private function validateAntrean(Request $request): array
    {
        return $request->validate([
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
            'poli_id.exists' => 'Poliklinik tidak tersedia.',
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $this->validateAntrean($request);
        $antrean = Antrean::buat(Poli::findOrFail($data['poli_id']), $data, 'loket');

        return redirect()->route('tiket', $antrean->token)
            ->with('success', 'Tiket '.$antrean->kode.' berhasil dibuat. Silakan cetak untuk pasien.');
    }

    public function update(Request $request, Antrean $antrean): RedirectResponse
    {
        if (! in_array($antrean->status, ['menunggu', 'dilewati'], true) || ! $antrean->tanggal->isToday()) {
            return back()->with('error', 'Hanya antrean hari ini yang menunggu atau terlewat yang dapat diubah.');
        }

        $data = $this->validateAntrean($request);
        $poliTujuan = Poli::findOrFail($data['poli_id']);
        $berpindah = $antrean->perbaruiAtauPindah($poliTujuan, $data);

        if ($berpindah) {
            return back()->with('success', 'Pasien dipindahkan ke '.$poliTujuan->nama.' dengan nomor antrean baru '.$antrean->kode.'.');
        }

        return back()->with('success', 'Data antrean '.$antrean->kode.' berhasil diperbarui.');
    }

    public function checkin(Antrean $antrean): RedirectResponse
    {
        if ($antrean->status !== 'menunggu' || ! $antrean->tanggal->isToday()) {
            return back()->with('error', 'Hanya antrean hari ini yang masih menunggu yang dapat di-check-in.');
        }

        if ($antrean->checkin_at !== null) {
            return back()->with('error', 'Antrean '.$antrean->kode.' sudah check-in sebelumnya.');
        }

        $antrean->update(['checkin_at' => now()]);

        return back()->with('success', 'Kedatangan '.$antrean->kode.' ('.$antrean->nama_pasien.') berhasil diverifikasi.');
    }

    public function checkinKode(Request $request): RedirectResponse
    {
        $raw = trim((string) $request->input('q'));
        if ($raw === '') {
            return back()->with('error', 'Masukkan kode antrean, NIK, atau pindai QR token tiket.');
        }

        $kunci = Str::contains($raw, '/tiket/')
            ? Str::afterLast(parse_url($raw, PHP_URL_PATH) ?: $raw, '/tiket/')
            : $raw;

        $antrean = Antrean::hariIni()
            ->where(function ($query) use ($kunci) {
                $query->where('token', $kunci)
                    ->orWhere('kode', strtoupper($kunci))
                    ->orWhere('nik', $kunci);
            })
            ->latest('id')
            ->first();

        if (! $antrean) {
            return back()->with('error', "Tiket '{$kunci}' tidak ditemukan untuk hari ini.");
        }

        if ($antrean->status !== 'menunggu') {
            return back()->with('error', 'Tiket '.$antrean->kode.' berstatus '.$antrean->status.' dan tidak dapat check-in.');
        }

        if ($antrean->checkin_at !== null) {
            return back()->with('success', 'Tiket '.$antrean->kode.' ('.$antrean->nama_pasien.') sudah terverifikasi sebelumnya.');
        }

        $antrean->update(['checkin_at' => now()]);

        return back()->with('success', 'Check-in berhasil: '.$antrean->kode.' – '.$antrean->nama_pasien.' siap dipanggil dokter.');
    }

    public function batal(Antrean $antrean): RedirectResponse
    {
        if (! in_array($antrean->status, ['menunggu', 'dilewati'], true)) {
            return back()->with('error', 'Antrean ini tidak dapat dibatalkan.');
        }

        $antrean->update(['status' => 'batal']);

        return back()->with('success', 'Antrean '.$antrean->kode.' dibatalkan.');
    }
}
