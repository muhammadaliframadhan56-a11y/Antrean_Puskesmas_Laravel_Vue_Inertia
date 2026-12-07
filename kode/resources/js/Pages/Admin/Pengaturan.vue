<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();
const p = page.props.pengaturan || {};

const form = useForm({
    nama_puskesmas: p.nama_puskesmas || 'UPTD PUSKESMAS BANDAR JAYA BARAT',
    subjudul: p.subjudul || 'Sistem Informasi Manajemen Antrean Pelayanan Kesehatan',
    alamat: p.alamat || 'Jl. Proklamator Raya No. 45, Bandar Jaya Barat, Kab. Lampung Tengah',
    telepon: p.telepon || '(0725) 529123',
    whatsapp: p.whatsapp || '0821-7788-9900',
    teks_pengumuman: p.teks_pengumuman || '',
    jam_buka: p.jam_buka || '07:30',
    jam_tutup: p.jam_tutup || '14:00',
    hotline_darurat: p.hotline_darurat || '119',
});

const simpan = () => {
    form.put('/admin/pengaturan', { preserveScroll: true });
};
</script>

<template>
    <Head title="Pengaturan Puskesmas" />

    <div class="space-y-6 max-w-4xl mx-auto">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Pengaturan Puskesmas</h1>
            <p class="text-sm text-slate-500">Konfigurasi nama instansi, jam pelayanan, kontak darurat, dan teks berjalan layar monitor TV.</p>
        </div>

        <form class="card space-y-6 shadow-sm border border-slate-200" @submit.prevent="simpan">
            <!-- Profil Instansi -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700 border-b border-slate-100 pb-2 mb-4">
                    1. Identitas Instansi & Kontak
                </h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label">Nama Resmi Puskesmas *</label>
                        <input v-model="form.nama_puskesmas" class="input font-bold" />
                        <p v-if="form.errors.nama_puskesmas" class="err">{{ form.errors.nama_puskesmas }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="label">Slogan / Subjudul Sistem</label>
                        <input v-model="form.subjudul" class="input" />
                    </div>

                    <div class="sm:col-span-2">
                        <label class="label">Alamat Lengkap *</label>
                        <textarea v-model="form.alamat" rows="2" class="input resize-none"></textarea>
                        <p v-if="form.errors.alamat" class="err">{{ form.errors.alamat }}</p>
                    </div>

                    <div>
                        <label class="label">Nomor Telepon Kantor</label>
                        <input v-model="form.telepon" class="input" placeholder="(0725) 529123" />
                    </div>

                    <div>
                        <label class="label">Nomor WhatsApp Pengaduan</label>
                        <input v-model="form.whatsapp" class="input" placeholder="0821-xxxx-xxxx" />
                    </div>

                    <div>
                        <label class="label">Hotline Darurat (UGD/Ambulans)</label>
                        <input v-model="form.hotline_darurat" class="input" placeholder="119" />
                    </div>
                </div>
            </div>

            <!-- Jam Pelayanan -->
            <div class="border-t border-slate-100 pt-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700 border-b border-slate-100 pb-2 mb-4">
                    2. Jam Operasional Pelayanan Loket
                </h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Jam Buka Pendaftaran</label>
                        <input v-model="form.jam_buka" class="input" placeholder="07:30" />
                    </div>
                    <div>
                        <label class="label">Jam Tutup Pendaftaran</label>
                        <input v-model="form.jam_tutup" class="input" placeholder="14:00" />
                    </div>
                </div>
            </div>

            <!-- Layar Monitor TV Display -->
            <div class="border-t border-slate-100 pt-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700 border-b border-slate-100 pb-2 mb-4">
                    3. Pengumuman Teks Berjalan (Layar Display TV)
                </h3>
                <div>
                    <label class="label">Teks Himbauan / Running Text Monitor</label>
                    <textarea
                        v-model="form.teks_pengumuman"
                        rows="3"
                        class="input resize-none"
                        placeholder="Masukkan teks pengumuman yang berjalan di bagian bawah layar TV ruang tunggu..."
                    ></textarea>
                    <p class="mt-1 text-xs text-slate-400">Teks ini akan otomatis muncul pada layar monitor antrean ruang tunggu (/display).</p>
                    <p v-if="form.errors.teks_pengumuman" class="err">{{ form.errors.teks_pengumuman }}</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button class="btn-primary !py-3 !px-6 font-bold text-sm shadow-md" :disabled="form.processing">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                    <span>{{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}</span>
                </button>
            </div>
        </form>
    </div>
</template>
