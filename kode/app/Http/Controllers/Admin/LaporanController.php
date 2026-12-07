<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Poli;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LaporanController extends Controller
{
    private function rentang(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'poli_id' => ['nullable', 'exists:polis,id'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $dari = $request->input('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $request->input('sampai') ?: now()->toDateString();

        return [$dari, $sampai, $request->input('poli_id') ?: null];
    }

    private function ambil(string $dari, string $sampai, ?string $poliId)
    {
        return Antrean::with('poli')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->when($poliId, fn ($q) => $q->where('poli_id', $poliId))
            ->orderBy('tanggal')->orderBy('poli_id')->orderBy('nomor')
            ->get();
    }

    public function index(Request $request)
    {
        [$dari, $sampai, $poliId] = $this->rentang($request);
        $data = $this->ambil($dari, $sampai, $poliId);

        $harian = $data->groupBy(fn ($a) => $a->tanggal->toDateString())->map(function ($items, $tgl) {
            $dilayani = $items->filter(fn ($a) => $a->dipanggil_at);

            return [
                'tanggal' => $tgl,
                'total' => $items->count(),
                'selesai' => $items->where('status', 'selesai')->count(),
                'dilewati' => $items->where('status', 'dilewati')->count(),
                'batal' => $items->where('status', 'batal')->count(),
                'rata_tunggu' => $dilayani->isEmpty() ? null : round(
                    $dilayani->avg(fn ($a) => $a->created_at->diffInMinutes($a->dipanggil_at, true))
                ),
            ];
        })->values();

        $perPoli = $data->groupBy('poli_id')->map(fn ($items) => [
            'nama' => $items->first()->poli->nama,
            'total' => $items->count(),
            'selesai' => $items->where('status', 'selesai')->count(),
        ])->values();

        return Inertia::render('Admin/Laporan', [
            'filter' => ['dari' => $dari, 'sampai' => $sampai, 'poli_id' => $poliId],
            'polis' => Poli::orderBy('kode')->get(['id', 'nama']),
            'harian' => $harian,
            'perPoli' => $perPoli,
            'total' => [
                'pasien' => $data->count(),
                'selesai' => $data->where('status', 'selesai')->count(),
            ],
        ]);
    }

    public function csv(Request $request)
    {
        [$dari, $sampai, $poliId] = $this->rentang($request);
        $data = $this->ambil($dari, $sampai, $poliId);

        $nama = "laporan-antrean_{$dari}_{$sampai}.csv";

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['Tanggal', 'Kode', 'Poli', 'Nama Pasien', 'Sumber', 'Status', 'Daftar', 'Dipanggil', 'Selesai']);
            foreach ($data as $a) {
                fputcsv($out, [
                    $a->tanggal->toDateString(), $a->kode, $a->poli->nama, $a->nama_pasien, $a->sumber, $a->status,
                    $a->created_at->format('H:i'), $a->dipanggil_at?->format('H:i'), $a->selesai_at?->format('H:i'),
                ]);
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
