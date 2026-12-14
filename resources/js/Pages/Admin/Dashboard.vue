<script setup>
import { Head, Link, usePoll } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    Building2,
    CheckCircle2,
    ClipboardList,
    Clock,
    Settings,
    Timer,
    Users,
} from 'lucide-vue-next';

defineProps({
    ringkas: Object,
    perPoli: Array,
    jumlahPoli: Number,
    jumlahUser: Number,
});

usePoll(8000);

const persen = (v, total) => (total ? Math.round((v / total) * 100) : 0);
</script>

<template>
    <div>
        <Head title="Dashboard Administrator" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Dashboard Administrator</h1>
                    <p class="mt-0.5 text-sm text-slate-500">Ringkasan performa dan volume antrean Puskesmas hari ini.</p>
                </div>
                <Link href="/admin/laporan" class="btn-primary text-xs font-bold">
                    <BarChart3 class="h-4 w-4" />
                    <span>Lihat Laporan Lengkap</span>
                </Link>
            </div>

            <!-- 4 Stat Counters -->
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="card relative overflow-hidden !p-5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-slate-300"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kunjungan</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                            <ClipboardList class="h-4 w-4" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tabular-nums text-slate-900">{{ ringkas.total }}</p>
                    <span class="mt-1 block text-[11px] text-slate-400">Kunjungan terdaftar hari ini</span>
                </div>

                <div class="card relative overflow-hidden border-emerald-200/80 bg-gradient-to-b from-white to-emerald-50/40 !p-5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-emerald-500"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Selesai Dilayani</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <CheckCircle2 class="h-4 w-4" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tabular-nums text-emerald-700">{{ ringkas.selesai }}</p>
                    <span class="mt-1 block text-[11px] text-emerald-600">Pasien telah diperiksa dokter</span>
                </div>

                <div class="card relative overflow-hidden border-amber-200/80 bg-gradient-to-b from-white to-amber-50/40 !p-5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-amber-500"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Sedang Menunggu</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <Clock class="h-4 w-4" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tabular-nums text-amber-600">{{ ringkas.menunggu }}</p>
                    <span class="mt-1 block text-[11px] text-amber-600">Pasien di ruang tunggu</span>
                </div>

                <div class="card relative overflow-hidden border-blue-200/80 bg-gradient-to-b from-white to-blue-50/40 !p-5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-blue-500"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Rata-rata Tunggu</span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                            <Timer class="h-4 w-4" />
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-black tabular-nums text-blue-800">
                        {{ ringkas.rata_tunggu ?? '—' }}
                        <span v-if="ringkas.rata_tunggu !== null" class="text-sm font-semibold text-blue-600">menit</span>
                    </p>
                    <span class="mt-1 block text-[11px] text-blue-600">Perkiraan durasi tunggu</span>
                </div>
            </div>

            <!-- Middle Section -->
            <div class="grid items-start gap-6 lg:grid-cols-12">
                <!-- Beban Kerja per Poli -->
                <section class="card lg:col-span-8">
                    <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Beban Pelayanan per Poliklinik</h2>
                            <p class="text-xs text-slate-500">Distribusi jumlah antrean dan progres pelayanan per poli.</p>
                        </div>
                        <Link href="/admin/poli" class="inline-flex items-center gap-1 text-xs font-bold text-brand-700 hover:underline">
                            <span>Kelola Poli</span>
                            <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </div>

                    <p v-if="!perPoli.length" class="py-8 text-center text-xs text-slate-400">Belum ada poliklinik terdaftar.</p>

                    <div v-else class="space-y-4">
                        <div v-for="p in perPoli" :key="p.kode" class="rounded-xl border border-slate-100 bg-slate-50/60 p-4">
                            <div class="mb-2 flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-100 text-[11px] font-bold text-brand-800">
                                        {{ p.kode }}
                                    </span>
                                    <span class="text-sm font-bold text-slate-800">{{ p.nama }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold tabular-nums text-slate-600">
                                        <strong>{{ p.selesai }}</strong> / {{ p.total }} selesai &bull;
                                        <span class="font-bold text-amber-600">{{ p.menunggu }} menunggu</span>
                                    </span>
                                    <span class="rounded-md bg-white px-2 py-0.5 text-[11px] font-bold tabular-nums text-brand-700 ring-1 ring-slate-200/80">
                                        {{ persen(p.selesai, p.total) }}%
                                    </span>
                                </div>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-200">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-brand-600 to-emerald-500 transition-all duration-500"
                                    :style="{ width: persen(p.selesai, p.total) + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Sidebar Summary -->
                <section class="space-y-6 lg:col-span-4">
                    <div class="card space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Sumber Pendaftaran</h3>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                                <span class="flex items-center gap-2 text-slate-600">
                                    <span class="h-2 w-2 rounded-full bg-blue-500"></span> Mandiri Online
                                </span>
                                <strong class="text-base tabular-nums text-slate-900">{{ ringkas.online }}</strong>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                                <span class="flex items-center gap-2 text-slate-600">
                                    <span class="h-2 w-2 rounded-full bg-brand-600"></span> Petugas Loket
                                </span>
                                <strong class="text-base tabular-nums text-slate-900">{{ ringkas.loket }}</strong>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                                <span class="flex items-center gap-2 text-slate-600">
                                    <span class="h-2 w-2 rounded-full bg-orange-500"></span> Terlewat
                                </span>
                                <strong class="text-base tabular-nums text-orange-700">{{ ringkas.dilewati }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="card space-y-2">
                        <h3 class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Kelola Master Data</h3>
                        <Link href="/admin/poli" class="btn-outline w-full justify-between !py-2.5 text-xs">
                            <span class="flex items-center gap-2 font-bold">
                                <Building2 class="h-4 w-4 text-brand-600" /> Poliklinik
                            </span>
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold tabular-nums text-slate-600">{{ jumlahPoli }} poli</span>
                        </Link>
                        <Link href="/admin/pengguna" class="btn-outline w-full justify-between !py-2.5 text-xs">
                            <span class="flex items-center gap-2 font-bold">
                                <Users class="h-4 w-4 text-brand-600" /> Pengguna & Dokter
                            </span>
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold tabular-nums text-slate-600">{{ jumlahUser }} user</span>
                        </Link>
                        <Link href="/admin/laporan" class="btn-outline w-full justify-between !py-2.5 text-xs">
                            <span class="flex items-center gap-2 font-bold">
                                <BarChart3 class="h-4 w-4 text-brand-600" /> Rekap & Laporan
                            </span>
                            <ArrowRight class="h-3.5 w-3.5 text-brand-700" />
                        </Link>
                        <Link href="/admin/pengaturan" class="btn-outline w-full justify-between !py-2.5 text-xs">
                            <span class="flex items-center gap-2 font-bold">
                                <Settings class="h-4 w-4 text-brand-600" /> Pengaturan Puskesmas
                            </span>
                            <ArrowRight class="h-3.5 w-3.5 text-brand-700" />
                        </Link>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
