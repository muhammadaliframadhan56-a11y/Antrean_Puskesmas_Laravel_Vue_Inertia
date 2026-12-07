<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, usePage, usePoll } from '@inertiajs/vue3';

defineProps({ papan: Array });
usePoll(5000, { only: ['papan'] });

const page = usePage();
const pengaturan = computed(() => page.props.pengaturan || {});

const cariInput = ref('');
const cari = () => {
    if (!cariInput.value.trim()) return;
    router.get('/cek-tiket', { q: cariInput.value.trim() });
};

const langkah = [
    {
        no: '01',
        judul: 'Pilih Poliklinik & Isi Data',
        deskripsi: 'Daftar mandiri dari smartphone Anda atau minta bantuan petugas di meja resepsionis loket.',
        tag: 'Mudah & Cepat',
    },
    {
        no: '02',
        judul: 'Terima Tiket Digital & Estimasi',
        deskripsi: 'Dapatkan kode antrean beserta perkiraan jam periksa dokter secara transparan.',
        tag: 'Transparan',
    },
    {
        no: '03',
        judul: 'Pantau Antrean Real-Time',
        deskripsi: 'Nomor antrean diperbarui otomatis di layar HP Anda tanpa perlu me-refresh halaman.',
        tag: 'Live Update',
    },
    {
        no: '04',
        judul: 'Panggilan Suara Otomatis',
        deskripsi: 'Sistem memanggil nomor dan mengarahkan Anda ke ruangan dokter poliklinik tujuan.',
        tag: 'Audio Suara',
    },
];

const dokterJadwal = [
    { poli: 'Poli Umum', dokter: 'dr. Ratna Wulandari', ruangan: 'Ruang 1', jam: '07.30 – 12.00 WIB', badge: 'Buka' },
    { poli: 'Poli Gigi', dokter: 'drg. Budi Santoso', ruangan: 'Ruang 2', jam: '08.00 – 12.30 WIB', badge: 'Buka' },
    { poli: 'Poli KIA & KB', dokter: 'Bd. Siti Rahayu, S.Tr.Keb', ruangan: 'Ruang 3', jam: '08.00 – 13.00 WIB', badge: 'Buka' },
    { poli: 'Poli Lansia', dokter: 'dr. Hendra Wijaya', ruangan: 'Ruang 4', jam: '08.00 – 12.00 WIB', badge: 'Buka' },
];

const faqs = [
    {
        q: 'Apakah saya bisa mendaftar antrean untuk hari besok?',
        a: 'Untuk menjaga akurasi antrean harian dan kepastian kehadiran, nomor antrean dibuka dan berlaku khusus pada hari pelayanan bersangkutan (dimulai pukul 07.00 WIB).',
    },
    {
        q: 'Apa yang harus dilakukan jika nomor antrean saya terlewat?',
        a: 'Jika nomor Anda sempat terlewat saat dipanggil, nomor Anda akan masuk ke daftar "Terlewat" dan dokter/nakes dapat memanggil Anda kembali segera setelah Anda melapor ke petugas.',
    },
    {
        q: 'Apakah pasien BPJS Kesehatan tetap harus membawa berkas?',
        a: 'Pasien BPJS dihimbau membawa KTP/KK asli dan kartu BPJS aktif (atau aplikasi Mobile JKN) untuk verifikasi kepesertaan saat memasuki ruang periksa.',
    },
];
</script>

