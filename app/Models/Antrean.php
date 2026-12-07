<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Antrean extends Model
{
    protected $table = 'antreans';

    protected $fillable = [
        'token', 'poli_id', 'tanggal', 'nomor', 'kode', 'nama_pasien', 'nik', 'no_hp',
        'keluhan', 'status', 'sumber', 'panggil_count', 'dipanggil_at', 'selesai_at',
        'jenis_pasien', 'no_bpjs', 'kategori_usia', 'catatan_medis', 'tindakan_resep',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'dipanggil_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', today());
    }

    /** Buat tiket baru; nomor urut per poli per hari. */
    public static function buat(Poli $poli, array $data, string $sumber = 'online'): self
    {
        for ($i = 0; $i < 5; $i++) {
            try {
                return DB::transaction(function () use ($poli, $data, $sumber) {
                    $nomor = (int) static::where('poli_id', $poli->id)
                        ->whereDate('tanggal', today())
                        ->max('nomor') + 1;

                    return static::create([
                        'token' => Str::random(32),
                        'poli_id' => $poli->id,
                        'tanggal' => today(),
                        'nomor' => $nomor,
                        'kode' => $poli->kode.str_pad((string) $nomor, 3, '0', STR_PAD_LEFT),
                        'nama_pasien' => $data['nama_pasien'],
                        'nik' => $data['nik'] ?? null,
                        'no_hp' => $data['no_hp'] ?? null,
                        'keluhan' => $data['keluhan'] ?? null,
                        'jenis_pasien' => $data['jenis_pasien'] ?? 'umum',
                        'no_bpjs' => $data['no_bpjs'] ?? null,
                        'kategori_usia' => $data['kategori_usia'] ?? 'dewasa',
                        'status' => 'menunggu',
                        'sumber' => $sumber,
                    ]);
                });
            } catch (QueryException $e) {
                if ($i === 4) {
                    throw $e;
                }
            }
        }
    }

    /** Jumlah pasien yang masih mendahului tiket ini (memperhitungkan prioritas lansia). */
    public function diDepan(): int
    {
        if ($this->status !== 'menunggu') {
            return 0;
        }

        $baseQuery = static::where('poli_id', $this->poli_id)
            ->whereDate('tanggal', $this->tanggal)
            ->where('status', 'menunggu');

        if ($this->kategori_usia === 'lansia') {
            $menunggu = $baseQuery
                ->where('kategori_usia', 'lansia')
                ->where('nomor', '<', $this->nomor)
                ->count();
        } else {
            $menunggu = $baseQuery
                ->where(function ($query) {
                    $query->where('kategori_usia', 'lansia')
                        ->orWhere('nomor', '<', $this->nomor);
                })
                ->count();
        }

        $sedangDilayani = static::where('poli_id', $this->poli_id)
            ->whereDate('tanggal', $this->tanggal)
            ->where('status', 'dipanggil')
            ->exists() ? 1 : 0;

        return $menunggu + $sedangDilayani;
    }

    public function estimasi(): ?string
    {
        if ($this->status !== 'menunggu') {
            return null;
        }

        $menit = ($this->diDepan() + 1) * max(1, $this->poli->rata_rata_menit);

        return now()->addMinutes($menit)->format('H:i');
    }

    /**
     * Data aman untuk ditampilkan ke publik/Vue tanpa mengekspos PII atau catatan medis sensitif.
     *
     * @return array<string, mixed>
     */
    public function toPublik(): array
    {
        $dipanggil = static::where('poli_id', $this->poli_id)
            ->whereDate('tanggal', $this->tanggal)
            ->where('status', 'dipanggil')
            ->first();

        return [
            'id' => $this->id,
            'token' => $this->token,
            'kode' => $this->kode,
            'nama_pasien' => $this->nama_pasien,
            'jenis_pasien' => $this->jenis_pasien ?? 'umum',
            'kategori_usia' => $this->kategori_usia ?? 'dewasa',
            'status' => $this->status,
            'sumber' => $this->sumber,
            'jam_daftar' => $this->created_at?->format('H:i'),
            'tanggal' => $this->tanggal->copy()->locale('id')->translatedFormat('l, d F Y'),
            'bisa_dibatalkan' => $this->status === 'menunggu' && $this->tanggal->isToday(),
            'di_depan' => $this->diDepan(),
            'estimasi' => $this->estimasi(),
            'sedang_dipanggil' => $dipanggil?->kode,
            'poli' => [
                'id' => $this->poli->id,
                'kode' => $this->poli->kode,
                'nama' => $this->poli->nama,
                'ruangan' => $this->poli->ruangan,
            ],
        ];
    }
}
