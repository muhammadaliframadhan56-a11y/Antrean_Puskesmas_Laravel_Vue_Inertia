<?php

namespace Tests\Feature;

use App\Models\Antrean;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AntreanFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_beranda_menampilkan_poli_aktif_dan_nakes(): void
    {
        $poli = Poli::create([
            'kode' => 'A',
            'nama' => 'Poli Umum',
            'ruangan' => 'Ruang 1',
            'rata_rata_menit' => 10,
            'aktif' => true,
        ]);

        User::create([
            'name' => 'dr. Ratna Wulandari',
            'email' => 'dokter.umum@puskesmas.test',
            'password' => 'password',
            'role' => 'nakes',
            'poli_id' => $poli->id,
        ]);

        $response = $this->get('/');

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('papan', 1)
            ->where('papan.0.nama', 'Poli Umum')
            ->where('papan.0.nakes.0', 'dr. Ratna Wulandari')
        );
    }

    public function test_pasien_dapat_ambil_antrean_dan_tiket_publik_tidak_membocorkan_pii(): void
    {
        $poli = Poli::create([
            'kode' => 'A',
            'nama' => 'Poli Umum',
            'ruangan' => 'Ruang 1',
            'rata_rata_menit' => 10,
            'aktif' => true,
        ]);

        $response = $this->post('/ambil-antrean', [
            'nama_pasien' => 'Siti Aminah',
            'nik' => '1802123456789012',
            'no_hp' => '081234567890',
            'poli_id' => $poli->id,
            'jenis_pasien' => 'bpjs',
            'kategori_usia' => 'dewasa',
        ]);

        $antrean = Antrean::firstOrFail();
        $response->assertRedirect(route('tiket', $antrean->token));
        $this->assertNull($antrean->checkin_at);

        $antrean->update([
            'catatan_medis' => 'Diagnosis rahasia',
            'tindakan_resep' => 'Resep rahasia',
        ]);

        $this->get(route('tiket', $antrean->token))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Tiket')
                ->where('tiket.kode', 'A001')
                ->where('tiket.nama_pasien', 'Siti Aminah')
                ->where('tiket.sudah_checkin', false)
                ->missing('tiket.nik')
                ->missing('tiket.no_hp')
                ->missing('tiket.no_bpjs')
                ->missing('tiket.catatan_medis')
                ->missing('tiket.tindakan_resep')
            );
    }

    public function test_cek_tiket_menolak_kode_pendek_dan_menerima_no_hp_atau_nik(): void
    {
        $poli = Poli::create([
            'kode' => 'A',
            'nama' => 'Poli Umum',
            'ruangan' => 'Ruang 1',
            'rata_rata_menit' => 10,
            'aktif' => true,
        ]);

        $antrean = Antrean::buat($poli, [
            'nama_pasien' => 'Budi Santoso',
            'nik' => '1802123456780001',
            'no_hp' => '081299998888',
        ], 'online');

        $this->from('/')->get('/cek-tiket?q=A001')
            ->assertRedirect('/')
            ->assertSessionHas('error');

        $this->get('/cek-tiket?q=081299998888')
            ->assertRedirect(route('tiket', $antrean->token));

        $this->get('/cek-tiket?q=1802123456780001')
            ->assertRedirect(route('tiket', $antrean->token));
    }

    public function test_pasien_dapat_membatalkan_antrean_menunggu_melalui_token(): void
    {
        $poli = Poli::create([
            'kode' => 'A',
            'nama' => 'Poli Umum',
            'ruangan' => 'Ruang 1',
            'rata_rata_menit' => 10,
            'aktif' => true,
        ]);

        $antrean = Antrean::buat($poli, [
            'nama_pasien' => 'Dewi Lestari',
        ], 'online');

        $this->from(route('tiket', $antrean->token))
            ->post(route('tiket.batal', $antrean->token))
            ->assertRedirect(route('tiket', $antrean->token))
            ->assertSessionHas('success');

        $this->assertSame('batal', $antrean->fresh()->status);

        $this->from(route('tiket', $antrean->token))
            ->post(route('tiket.batal', $antrean->token))
            ->assertSessionHas('error');
    }

    public function test_nakes_memanggil_pasien_lansia_terlebih_dahulu_dan_terisolasi_per_poli(): void
    {
        $poliUmum = Poli::create([
            'kode' => 'A',
            'nama' => 'Poli Umum',
            'ruangan' => 'Ruang 1',
            'rata_rata_menit' => 10,
            'aktif' => true,
        ]);
        $poliGigi = Poli::create([
            'kode' => 'B',
            'nama' => 'Poli Gigi',
            'ruangan' => 'Ruang 2',
            'rata_rata_menit' => 15,
            'aktif' => true,
        ]);

        $dokterUmum = User::create([
            'name' => 'dr. Ratna',
            'email' => 'dokter.umum@puskesmas.test',
            'password' => 'password',
            'role' => 'nakes',
            'poli_id' => $poliUmum->id,
        ]);

        $dewasa = Antrean::buat($poliUmum, [
            'nama_pasien' => 'Pasien Dewasa',
            'kategori_usia' => 'dewasa',
        ], 'loket');

        $lansia = Antrean::buat($poliUmum, [
            'nama_pasien' => 'Mbah Karto',
            'kategori_usia' => 'lansia',
        ], 'loket');

        $this->assertSame(1, $dewasa->diDepan());
        $this->assertSame(0, $lansia->diDepan());

        $this->actingAs($dokterUmum)
            ->post(route('nakes.panggil', $poliUmum->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('dipanggil', $lansia->fresh()->status);
        $this->assertSame('menunggu', $dewasa->fresh()->status);

        $this->actingAs($dokterUmum)
            ->post(route('nakes.panggil', $poliGigi->id))
            ->assertForbidden();
    }

    public function test_pasien_online_harus_checkin_di_loket_sebelum_dipanggil_nakes(): void
    {
        $poli = Poli::create([
            'kode' => 'A',
            'nama' => 'Poli Umum',
            'ruangan' => 'Ruang 1',
            'rata_rata_menit' => 10,
            'aktif' => true,
        ]);

        $petugas = User::create([
            'name' => 'Petugas Loket',
            'email' => 'loket@puskesmas.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $dokter = User::create([
            'name' => 'dr. Ratna',
            'email' => 'dokter@puskesmas.test',
            'password' => 'password',
            'role' => 'nakes',
            'poli_id' => $poli->id,
        ]);

        $online = Antrean::buat($poli, [
            'nama_pasien' => 'Rina Online',
        ], 'online');

        $this->actingAs($dokter)
            ->post(route('nakes.panggil', $poli->id))
            ->assertSessionHas('error');

        $this->assertSame('menunggu', $online->fresh()->status);

        $this->actingAs($petugas)
            ->post(route('loket.checkin-kode'), [
                'q' => url('/tiket/'.$online->token),
            ])
            ->assertSessionHas('success');

        $this->assertNotNull($online->fresh()->checkin_at);

        $this->actingAs($dokter)
            ->post(route('nakes.panggil', $poli->id))
            ->assertSessionHas('success');

        $this->assertSame('dipanggil', $online->fresh()->status);
    }

    public function test_petugas_loket_dapat_mengedit_data_dan_memindahkan_poli(): void
    {
        $poliUmum = Poli::create([
            'kode' => 'A',
            'nama' => 'Poli Umum',
            'ruangan' => 'Ruang 1',
            'rata_rata_menit' => 10,
            'aktif' => true,
        ]);
        $poliGigi = Poli::create([
            'kode' => 'B',
            'nama' => 'Poli Gigi',
            'ruangan' => 'Ruang 2',
            'rata_rata_menit' => 15,
            'aktif' => true,
        ]);

        $petugas = User::create([
            'name' => 'Petugas Loket',
            'email' => 'loket@puskesmas.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $antrean = Antrean::buat($poliUmum, [
            'nama_pasien' => 'Budi Salah Poli',
            'jenis_pasien' => 'umum',
        ], 'online');

        $this->actingAs($petugas)
            ->put(route('loket.update', $antrean->id), [
                'nama_pasien' => 'Budi Santoso',
                'poli_id' => $poliUmum->id,
                'jenis_pasien' => 'bpjs',
                'no_bpjs' => '0001234567890',
                'kategori_usia' => 'dewasa',
            ])
            ->assertSessionHas('success');

        $antrean->refresh();
        $this->assertSame('A001', $antrean->kode);
        $this->assertSame('Budi Santoso', $antrean->nama_pasien);
        $this->assertSame('bpjs', $antrean->jenis_pasien);

        $this->actingAs($petugas)
            ->put(route('loket.update', $antrean->id), [
                'nama_pasien' => 'Budi Santoso',
                'poli_id' => $poliGigi->id,
                'jenis_pasien' => 'bpjs',
                'no_bpjs' => '0001234567890',
                'kategori_usia' => 'dewasa',
            ])
            ->assertSessionHas('success');

        $antrean->refresh();
        $this->assertSame($poliGigi->id, $antrean->poli_id);
        $this->assertSame('B001', $antrean->kode);
        $this->assertNotNull($antrean->checkin_at);
    }

    public function test_staf_dapat_mengganti_kata_sandi_mandiri_di_halaman_profil(): void
    {
        $this->get('/profil')->assertRedirect('/login');

        $petugas = User::create([
            'name' => 'Petugas Loket',
            'email' => 'loket@puskesmas.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $this->actingAs($petugas)
            ->get('/profil')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profil')
                ->where('profil.email', 'loket@puskesmas.test')
            );

        $this->actingAs($petugas)
            ->from('/profil')
            ->put('/profil/password', [
                'current_password' => 'salah-total',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect('/profil')
            ->assertSessionHasErrors('current_password');

        $this->actingAs($petugas)
            ->from('/profil')
            ->put('/profil/password', [
                'current_password' => 'password',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect('/profil')
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('rahasia123', $petugas->fresh()->password));
    }

    public function test_halaman_login_menyembunyikan_demo_login_di_luar_local(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Login')
                ->where('canDemoLogin', false)
            );
    }

    public function test_tiket_tidak_ditemukan_menampilkan_halaman_error_kustom(): void
    {
        $this->get('/tiket/token-tidak-ada')
            ->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Error')
                ->where('status', 404)
            );
    }
}
