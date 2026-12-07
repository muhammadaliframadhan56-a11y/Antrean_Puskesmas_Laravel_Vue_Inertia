<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturans';

    protected $fillable = ['kunci', 'nilai'];

    public static function ambil(string $kunci, ?string $bawaan = null): ?string
    {
        $item = static::where('kunci', $kunci)->first();

        return $item ? $item->nilai : $bawaan;
    }

    public static function simpan(string $kunci, ?string $nilai): self
    {
        return static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
    }

    public static function semua(): array
    {
        return static::pluck('nilai', 'kunci')->toArray();
    }
}

