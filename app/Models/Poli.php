<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    protected $table = 'polis';

    protected $fillable = ['kode', 'nama', 'ruangan', 'rata_rata_menit', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function antreans(): HasMany
    {
        return $this->hasMany(Antrean::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
