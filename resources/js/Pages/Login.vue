<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import {
    Activity,
    AlertCircle,
    ArrowLeft,
<<<<<<< HEAD
=======
    CheckCircle2,
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
    Clock,
    Eye,
    EyeOff,
    HeartPulse,
    Loader2,
    Lock,
    Mail,
    Shield,
    ShieldCheck,
    Stethoscope,
    Ticket,
    Tv,
} from 'lucide-vue-next';

defineProps({
    canDemoLogin: { type: Boolean, default: false },
});

const page = usePage();
const pengaturan = computed(() => page.props.pengaturan || {});

const form = useForm({ email: '', password: '', remember: false });
const showPassword = ref(false);

const masuk = () => form.post('/login', { onFinish: () => form.reset('password') });

const isiAkunDemo = (email) => {
    form.email = email;
    form.password = 'password';
    form.clearErrors();
};

const demoAccounts = [
    {
        label: 'Administrator',
        role: 'Kelola Sistem',
        email: 'admin@puskesmas.test',
        icon: Shield,
        badge: 'bg-emerald-100 text-emerald-700',
    },
    {
        label: 'Petugas Loket',
        role: 'Pendaftaran',
        email: 'loket@puskesmas.test',
        icon: Ticket,
        badge: 'bg-sky-100 text-sky-700',
    },
    {
        label: 'Dokter Poli Umum',
        role: 'Pemeriksaan',
        email: 'dokter.umum@puskesmas.test',
        icon: Stethoscope,
        badge: 'bg-teal-100 text-teal-700',
    },
    {
        label: 'Dokter Poli Gigi',
        role: 'Pemeriksaan',
        email: 'dokter.gigi@puskesmas.test',
        icon: Stethoscope,
        badge: 'bg-cyan-100 text-cyan-700',
    },
];

const highlights = [
    {
        title: 'Antrean Real-Time',
        desc: 'Sinkronisasi otomatis antara loket pendaftaran, ruang poli, dan layar display.',
        icon: Activity,
    },
    {
        title: 'Panggilan Terpadu',
        desc: 'Panggil pasien berikutnya atau ulangi panggilan suara langsung dari panel petugas.',
        icon: Tv,
    },
    {
        title: 'Efisien & Terukur',
        desc: 'Pantau waktu tunggu, jumlah pasien dilayani, dan laporan harian secara akurat.',
        icon: Clock,
    },
];

const namaInstansi = computed(() => pengaturan.value.nama_puskesmas || 'UPTD Puskesmas Bandar Jaya Barat');
const jamOperasional = computed(() => {
    const buka = pengaturan.value.jam_buka || '07:30';
    const tutup = pengaturan.value.jam_tutup || '14:00';
    return `${buka} – ${tutup} WIB`;
});
</script>

<template>
<<<<<<< HEAD
    <div class="w-full max-w-4xl">
        <Head title="Masuk Portal Petugas" />

        <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-2xl shadow-slate-900/10 lg:grid lg:grid-cols-12">
            <!-- Left Showcase Panel (Desktop) -->
            <div class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-brand-950 via-brand-800 to-emerald-700 p-8 text-white lg:col-span-5 lg:flex">
                <div class="bg-grid-pattern pointer-events-none absolute inset-0 opacity-35"></div>
                <div class="pointer-events-none absolute -bottom-20 -right-20 h-64 w-64 rounded-full bg-emerald-400/20 blur-3xl"></div>

                <div class="relative z-10">
                    <Link href="/" class="inline-flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/20 backdrop-blur-md">
                            <HeartPulse class="h-6 w-6 text-emerald-200" />
