<?php

namespace App\Support;

use App\Models\Antrean;
use App\Models\Poli;

class PapanAntrean
{
    /**
     * Ringkasan antrean aktif per poli untuk hari ini beserta daftar tenaga medis aktif.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function data(): array
    {
        $polis = Poli::with(['users' => function ($query) {
            $query->where('role', 'nakes')->select('id', 'name', 'poli_id');
        }])->where('aktif', true)->orderBy('kode')->get();

        $hariIni = Antrean::hariIni()->get()->groupBy('poli_id');

        return $polis->map(function (Poli $poli) use ($hariIni) {
            $items = $hariIni->get($poli->id, collect());
            $sekarang = $items->firstWhere('status', 'dipanggil');
            $berikut = $items->where('status', 'menunggu')
                ->filter(fn (Antrean $a) => $a->checkin_at !== null)
                ->sortBy(fn (Antrean $a) => ($a->kategori_usia === 'lansia' ? '0-' : '1-').str_pad((string) $a->nomor, 6, '0', STR_PAD_LEFT))
                ->first();

            return [
                'id' => $poli->id,
                'kode' => $poli->kode,
                'nama' => $poli->nama,
                'ruangan' => $poli->ruangan,
                'rata_rata_menit' => $poli->rata_rata_menit,
                'nakes' => $poli->users->pluck('name')->values()->all(),
                'menunggu' => $items->where('status', 'menunggu')->count(),
                'selesai' => $items->where('status', 'selesai')->count(),
                'sekarang' => $sekarang?->kode,
                'berikutnya' => $berikut?->kode,
                'sinyal' => $sekarang ? $sekarang->id.'-'.$sekarang->panggil_count : null,
            ];
        })->values()->all();
    }
}
