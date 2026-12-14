<script setup>
import { computed } from 'vue';
import { Head, Link, usePage, usePoll } from '@inertiajs/vue3';
import {
    Activity,
    AlertTriangle,
    ArrowRight,
    BarChart3,
    Building2,
    CalendarDays,
    CheckCircle2,
    ClipboardList,
    Clock,
    Globe,
    MonitorPlay,
    Settings,
    Sparkles,
    Timer,
    UserCheck,
    Users,
} from 'lucide-vue-next';

const props = defineProps({
    ringkas: Object,
    perPoli: Array,
    jumlahPoli: Number,
    jumlahUser: Number,
});

usePoll(8000);

const page = usePage();
const pengaturan = computed(() => page.props.pengaturan || {});

const persen = (v, total) => (total ? Math.round((v / total) * 100) : 0);

const tingkatSelesai = computed(() => persen(props.ringkas?.selesai || 0, props.ringkas?.total || 0));

const tanggalHariIni = computed(() =>
    new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date()),
);

const totalSumber = computed(() => (props.ringkas?.online || 0) + (props.ringkas?.loket || 0));
const persenOnline = computed(() => persen(props.ringkas?.online || 0, totalSumber.value));
const persenLoket = computed(() => (totalSumber.value ? 100 - persenOnline.value : 0));

// SVG ring calculation (radius = 28, circumference = 2 * pi * 28 ≈ 175.93)
const ringCircumference = 175.93;
const ringOffset = computed(() => ringCircumference - (tingkatSelesai.value / 100) * ringCircumference);

const menuMaster = computed(() => [
    {
        href: '/admin/poli',
        label: 'Poliklinik',
        desc: 'Atur layanan & kode poli',
        badge: `${props.jumlahPoli ?? 0} poli`,
        icon: Building2,
        color: 'bg-emerald-50 text-emerald-700 ring-emerald-200/70',
    },
    {
        href: '/admin/pengguna',
        label: 'Pengguna & Dokter',
        desc: 'Akun petugas & nakes',
        badge: `${props.jumlahUser ?? 0} user`,
        icon: Users,
        color: 'bg-sky-50 text-sky-700 ring-sky-200/70',
    },
    {
        href: '/admin/laporan',
        label: 'Rekap & Laporan',
        desc: 'Ekspor CSV & statistik',
        badge: 'Buka',
        icon: BarChart3,
        color: 'bg-violet-50 text-violet-700 ring-violet-200/70',
    },
    {
        href: '/admin/pengaturan',
        label: 'Pengaturan',
        desc: 'Identitas & jam layanan',
        badge: 'Atur',
        icon: Settings,
        color: 'bg-amber-50 text-amber-700 ring-amber-200/70',
    },
]);
</script>

<template>
    <div>
        <Head title="Dashboard Administrator" />

        <div class="space-y-6">
            <!-- Hero Command Banner -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-emerald-700 to-teal-800 p-6 text-white shadow-xl shadow-emerald-900/10 sm:p-8">
                <div class="pointer-events-none absolute -top-20 -right-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-emerald-400/20 blur-2xl"></div>
                <div
                    class="pointer-events-none absolute inset-0 opacity-10"
                    style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 22px 22px;"
                ></div>