<template>
    <Head title="Beranda Antrean Puskesmas" />

    <div class="space-y-12">
        <!-- Hero Section -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-950 via-brand-800 to-emerald-700 px-6 py-12 text-white shadow-xl sm:px-12 sm:py-16">
            <!-- Decorative background elements -->
            <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 h-80 w-80 rounded-full bg-brand-400/10 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-900/40 px-3.5 py-1 text-xs font-semibold text-emerald-200 backdrop-blur-md">
                        <span class="flex h-2 w-2 relative">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        </span>
                        {{ pengaturan.subjudul || 'Pelayanan Antrean Cerdas & Terintegrasi' }}
                    </div>

                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl leading-tight">
                        Antre dari mana saja, <br class="hidden sm:inline" />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-200 to-teal-100">dipanggil tepat waktu.</span>
                    </h1>

                    <p class="mt-4 max-w-xl text-base sm:text-lg text-emerald-100/90 leading-relaxed">
                        Ambil tiket antrean {{ pengaturan.nama_puskesmas || 'Puskesmas Bandar Jaya Barat' }} langsung dari HP Anda, pantau nomor yang sedang dipanggil secara real-time, dan hemat waktu berharga Anda.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <Link
                            href="/ambil-antrean"
                            class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-brand-900 shadow-lg hover:bg-emerald-50 hover:shadow-xl transition-all active:scale-[0.98]"
                        >
                            <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                            Ambil Nomor Antrean
                        </Link>
                        <a
                            href="/display"
                            target="_blank"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-md hover:bg-white/20 transition-all"
                        >
                            <svg class="h-5 w-5 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="15" x="2" y="3" rx="2"/><path d="M7 21h10M12 18v3"/></svg>
                            Buka Layar Display TV
                        </a>
                    </div>
                </div>

                <!-- Quick Check Ticket Box in Hero -->
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur-md">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/30 text-white font-bold">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white">Sudah Punya Tiket?</h3>
                                <p class="text-xs text-emerald-200">Cek status antrean Anda langsung di sini</p>
                            </div>
                        </div>

                        <form @submit.prevent="cari" class="mt-4 space-y-3">
                            <input
                                v-model="cariInput"
                                type="text"
                                placeholder="Masukkan Kode (A001) / NIK / No. HP"
                                class="w-full rounded-xl border border-white/30 bg-white/20 px-4 py-3 text-sm text-white placeholder-emerald-200/70 focus:border-white focus:bg-white/30 focus:outline-none focus:ring-2 focus:ring-white/40"
                            />
                            <button
                                type="submit"
                                class="w-full rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 py-3 text-sm font-bold text-white shadow-md hover:from-emerald-600 hover:to-teal-600 transition"
                            >
                                Cari Status Tiket
                            </button>
                        </form>

                        <div class="mt-4 border-t border-white/10 pt-3 text-[11px] text-emerald-200/80 flex items-center justify-between">
                            <span>Pasien BPJS & Umum</span>
                            <span>Cetak ulang tiket kapan saja</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Live Papan Antrean Section -->
        <section>
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-2xl font-black tracking-tight text-slate-900">Papan Antrean Poliklinik</h2>
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">Hari Ini</span>
                    </div>
                    <p class="text-sm text-slate-500">Pantau nomor yang sedang dipanggil di masing-masing ruang pelayanan.</p>
                </div>
                <div class="flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs text-slate-600 shadow-2xs">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    <span>Diperbarui otomatis</span>
                </div>
            </div>

            <div v-if="!papan.length" class="card text-center py-12 text-slate-400">
                <p class="font-semibold">Belum ada poliklinik aktif untuk hari ini.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="p in papan"
                    :key="p.id"
                    class="card card-hover relative flex flex-col justify-between overflow-hidden border-2 transition-all"
                    :class="p.sekarang ? 'border-brand-500/80 bg-gradient-to-b from-white to-emerald-50/40 shadow-md ring-4 ring-brand-500/10' : 'border-slate-200/80'"
                >
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-brand-100 font-black text-brand-800">
                                {{ p.kode }}
                            </span>
                            <span class="rounded-lg bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                                {{ p.ruangan ?? 'Lantai 1' }}
                            </span>
                        </div>

                        <h3 class="mt-3 text-lg font-bold text-slate-900">{{ p.nama }}</h3>

                        <!-- Now Calling Box -->
                        <div class="mt-4 rounded-xl border p-4 text-center transition"
                            :class="p.sekarang ? 'border-brand-300 bg-brand-500/10' : 'border-slate-100 bg-slate-50'">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Sedang Dipanggil</span>
                            <div class="mt-1 flex items-center justify-center gap-1">
                                <span class="text-4xl font-black tracking-tight" :class="p.sekarang ? 'text-brand-700 animate-pulse' : 'text-slate-300'">
                                    {{ p.sekarang ?? '—' }}
                                </span>
                            </div>
                            <span v-if="p.sekarang" class="mt-1 inline-block text-[10px] font-semibold text-brand-700">Menuju Ruang Periksa</span>
                            <span v-else class="mt-1 inline-block text-[10px] text-slate-400">Belum ada panggilan</span>
                        </div>
                    </div>

                    <!-- Queue statistics footer -->
                    <div class="mt-5 border-t border-slate-100 pt-3">
                        <div class="grid grid-cols-2 gap-2 text-center text-xs">
                            <div class="rounded-lg bg-amber-50 p-2 text-amber-900 border border-amber-100">
                                <span class="block text-[10px] text-amber-700 font-semibold uppercase">Menunggu</span>
                                <span class="text-base font-extrabold">{{ p.menunggu }}</span>
                            </div>
                            <div class="rounded-lg bg-slate-100 p-2 text-slate-800 border border-slate-200">
                                <span class="block text-[10px] text-slate-500 font-semibold uppercase">Selesai</span>
                                <span class="text-base font-extrabold">{{ p.selesai }}</span>
                            </div>
                        </div>

                        <Link
                            :href="`/ambil-antrean?poli=${p.id}`"
                            class="mt-3 flex w-full items-center justify-center gap-1 rounded-xl bg-slate-100 py-2 text-xs font-bold text-brand-700 hover:bg-brand-600 hover:text-white transition"
                        >
                            <span>Daftar di Poli Ini</span>
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Jadwal Dokter & Poliklinik Section -->
        <section class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-10 shadow-sm">
            <div class="max-w-2xl mx-auto text-center mb-8">
                <span class="rounded-full bg-brand-100 px-3 py-1 text-xs font-bold text-brand-800 uppercase tracking-wider">Pelayanan Medis</span>
                <h2 class="mt-2 text-2xl font-black text-slate-900 sm:text-3xl">Jadwal Praktik Dokter & Tenaga Medis</h2>
                <p class="mt-2 text-sm text-slate-500">Dokter dan tenaga medis yang bertugas melayani Anda hari ini.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="d in dokterJadwal" :key="d.poli" class="rounded-2xl border border-slate-100 bg-slate-50/60 p-5 hover:bg-white hover:border-brand-200 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <span class="rounded-lg bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800">{{ d.badge }}</span>
                        <span class="text-xs text-slate-400 font-semibold">{{ d.ruangan }}</span>
                    </div>
                    <h3 class="mt-3 text-base font-bold text-slate-900">{{ d.poli }}</h3>
                    <p class="mt-1 text-xs font-semibold text-brand-700">{{ d.dokter }}</p>
                    <div class="mt-3 pt-3 border-t border-slate-200/60 flex items-center justify-between text-[11px] text-slate-500">
                        <span>Jam Praktik:</span>
                        <strong class="text-slate-800">{{ d.jam }}</strong>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cara Kerja / Alur Pendaftaran -->
        <section class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-10 shadow-sm">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="rounded-full bg-brand-100 px-3 py-1 text-xs font-bold text-brand-800 uppercase tracking-wider">Alur Pelayanan</span>
                <h2 class="mt-2 text-2xl font-black text-slate-900 sm:text-3xl">4 Langkah Mudah Berobat Tanpa Antre</h2>
                <p class="mt-2 text-sm text-slate-500">Sistem dirancang untuk kenyamanan pasien dan ketertiban ruang tunggu.</p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="l in langkah" :key="l.no" class="relative rounded-2xl border border-slate-100 bg-slate-50/70 p-6 transition hover:bg-white hover:border-brand-200 hover:shadow-md">
                    <span class="text-3xl font-black text-brand-500/40">{{ l.no }}</span>
                    <span class="ml-2 inline-block rounded bg-brand-100 px-2 py-0.5 text-[10px] font-bold text-brand-700">{{ l.tag }}</span>
                    <h3 class="mt-3 text-base font-bold text-slate-900">{{ l.judul }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ l.deskripsi }}</p>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="max-w-3xl mx-auto space-y-4">
            <div class="text-center mb-6">
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700 uppercase tracking-wider">Bantuan</span>
                <h2 class="mt-2 text-2xl font-black text-slate-900">Pertanyaan Umum (FAQ)</h2>
            </div>

            <div v-for="(f, i) in faqs" :key="i" class="card !p-5 border border-slate-200">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-100 text-xs text-brand-800 font-bold">?</span>
                    {{ f.q }}
                </h3>
                <p class="mt-2 pl-7 text-xs leading-relaxed text-slate-600">{{ f.a }}</p>
            </div>
        </section>
    </div>
</template>