=======
    <div class="relative w-full max-w-5xl">
        <Head title="Masuk Portal Petugas" />

        <!-- Ambient Background Glow -->
        <div class="pointer-events-none absolute -top-16 -left-16 h-64 w-64 rounded-full bg-brand-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-16 -bottom-16 h-72 w-72 rounded-full bg-teal-400/20 blur-3xl"></div>

        <div class="relative grid overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-2xl shadow-slate-900/10 lg:grid-cols-12">
            <!-- Left Showcase Panel -->
            <div class="relative flex flex-col justify-between overflow-hidden bg-gradient-to-br from-brand-700 via-emerald-700 to-teal-800 p-7 text-white sm:p-9 lg:col-span-5">
                <!-- Decorative Pattern -->
                <div class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-emerald-400/20 blur-2xl"></div>
                <div
                    class="pointer-events-none absolute inset-0 opacity-10"
                    style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 24px 24px;"
                ></div>

                <div class="relative">
                    <Link
                        href="/"
                        class="inline-flex items-center gap-3 rounded-2xl bg-white/10 px-3.5 py-2 backdrop-blur-xs transition hover:bg-white/20"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-brand-700 shadow-sm">
                            <HeartPulse class="h-5 w-5" />
                        </span>
                        <div class="text-left">
                            <span class="block text-xs font-bold uppercase tracking-wider text-emerald-100">Sistem Antrean</span>
                            <span class="block text-sm font-extrabold leading-tight text-white">
                                {{ pengaturan.nama_puskesmas || 'UPTD Puskesmas Bandar Jaya Barat' }}
                            </span>
                        </div>
                    </Link>

                    <h2 class="mt-8 text-2xl font-black leading-snug tracking-tight sm:text-3xl">
                        Portal Petugas &amp; Tenaga Kesehatan
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-emerald-100/90">
                        Kelola pendaftaran pasien, pemanggilan antrean poliklinik, serta pantau kinerja layanan dalam satu tempat.
                    </p>

                    <div class="mt-8 hidden space-y-4 lg:block">
                        <div
                            v-for="item in highlights"
                            :key="item.title"
                            class="flex items-start gap-3.5 rounded-2xl border border-white/10 bg-white/10 p-3.5 backdrop-blur-xs"
                        >
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 text-emerald-100">
                                <component :is="item.icon" class="h-4.5 w-4.5" />
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-white">{{ item.title }}</h3>
                                <p class="mt-0.5 text-xs leading-relaxed text-emerald-100/85">{{ item.desc }}</p>
                            </div>
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                        </div>
                        <div class="leading-tight">
                            <span class="block text-sm font-black tracking-tight">SIM-ANTRI PRO</span>
                            <span class="block text-[11px] text-emerald-200">Puskesmas Digital</span>
                        </div>
                    </Link>

                    <h2 class="mt-8 text-2xl font-black leading-snug">
                        Portal Operasional Pelayanan & Manajemen Antrean
                    </h2>
                    <p class="mt-3 text-xs leading-relaxed text-emerald-100/85">
                        Akses terpusat untuk Petugas Loket, Dokter/Tenaga Medis, dan Administrator dalam mengelola antrean pasien harian secara real-time.
                    </p>
                </div>

                <div class="relative z-10 space-y-3 border-t border-white/15 pt-5 text-xs">
                    <div class="flex items-center gap-2.5 text-emerald-100">
                        <Clock class="h-4 w-4 shrink-0 text-emerald-300" />
                        <span>Jam Layanan: <strong class="text-white">{{ jamOperasional }}</strong></span>
                    </div>
<<<<<<< HEAD
                    <div class="flex items-center gap-2.5 text-emerald-100">
                        <ShieldCheck class="h-4 w-4 shrink-0 text-emerald-300" />
                        <span>Akses berbasis peran (Admin, Loket, Nakes)</span>
                    </div>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="p-7 sm:p-9 lg:col-span-7">
                <div class="text-center lg:text-left">
                    <Link
                        href="/"
                        class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-600/25 lg:hidden"
                    >
                        <HeartPulse class="h-6 w-6" />
                    </Link>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900">Masuk ke Portal Staf</h1>
                    <p class="mt-1 text-xs font-medium text-slate-500">{{ namaInstansi }}</p>
                </div>

                <!-- Demo Quick-Fill Buttons (Only in Local Environment) -->
                <div v-if="canDemoLogin" class="mt-6 rounded-2xl border border-slate-200/80 bg-slate-50/80 p-3.5">
                    <span class="mb-2.5 block text-center text-[11px] font-bold uppercase tracking-wider text-slate-500 lg:text-left">
                        Akun Demo (Klik untuk mengisi otomatis)
                    </span>
                    <div class="grid grid-cols-2 gap-2 text-xs">
=======
                </div>

                <div class="relative mt-8 hidden items-center gap-2 border-t border-white/15 pt-5 text-xs font-medium text-emerald-100/90 lg:flex">
                    <ShieldCheck class="h-4 w-4 shrink-0 text-emerald-200" />
                    <span>Akses terbatas khusus petugas loket, dokter/nakes, dan admin.</span>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="flex flex-col justify-center p-7 sm:p-10 lg:col-span-7">
                <div class="flex items-center justify-between gap-3">
                    <Link
                        href="/"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700"
                    >
                        <ArrowLeft class="h-3.5 w-3.5" />
                        <span>Beranda Publik</span>
                    </Link>

                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700 ring-1 ring-emerald-200/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Portal Aktif
                    </span>
                </div>

                <div class="mt-7">
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-[26px]">
                        Selamat Datang Kembali
                    </h1>
                    <p class="mt-1.5 text-sm text-slate-500">
                        Masukkan email dan kata sandi Anda untuk mengakses ruang kerja.
                    </p>
                </div>

                <!-- Demo Quick-Fill (Local Only) -->
                <div v-if="canDemoLogin" class="mt-6 rounded-2xl border border-emerald-200/70 bg-gradient-to-br from-emerald-50/70 to-slate-50 p-4">
                    <div class="mb-2.5 flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">
                            Akun Demo Cepat
                        </span>
                        <span class="text-[11px] font-medium text-slate-500">Klik untuk isi otomatis</span>
                    </div>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                        <button
                            v-for="acc in demoAccounts"
                            :key="acc.email"
                            type="button"
                            @click="isiAkunDemo(acc.email)"
