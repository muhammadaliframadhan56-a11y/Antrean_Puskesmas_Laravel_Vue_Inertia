<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antreans', function (Blueprint $table) {
            $table->id();
            $table->string('token', 40)->unique();
            $table->foreignId('poli_id')->constrained('polis')->cascadeOnDelete();
            $table->date('tanggal');
            $table->unsignedInteger('nomor');
            $table->string('kode', 10);
            $table->string('nama_pasien');
            $table->string('nik', 16)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('keluhan')->nullable();
            // menunggu | dipanggil | selesai | dilewati | batal
            $table->string('status', 15)->default('menunggu');
            $table->string('sumber', 10)->default('online'); // online | loket
            $table->unsignedSmallInteger('panggil_count')->default(0);
            $table->timestamp('dipanggil_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();

            $table->unique(['poli_id', 'tanggal', 'nomor']);
            $table->index(['tanggal', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antreans');
    }
};
