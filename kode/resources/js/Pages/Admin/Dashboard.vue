<script setup>
import { Head, Link, usePoll } from '@inertiajs/vue3';

defineProps({
    ringkas: Object,
    perPoli: Array,
    jumlahPoli: Number,
    jumlahUser: Number,
});

usePoll(8000);

const lebar = (v, total) => (total ? Math.round((v / total) * 100) + '%' : '0%');
</script>

<template>
    <Head title="Dashboard Administrator" />

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Dashboard Administrator</h1>
                <p class="text-sm text-slate-500">Ringkasan performa dan volume antrean Puskesmas hari ini.</p>
            </div>
            <div class="flex items-center gap-2">
                <Link href="/admin/laporan" class="btn-primary text-xs font-bold">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Lihat Laporan Lengkap
                </Link>
            </div>
        </div>

        <!-- 4 Stat Counters -->
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="card !p-5 border-slate-200">
                <div class="flex items-center justify-between text-slate-400">
                    <span class="text-xs font-bold uppercase tracking-wider">Total Kunjungan</span>
                    <span class="text-lg">📋</span>
                </div>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ ringkas.total }}</p>
                <span class="mt-1 block text-[11px] text-slate-400">Kunjungan terdaftar hari ini</span>
            </div>

            <div class="card !p-5 border-emerald-200 bg-emerald-50/30">
                <div class="flex items-center justify-between text-emerald-700">
                    <span class="text-xs font-bold uppercase tracking-wider">Selesai Dilayani</span>
                    <span class="text-lg">✅</span>
                </div>
                <p class="mt-2 text-3xl font-black text-emerald-700">{{ ringkas.selesai }}</p>
                <span class="mt-1 block text-[11px] text-emerald-600">Pasien telah diperiksa dokter</span>
            </div>

            <div class="card !p-5 border-amber-200 bg-amber-50/30">
                <div class="flex items-center justify-between text-amber-700">
                    <span class="text-xs font-bold uppercase tracking-wider">Sedang Menunggu</span>
                    <span class="text-lg">⏳</span>
                </div>
                <p class="mt-2 text-3xl font-black text-amber-600">{{ ringkas.menunggu }}</p>
                <span class="mt-1 block text-[11px] text-amber-600">Pasien di ruang tunggu</span>
            </div>

            <div class="card !p-5 border-blue-200 bg-blue-50/30">
                <div class="flex items-center justify-between text-blue-700">
                    <span class="text-xs font-bold uppercase tracking-wider">Rata-rata Waktu Tunggu</span>
                    <span class="text-lg">⏱</span>
                </div>
                <p class="mt-2 text-3xl font-black text-blue-800">
                    {{ ringkas.rata_tunggu ?? '—' }}
                    <span v-if="ringkas.rata_tunggu !== null" class="text-sm font-semibold text-blue-600">menit</span>
                </p>
                <span class="mt-1 block text-[11px] text-blue-600">Perkiraan durasi pelayanan</span>
            </div>
        </div>

        <!-- Middle Section: Workload per Clinic & System Access -->
        <div class="grid gap-6 lg:grid-cols-12 items-start">
            <!-- Beban Kerja per Poli -->
            <section class="card lg:col-span-8 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Beban Pelayanan per Poliklinik</h2>
                        <p class="text-xs text-slate-500">Distribusi jumlah antrean dan progres pelayanan per poli.</p>
                    </div>
                    <Link href="/admin/poli" class="text-xs font-bold text-brand-700 hover:underline">Kelola Poli &rarr;</Link>
                </div>

                <p v-if="!perPoli.length" class="py-8 text-center text-xs text-slate-400">Belum ada poliklinik terdaftar.</p>

                <div v-else class="space-y-4">
                    <div v-for="p in perPoli" :key="p.kode" class="rounded-xl border border-slate-100 p-4 bg-slate-50/50">
                        <div class="mb-2 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-brand-100 font-bold text-brand-800 text-[11px]">
                                    {{ p.kode }}
                                </span>
                                <span class="font-bold text-slate-800 text-sm">{{ p.nama }}</span>
                            </div>
                            <span class="font-semibold text-slate-600">
                                <strong>{{ p.selesai }}</strong> dari {{ p.total }} selesai &bull; <span class="text-amber-600 font-bold">{{ p.menunggu }} menunggu</span>
                            </span>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-200">
                            <div
                                class="h-full rounded-full bg-gradient-to-r from-brand-600 to-emerald-500 transition-all duration-500"
                                :style="{ width: lebar(p.selesai, p.total) }"
                            ></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Sidebar: Sumber Pendaftaran & Akses Cepat -->
            <section class="space-y-6 lg:col-span-4">
                <!-- Sumber Pendaftaran -->
                <div class="card shadow-sm space-y-3">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Sumber Pendaftaran</h3>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                            <span class="flex items-center gap-2 text-slate-600">
                                <span class="h-2 w-2 rounded-full bg-blue-500"></span> Mandiri Online
                            </span>
                            <strong class="text-base text-slate-900">{{ ringkas.online }}</strong>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                            <span class="flex items-center gap-2 text-slate-600">
                                <span class="h-2 w-2 rounded-full bg-brand-600"></span> Petugas Loket
                            </span>
                            <strong class="text-base text-slate-900">{{ ringkas.loket }}</strong>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                            <span class="flex items-center gap-2 text-slate-600">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span> Terlewat
                            </span>
                            <strong class="text-base text-orange-700">{{ ringkas.dilewati }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Kelola Master Data -->
                <div class="card shadow-sm space-y-2">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700 mb-3">Kelola Master Data</h3>
                    <Link href="/admin/poli" class="btn-outline w-full justify-between !py-2.5">
                        <span class="flex items-center gap-2 font-bold">
                            <span>🏥</span> Poliklinik
                        </span>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600 font-bold">{{ jumlahPoli }} poli</span>
                    </Link>
                    <Link href="/admin/pengguna" class="btn-outline w-full justify-between !py-2.5">
                        <span class="flex items-center gap-2 font-bold">
                            <span>👤</span> Pengguna & Dokter
                        </span>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600 font-bold">{{ jumlahUser }} user</span>
                    </Link>
                    <Link href="/admin/laporan" class="btn-outline w-full justify-between !py-2.5">
                        <span class="flex items-center gap-2 font-bold">
                            <span>📊</span> Rekap & Laporan Kunjungan
                        </span>
                        <span class="text-brand-700 font-bold">&rarr;</span>
                    </Link>
                    <Link href="/admin/pengaturan" class="btn-outline w-full justify-between !py-2.5">
                        <span class="flex items-center gap-2 font-bold">
                            <span>⚙️</span> Pengaturan Puskesmas
                        </span>
                        <span class="text-brand-700 font-bold">&rarr;</span>
                    </Link>
                </div>
            </section>
        </div>
    </div>
</template>