<<<<<<< HEAD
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
=======
                <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 font-bold text-emerald-50 backdrop-blur-xs">
                                <span class="relative flex h-2 w-2">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-300"></span>
                                </span>
                                Live Monitoring · 8 dtk
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-black/15 px-3 py-1 font-medium text-emerald-100">
                                <CalendarDays class="h-3.5 w-3.5" />
                                {{ tanggalHariIni }}
                            </span>
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                        </div>

                        <div>
                            <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                                Dashboard Administrator
                            </h1>
                            <p class="mt-1 max-w-2xl text-sm text-emerald-100/90">
                                Ringkasan performa pelayanan dan volume antrean hari ini di
                                <strong class="font-bold text-white">{{ pengaturan.nama_puskesmas || 'Puskesmas' }}</strong>.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 pt-1">
                            <Link
                                href="/admin/laporan"
                                class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-brand-800 shadow-sm transition hover:bg-emerald-50 active:scale-[0.98]"
                            >
                                <BarChart3 class="h-4 w-4 text-brand-600" />
                                <span>Lihat Laporan Lengkap</span>
                            </Link>
                            <Link
                                href="/display"
                                class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-xs font-bold text-white backdrop-blur-xs transition hover:bg-white/20 active:scale-[0.98]"
                            >
                                <MonitorPlay class="h-4 w-4" />
                                <span>Buka Layar Display</span>
                            </Link>
                        </div>
                    </div>

                    <!-- Circular Completion Widget -->
                    <div class="flex items-center gap-4 self-start rounded-2xl border border-white/15 bg-white/10 px-5 py-4 backdrop-blur-xs lg:self-center">
                        <div class="relative flex h-16 w-16 shrink-0 items-center justify-center">
                            <svg class="h-16 w-16 -rotate-90" viewBox="0 0 68 68">
                                <circle
                                    cx="34"
                                    cy="34"
                                    r="28"
                                    fill="none"
                                    stroke="rgba(255,255,255,0.2)"
                                    stroke-width="6"
                                />
                                <circle
                                    cx="34"
                                    cy="34"
                                    r="28"
                                    fill="none"
                                    stroke="#ffffff"
                                    stroke-width="6"
                                    stroke-linecap="round"
                                    :stroke-dasharray="ringCircumference"
                                    :stroke-dashoffset="ringOffset"
                                    class="transition-all duration-700"
                                />
                            </svg>
                            <span class="absolute text-sm font-black tabular-nums text-white">{{ tingkatSelesai }}%</span>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-emerald-200">
                                Tingkat Selesai
                            </span>
                            <p class="mt-0.5 text-lg font-black tabular-nums text-white">
                                {{ ringkas.selesai }} <span class="text-xs font-semibold text-emerald-100">/ {{ ringkas.total }} pasien</span>
                            </p>
                            <span class="mt-0.5 inline-flex items-center gap-1 text-[11px] text-emerald-100/90">
                                <Sparkles class="h-3 w-3" /> Progres pelayanan hari ini
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4 KPI Stat Cards -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Kunjungan -->
                <div class="card card-hover group relative overflow-hidden !p-5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-slate-600 to-slate-400"></div>
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Kunjungan</span>
                            <p class="mt-2 text-3xl font-black tabular-nums text-slate-900">{{ ringkas.total }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-700 transition group-hover:scale-105">
                            <ClipboardList class="h-5 w-5" />
                        </span>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3 text-[11px] text-slate-500">
                        <span>Terdaftar hari ini</span>
                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-bold tabular-nums text-slate-700">
                            {{ ringkas.online }} online · {{ ringkas.loket }} loket
                        </span>
                    </div>
                </div>

                <!-- Selesai Dilayani -->
                <div class="card card-hover group relative overflow-hidden border-emerald-200/80 !p-5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-600 to-emerald-400"></div>
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai Dilayani</span>
                            <p class="mt-2 text-3xl font-black tabular-nums text-emerald-700">{{ ringkas.selesai }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 transition group-hover:scale-105">
                            <CheckCircle2 class="h-5 w-5" />
                        </span>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-emerald-100/80 pt-3 text-[11px] text-emerald-700">
                        <span>Telah diperiksa</span>
                        <span class="rounded-md bg-emerald-100 px-2 py-0.5 font-bold tabular-nums text-emerald-800">
                            {{ tingkatSelesai }}% tuntas
                        </span>
                    </div>
                </div>

                <!-- Sedang Menunggu -->
                <div class="card card-hover group relative overflow-hidden border-amber-200/80 !p-5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 to-orange-400"></div>
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Sedang Menunggu</span>
                            <p class="mt-2 text-3xl font-black tabular-nums text-amber-600">{{ ringkas.menunggu }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-700 transition group-hover:scale-105">
                            <Clock class="h-5 w-5" />
                        </span>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-amber-100/80 pt-3 text-[11px] text-amber-700">
                        <span>Di ruang tunggu</span>
                        <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-100 px-2 py-0.5 font-bold text-amber-800">
                            <span v-if="ringkas.menunggu > 0" class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-600"></span>
                            {{ ringkas.menunggu > 0 ? 'Aktif antre' : 'Terkendali' }}
                        </span>
                    </div>
                </div>

                <!-- Rata-rata Tunggu -->
                <div class="card card-hover group relative overflow-hidden border-blue-200/80 !p-5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 to-cyan-400"></div>
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700">Rata-rata Tunggu</span>
                            <p class="mt-2 text-3xl font-black tabular-nums text-blue-800">
                                {{ ringkas.rata_tunggu ?? '—' }}
                                <span v-if="ringkas.rata_tunggu !== null" class="text-sm font-bold text-blue-600">mnt</span>
                            </p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-100 text-blue-700 transition group-hover:scale-105">
                            <Timer class="h-5 w-5" />
                        </span>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-blue-100/80 pt-3 text-[11px] text-blue-700">
                        <span>Durasi panggilan</span>
                        <span class="rounded-md bg-blue-100 px-2 py-0.5 font-bold text-blue-800">
                            {{ ringkas.rata_tunggu === null ? 'Belum ada data' : ringkas.rata_tunggu <= 15 ? 'Cepat' : 'Normal' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Middle Analytics & Operations Grid -->
            <div class="grid items-start gap-6 lg:grid-cols-12">
                <!-- Beban Pelayanan per Poliklinik -->
                <section class="card lg:col-span-8">
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700 ring-1 ring-brand-200/70">
                                <Activity class="h-5 w-5" />
                            </span>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900">Beban Pelayanan per Poliklinik</h2>
                                <p class="text-xs text-slate-500">Distribusi volume pasien dan progres layanan tiap poli hari ini.</p>
                            </div>
                        </div>
                        <Link
                            href="/admin/poli"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-brand-200 bg-brand-50/70 px-3 py-1.5 text-xs font-bold text-brand-700 transition hover:bg-brand-100"
                        >
                            <span>Kelola Poli</span>
                            <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </div>

                    <div v-if="!perPoli.length" class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 py-12 text-center">
                        <Building2 class="h-8 w-8 text-slate-300" />
                        <p class="mt-2 text-sm font-semibold text-slate-500">Belum ada poliklinik terdaftar.</p>
                        <Link href="/admin/poli" class="mt-3 text-xs font-bold text-brand-700 hover:underline">
                            + Tambah Poliklinik Sekarang
                        </Link>
                    </div>

                    <div v-else class="space-y-3.5">
                        <div
                            v-for="p in perPoli"
                            :key="p.kode"
                            class="group rounded-2xl border border-slate-200/70 bg-gradient-to-r from-slate-50/80 to-white p-4 transition hover:border-brand-200 hover:shadow-sm"
                        >
                            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-emerald-600 text-xs font-black text-white shadow-xs">
                                        {{ p.kode }}
                                    </span>
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">{{ p.nama }}</h3>
                                        <span class="text-[11px] font-medium text-slate-500">
                                            {{ p.total }} total kunjungan
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-lg bg-emerald-50 px-2.5 py-1 font-bold tabular-nums text-emerald-700 ring-1 ring-emerald-200/60">
                                        {{ p.selesai }} selesai
                                    </span>
                                    <span
                                        class="rounded-lg px-2.5 py-1 font-bold tabular-nums ring-1"
                                        :class="
                                            p.menunggu > 0
                                                ? 'bg-amber-50 text-amber-700 ring-amber-200/70'
                                                : 'bg-slate-100 text-slate-500 ring-slate-200/70'
                                        "
                                    >
                                        {{ p.menunggu }} menunggu
                                    </span>
                                    <span class="min-w-[48px] rounded-lg bg-slate-900 px-2.5 py-1 text-center text-[11px] font-extrabold tabular-nums text-white">
                                        {{ persen(p.selesai, p.total) }}%
                                    </span>
                                </div>
                            </div>

                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-200/80">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-brand-600 via-emerald-500 to-teal-400 transition-all duration-500"
                                    :style="{ width: persen(p.selesai, p.total) + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Sidebar Analytics & Quick Actions -->
                <section class="space-y-6 lg:col-span-4">
                    <!-- Sumber Pendaftaran & Terlewat -->
                    <div class="card space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                                Sumber Pendaftaran
                            </h3>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-slate-600">
                                {{ totalSumber }} total
                            </span>
                        </div>

                        <!-- Stacked Proportion Bar -->
                        <div>
                            <div class="flex h-3 overflow-hidden rounded-full bg-slate-100">
                                <div
                                    class="bg-blue-500 transition-all duration-500"
                                    :style="{ width: persenOnline + '%' }"
                                    title="Mandiri Online"
                                ></div>
                                <div
                                    class="bg-brand-600 transition-all duration-500"
                                    :style="{ width: persenLoket + '%' }"
                                    title="Petugas Loket"
                                ></div>
                            </div>
                        </div>

                        <div class="space-y-2.5 text-xs">
                            <div class="flex items-center justify-between rounded-xl border border-blue-100 bg-blue-50/50 p-3">
                                <span class="flex items-center gap-2.5 font-semibold text-slate-700">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                                        <Globe class="h-3.5 w-3.5" />
                                    </span>
                                    Mandiri Online
                                </span>
                                <div class="text-right">
                                    <strong class="block text-base leading-none font-black tabular-nums text-slate-900">{{ ringkas.online }}</strong>
                                    <span class="text-[10px] font-bold text-blue-600">{{ persenOnline }}%</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between rounded-xl border border-emerald-100 bg-emerald-50/50 p-3">
                                <span class="flex items-center gap-2.5 font-semibold text-slate-700">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                                        <UserCheck class="h-3.5 w-3.5" />
                                    </span>
                                    Petugas Loket
                                </span>
                                <div class="text-right">
                                    <strong class="block text-base leading-none font-black tabular-nums text-slate-900">{{ ringkas.loket }}</strong>
                                    <span class="text-[10px] font-bold text-emerald-600">{{ persenLoket }}%</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between rounded-xl border border-orange-200/70 bg-orange-50/60 p-3">
                                <span class="flex items-center gap-2.5 font-semibold text-orange-900">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-orange-100 text-orange-700">
                                        <AlertTriangle class="h-3.5 w-3.5" />
                                    </span>
                                    Antrean Terlewat
                                </span>
                                <strong class="text-base font-black tabular-nums text-orange-700">{{ ringkas.dilewati }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Kelola Master Data -->
                    <div class="card space-y-3">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                            Kelola Master Data
                        </h3>
                        <div class="space-y-2">
                            <Link
                                v-for="item in menuMaster"
                                :key="item.href"
                                :href="item.href"
                                class="group flex items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-3 transition hover:border-brand-300 hover:bg-brand-50/30 hover:shadow-xs"
                            >
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl ring-1 transition group-hover:scale-105" :class="item.color">
                                        <component :is="item.icon" class="h-4 w-4" />
                                    </span>
                                    <div>
                                        <span class="block text-xs font-bold text-slate-800 group-hover:text-brand-800">
                                            {{ item.label }}
                                        </span>
                                        <span class="block text-[11px] text-slate-400">{{ item.desc }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-slate-600 group-hover:bg-brand-100 group-hover:text-brand-800">
                                        {{ item.badge }}
                                    </span>
                                    <ArrowRight class="h-3.5 w-3.5 text-slate-400 transition-transform group-hover:translate-x-0.5 group-hover:text-brand-700" />
                                </div>
                            </Link>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
