<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NakesController extends Controller
{
    /** Poli yang sedang dikelola: poli milik nakes, atau pilihan admin. */
    private function poliAktif(Request $request): ?Poli
    {
        $user = $request->user();
        $id = $user->role === 'admin' ? $request->integer('poli_id') : $user->poli_id;

        return $id ? Poli::find($id) : null;
    }

    /**
     * Format data antrean untuk panel dokter/nakes.
     *
     * @return array<string, mixed>
     */
    private function item(Antrean $a): array
    {
        return [
            'id' => $a->id,
            'kode' => $a->kode,
            'nama_pasien' => $a->nama_pasien,
            'jenis_pasien' => $a->jenis_pasien ?? 'umum',
            'no_bpjs' => $a->no_bpjs,
            'kategori_usia' => $a->kategori_usia ?? 'dewasa',
            'keluhan' => $a->keluhan,
            'catatan_medis' => $a->catatan_medis,
            'tindakan_resep' => $a->tindakan_resep,
            'status' => $a->status,
            'sumber' => $a->sumber,
            'sudah_checkin' => $a->checkin_at !== null,
            'jam_checkin' => $a->checkin_at?->format('H:i'),
            'jam' => $a->created_at->format('H:i'),
            'panggil_count' => $a->panggil_count,
        ];
    }

    public function index(Request $request): Response
    {
        $poli = $this->poliAktif($request);
        $semuaPoli = $request->user()->role === 'admin'
            ? Poli::orderBy('kode')->get(['id', 'kode', 'nama'])
            : [];

        $props = ['poli' => $poli, 'semuaPoli' => $semuaPoli];

        if ($poli) {
            $hariIni = Antrean::hariIni()
                ->where('poli_id', $poli->id)
                ->orderByRaw("CASE WHEN kategori_usia = 'lansia' THEN 0 ELSE 1 END")
                ->orderBy('nomor')
                ->get();

            $menungguSiap = $hariIni->where('status', 'menunggu')->filter(fn (Antrean $a) => $a->checkin_at !== null)->values();
            $belumCheckin = $hariIni->where('status', 'menunggu')->filter(fn (Antrean $a) => $a->checkin_at === null)->sortBy('nomor')->values();

            $props += [
                'sekarang' => ($s = $hariIni->firstWhere('status', 'dipanggil')) ? $this->item($s) : null,
                'menunggu' => $menungguSiap->map(fn (Antrean $a) => $this->item($a)),
                'belumCheckin' => $belumCheckin->map(fn (Antrean $a) => $this->item($a)),
                'dilewati' => $hariIni->where('status', 'dilewati')->values()->map(fn (Antrean $a) => $this->item($a)),
                'ringkas' => [
                    'total' => $hariIni->whereNotIn('status', ['batal'])->count(),
                    'selesai' => $hariIni->where('status', 'selesai')->count(),
                    'menunggu' => $menungguSiap->count(),
                    'belum_checkin' => $belumCheckin->count(),
                ],
            ];
        }

        return Inertia::render('Nakes/Index', $props);
    }

    private function izin(Request $request, Antrean $antrean): void
    {
        $user = $request->user();
        if ($user->role === 'nakes' && $user->poli_id !== $antrean->poli_id) {
            abort(403, 'Antrean ini bukan milik poli Anda.');
        }
    }

    private function sudahAdaYangDipanggil(int $poliId): bool
    {
        return Antrean::hariIni()->where('poli_id', $poliId)->where('status', 'dipanggil')->exists();
    }

    public function panggilBerikutnya(Request $request, Poli $poli): RedirectResponse
    {
        $user = $request->user();
        if ($user->role === 'nakes' && $user->poli_id !== $poli->id) {
            abort(403);
        }
        if ($this->sudahAdaYangDipanggil($poli->id)) {
            return back()->with('error', 'Selesaikan atau lewati pasien yang sedang dipanggil terlebih dahulu.');
        }

        $berikut = Antrean::hariIni()
            ->where('poli_id', $poli->id)
            ->where('status', 'menunggu')
            ->whereNotNull('checkin_at')
            ->orderByRaw("CASE WHEN kategori_usia = 'lansia' THEN 0 ELSE 1 END")
            ->orderBy('nomor')
            ->first();

        if (! $berikut) {
            return back()->with('error', 'Tidak ada pasien yang sudah check-in dan siap dipanggil.');
        }

        $berikut->update(['status' => 'dipanggil', 'dipanggil_at' => now(), 'panggil_count' => 1]);

        return back()->with('success', 'Memanggil '.$berikut->kode.' – '.$berikut->nama_pasien);
    }

    public function panggilUlang(Request $request, Antrean $antrean): RedirectResponse
    {
        $this->izin($request, $antrean);
        if ($antrean->status !== 'dipanggil') {
            return back()->with('error', 'Pasien ini tidak sedang dipanggil.');
        }
        $antrean->increment('panggil_count');

        return back()->with('success', 'Memanggil ulang '.$antrean->kode);
    }

    public function panggilLewati(Request $request, Antrean $antrean): RedirectResponse
    {
        $this->izin($request, $antrean);
        if ($antrean->status !== 'dilewati') {
            return back()->with('error', 'Antrean ini tidak berstatus dilewati.');
        }
        if ($this->sudahAdaYangDipanggil($antrean->poli_id)) {
            return back()->with('error', 'Selesaikan pasien yang sedang dipanggil terlebih dahulu.');
        }
        $antrean->update([
            'status' => 'dipanggil',
            'dipanggil_at' => now(),
            'checkin_at' => $antrean->checkin_at ?? now(),
            'panggil_count' => $antrean->panggil_count + 1,
        ]);

        return back()->with('success', 'Memanggil kembali '.$antrean->kode);
    }

    public function lewati(Request $request, Antrean $antrean): RedirectResponse
    {
        $this->izin($request, $antrean);
        if ($antrean->status !== 'dipanggil') {
            return back()->with('error', 'Hanya pasien yang sedang dipanggil yang dapat dilewati.');
        }
        $antrean->update(['status' => 'dilewati']);

        return back()->with('success', $antrean->kode.' dilewati.');
    }

    public function selesai(Request $request, Antrean $antrean): RedirectResponse
    {
        $this->izin($request, $antrean);
        if ($antrean->status !== 'dipanggil') {
            return back()->with('error', 'Hanya pasien yang sedang dipanggil yang dapat diselesaikan.');
        }

        $validated = $request->validate([
            'catatan_medis' => ['nullable', 'string', 'max:500'],
            'tindakan_resep' => ['nullable', 'string', 'max:500'],
        ]);

        $antrean->update([
            'status' => 'selesai',
            'selesai_at' => now(),
            'catatan_medis' => $validated['catatan_medis'] ?? null,
            'tindakan_resep' => $validated['tindakan_resep'] ?? null,
        ]);

        return back()->with('success', 'Pemeriksaan '.$antrean->kode.' selesai.');
    }
}
