<?php

namespace App\Support;

use App\Models\Antrean;
use App\Models\Poli;

class PapanAntrean
{
    /** Ringkasan antrean aktif per poli untuk hari ini. */
    public static function data(): array
    {
        $polis = Poli::where('aktif', true)->orderBy('kode')->get();
        $hariIni = Antrean::hariIni()->get()->groupBy('poli_id');

        return $polis->map(function (Poli $poli) use ($hariIni) {
            $items = $hariIni->get($poli->id, collect());
            $sekarang = $items->firstWhere('status', 'dipanggil');
            $berikut = $items->where('status', 'menunggu')->sortBy('nomor')->first();

            return [
                'id' => $poli->id,
                'kode' => $poli->kode,
                'nama' => $poli->nama,
                'ruangan' => $poli->ruangan,
                'menunggu' => $items->where('status', 'menunggu')->count(),
                'selesai' => $items->where('status', 'selesai')->count(),
                'sekarang' => $sekarang?->kode,
                'berikutnya' => $berikut?->kode,
                // berubah setiap kali nomor dipanggil / dipanggil ulang -> pemicu suara
                'sinyal' => $sekarang ? $sekarang->id.'-'.$sekarang->panggil_count : null,
            ];
        })->values()->all();
    }
}