<<<<<<< HEAD
                            class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-2.5 py-2 font-semibold text-slate-700 transition hover:border-brand-500 hover:bg-brand-50 hover:text-brand-800"
                        >
                            <component :is="acc.icon" class="h-3.5 w-3.5 shrink-0 text-brand-600" />
                            <span class="truncate">{{ acc.label }}</span>
=======
                            class="group flex cursor-pointer items-center gap-2.5 rounded-xl border px-3 py-2 text-left transition"
                            :class="
                                form.email === acc.email
                                    ? 'border-brand-500 bg-white ring-2 ring-brand-500/20 shadow-xs'
                                    : 'border-slate-200/90 bg-white/90 hover:border-brand-300 hover:bg-white'
                            "
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition" :class="acc.badge">
                                <component :is="acc.icon" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="truncate text-xs font-bold text-slate-800 group-hover:text-brand-700">
                                        {{ acc.label }}
                                    </span>
                                    <CheckCircle2 v-if="form.email === acc.email" class="h-3.5 w-3.5 shrink-0 text-brand-600" />
                                </div>
                                <span class="block truncate text-[11px] text-slate-400">{{ acc.role }}</span>
                            </div>
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                        </button>
                    </div>
                </div>

                <!-- Login Form -->
                <form class="mt-6 space-y-4" @submit.prevent="masuk">
                    <div>
                        <label class="label" for="email">Alamat Email</label>
                        <div class="relative">
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                class="input pl-10"
<<<<<<< HEAD
=======
                                :class="form.errors.email ? '!border-rose-400 !bg-rose-50/40 focus:!ring-rose-500/15' : ''"
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                                placeholder="nama@puskesmas.test"
                                autocomplete="username"
                            />
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <Mail class="h-4 w-4" />
                            </div>
                        </div>
<<<<<<< HEAD
                        <p v-if="form.errors.email" class="err">{{ form.errors.email }}</p>
=======
                        <p v-if="form.errors.email" class="err">
                            <AlertCircle class="h-3.5 w-3.5 shrink-0" />
                            <span>{{ form.errors.email }}</span>
                        </p>
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                    </div>

                    <div>
                        <label class="label" for="pw">Kata Sandi</label>
                        <div class="relative">
                            <input
                                id="pw"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                class="input pl-10 pr-10"
<<<<<<< HEAD
                                placeholder="••••••••"
=======
                                :class="form.errors.password ? '!border-rose-400 !bg-rose-50/40 focus:!ring-rose-500/15' : ''"
                                placeholder="Masukkan kata sandi"
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                                autocomplete="current-password"
                            />
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <Lock class="h-4 w-4" />
                            </div>
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
<<<<<<< HEAD
                                class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-slate-400 hover:text-slate-600"
                                aria-label="Tampilkan kata sandi"
=======
                                class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-slate-400 transition hover:text-slate-600"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                            >
                                <Eye v-if="!showPassword" class="h-4 w-4" />
                                <EyeOff v-else class="h-4 w-4" />
                            </button>
                        </div>
<<<<<<< HEAD
                        <p v-if="form.errors.password" class="err">{{ form.errors.password }}</p>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="flex cursor-pointer items-center gap-2 font-medium text-slate-600">
                            <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded accent-brand-600" />
=======
                        <p v-if="form.errors.password" class="err">
                            <AlertCircle class="h-3.5 w-3.5 shrink-0" />
                            <span>{{ form.errors.password }}</span>
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-1 text-xs">
                        <label class="flex cursor-pointer items-center gap-2 font-medium text-slate-600 select-none">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 accent-brand-600"
                            />
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button
                        type="submit"
<<<<<<< HEAD
                        class="btn-primary w-full !py-3 font-bold"
                        :disabled="form.processing"
                    >
                        <span>{{ form.processing ? 'Memeriksa Kredensial...' : 'Masuk ke Sistem' }}</span>
                    </button>
                </form>

                <div class="mt-6 border-t border-slate-100 pt-4 text-center lg:text-left">
                    <Link href="/" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-700 hover:underline">
                        <ArrowLeft class="h-3.5 w-3.5" />
                        <span>Kembali ke Beranda Publik</span>
                    </Link>
                </div>
=======
                        class="btn-primary mt-2 w-full !rounded-xl !py-3.5 text-sm font-bold shadow-lg shadow-brand-600/20"
                        :disabled="form.processing"
                    >
                        <Loader2 v-if="form.processing" class="h-4 w-4 animate-spin" />
                        <span>{{ form.processing ? 'Memeriksa Kredensial...' : 'Masuk ke Sistem' }}</span>
                    </button>
                </form>
>>>>>>> 5fb559e4e292e3a622172aeee23e04a208fd8335
            </div>
        </div>
    </div>
</template>
