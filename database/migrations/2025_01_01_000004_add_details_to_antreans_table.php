<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antreans', function (Blueprint $table) {
            $table->string('jenis_pasien', 15)->default('umum')->after('sumber'); // bpjs | umum
            $table->string('no_bpjs', 25)->nullable()->after('jenis_pasien');
            $table->string('kategori_usia', 15)->default('dewasa')->after('no_bpjs'); // dewasa | anak | lansia
            $table->text('catatan_medis')->nullable()->after('selesai_at');
            $table->text('tindakan_resep')->nullable()->after('catatan_medis');
        });
    }

    public function down(): void
    {
        Schema::table('antreans', function (Blueprint $table) {
            $table->dropColumn(['jenis_pasien', 'no_bpjs', 'kategori_usia', 'catatan_medis', 'tindakan_resep']);
        });
    }
};

