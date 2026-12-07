<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Poli;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Antrean::hariIni()->get();
        $dilayani = $hariIni->filter(fn ($a) => $a->dipanggil_at);
        $rataTunggu = $dilayani->isEmpty() ? null : round(
            $dilayani->avg(fn ($a) => $a->created_at->diffInMinutes($a->dipanggil_at, true))
        );

        $perPoli = Poli::orderBy('kode')->get()->map(function ($p) use ($hariIni) {
            $items = $hariIni->where('poli_id', $p->id);

            return [
                'nama' => $p->nama,
                'kode' => $p->kode,
                'total' => $items->count(),
                'selesai' => $items->where('status', 'selesai')->count(),
                'menunggu' => $items->where('status', 'menunggu')->count(),
            ];
        })->values();

        return Inertia::render('Admin/Dashboard', [
            'ringkas' => [
                'total' => $hariIni->count(),
                'selesai' => $hariIni->where('status', 'selesai')->count(),
                'menunggu' => $hariIni->where('status', 'menunggu')->count(),
                'dilewati' => $hariIni->where('status', 'dilewati')->count(),
                'rata_tunggu' => $rataTunggu,
                'online' => $hariIni->where('sumber', 'online')->count(),
                'loket' => $hariIni->where('sumber', 'loket')->count(),
            ],
            'perPoli' => $perPoli,
            'jumlahPoli' => Poli::count(),
            'jumlahUser' => User::count(),
        ]);
    }
}
