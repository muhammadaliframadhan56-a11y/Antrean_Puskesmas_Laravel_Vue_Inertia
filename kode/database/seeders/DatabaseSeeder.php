<?php

namespace Database\Seeders;

use App\Models\Antrean;
use App\Models\Pengaturan;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $polis = collect([
            ['kode' => 'A', 'nama' => 'Poli Umum', 'ruangan' => 'Ruang 1', 'rata_rata_menit' => 10],
            ['kode' => 'B', 'nama' => 'Poli Gigi', 'ruangan' => 'Ruang 2', 'rata_rata_menit' => 15],
            ['kode' => 'C', 'nama' => 'Poli KIA & KB', 'ruangan' => 'Ruang 3', 'rata_rata_menit' => 12],
            ['kode' => 'D', 'nama' => 'Poli Lansia', 'ruangan' => 'Ruang 4', 'rata_rata_menit' => 12],
        ])->map(fn ($p) => Poli::updateOrCreate(['kode' => $p['kode']], $p));

        User::updateOrCreate(['email' => 'admin@puskesmas.test'], [
            'name' => 'Administrator', 'password' => 'password', 'role' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'loket@puskesmas.test'], [
            'name' => 'Petugas Loket', 'password' => 'password', 'role' => 'petugas',
        ]);
        User::updateOrCreate(['email' => 'dokter.umum@puskesmas.test'], [
            'name' => 'dr. Ratna (Poli Umum)', 'password' => 'password', 'role' => 'nakes', 'poli_id' => $polis[0]->id,
        ]);
        User::updateOrCreate(['email' => 'dokter.gigi@puskesmas.test'], [
            'name' => 'drg. Budi (Poli Gigi)', 'password' => 'password', 'role' => 'nakes', 'poli_id' => $polis[1]->id,
        ]);
        User::updateOrCreate(['email' => 'bidan.kia@puskesmas.test'], [
            'name' => 'Bd. Siti Rahayu (Poli KIA)', 'password' => 'password', 'role' => 'nakes', 'poli_id' => $polis[2]->id,
        ]);
        User::updateOrCreate(['email' => 'dokter.lansia@puskesmas.test'], [
            'name' => 'dr. Hendra (Poli Lansia)', 'password' => 'password', 'role' => 'nakes', 'poli_id' => $polis[3]->id,
        ]);

        // Default Pengaturan Puskesmas
        $pengaturanAwal = [
            'nama_puskesmas' => 'UPTD PUSKESMAS BANDAR JAYA BARAT',
            'subjudul' => 'Sistem Informasi Manajemen Antrean Pelayanan Kesehatan',
            'alamat' => 'Jl. Proklamator Raya No. 45, Bandar Jaya Barat, Kab. Lampung Tengah',
            'telepon' => '(0725) 529123',
            'whatsapp' => '0821-7788-9900',
            'teks_pengumuman' => 'Selamat datang di UPTD Puskesmas Bandar Jaya Barat • Bagi pasien dengan gejala batuk/flu dimohon mengenakan masker • Harap selalu memperhatikan panggilan nomor antrean Anda di layar monitor • Pasien BPJS Kesehatan harap menyiapkan KTP dan kartu BPJS • Jagalah kebersihan dan ketertiban bersama demi kenyamanan seluruh pengunjung.',
            'jam_buka' => '07:30',
            'jam_tutup' => '14:00',
            'hotline_darurat' => '119',
        ];

        foreach ($pengaturanAwal as $k => $v) {
            Pengaturan::updateOrCreate(['kunci' => $k], ['nilai' => $v]);
        }

        if (Antrean::hariIni()->exists()) {
            return;
        }

        $pasienAwal = [
            ['nama' => 'Siti Aminah', 'keluhan' => 'Demam dan pusing 2 hari', 'jenis' => 'bpjs', 'usia' => 'dewasa'],
            ['nama' => 'Budi Santoso', 'keluhan' => 'Sakit gigi geraham berdenyut', 'jenis' => 'umum', 'usia' => 'dewasa'],
            ['nama' => 'Dewi Lestari', 'keluhan' => 'Pemeriksaan kehamilan rutin Trimester 2', 'jenis' => 'bpjs', 'usia' => 'dewasa'],
            ['nama' => 'Mbah Karto Suwito', 'keluhan' => 'Kontrol tensi darah dan pegal linu', 'jenis' => 'bpjs', 'usia' => 'lansia'],
            ['nama' => 'Rina Wulandari', 'keluhan' => 'Batuk pilek dan meriang', 'jenis' => 'umum', 'usia' => 'dewasa'],
            ['nama' => 'Joko Susilo', 'keluhan' => 'Pembersihan karang gigi (scaling)', 'jenis' => 'bpjs', 'usia' => 'dewasa'],
            ['nama' => 'Maya Sari', 'keluhan' => 'Imunisasi balita campak', 'jenis' => 'bpjs', 'usia' => 'anak'],
            ['nama' => 'Eko Prasetyo', 'keluhan' => 'Cek gula darah rutin', 'jenis' => 'umum', 'usia' => 'lansia'],
        ];

        foreach ($pasienAwal as $i => $p) {
            $poli = $polis[$i % 4];
            Antrean::buat($poli, [
                'nama_pasien' => $p['nama'],
                'keluhan' => $p['keluhan'],
                'jenis_pasien' => $p['jenis'],
                'kategori_usia' => $p['usia'],
            ], $i % 2 === 0 ? 'loket' : 'online');
        }
    }
}
