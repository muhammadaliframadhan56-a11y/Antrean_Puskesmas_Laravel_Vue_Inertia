<script setup>
import { computed, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flash = computed(() => page.props.flash);
const menuBuka = ref(false);
const modalCek = ref(false);
const inputCek = ref('');

const cariTiket = () => {
    if (!inputCek.value.trim()) return;
    router.get('/cek-tiket', { q: inputCek.value.trim() }, {
        onFinish: () => {
            modalCek.value = false;
            inputCek.value = '';
        }
    });
};

const menu = computed(() => {
    const m = [
        { label: 'Beranda', href: '/', icon: 'home' },
        { label: 'Ambil Antrean', href: '/ambil-antrean', icon: 'ticket' },
        { label: 'Layar Antrean', href: '/display', icon: 'tv', newTab: true, live: true },
    ];
    const role = user.value?.role;
    if (role === 'admin') {
        m.push(
            { label: 'Dashboard', href: '/admin', icon: 'grid' },
            { label: 'Loket', href: '/loket', icon: 'desk' },
            { label: 'Panel Dokter', href: '/nakes', icon: 'stethoscope' },
            { label: 'Poli', href: '/admin/poli', icon: 'building' },
            { label: 'Pengguna', href: '/admin/pengguna', icon: 'users' },
            { label: 'Laporan', href: '/admin/laporan', icon: 'chart' },
            { label: 'Pengaturan', href: '/admin/pengaturan', icon: 'settings' },
        );
    } else if (role === 'petugas') {
        m.push({ label: 'Loket Pendaftaran', href: '/loket', icon: 'desk' });
    } else if (role === 'nakes') {
        m.push({ label: 'Panel Dokter', href: '/nakes', icon: 'stethoscope' });
    }
    return m;
});

const aktif = (href) => (href === '/' ? page.url === '/' : page.url.startsWith(href));
const keluar = () => router.post('/logout');

const labelRole = {
    admin: 'Administrator',
    petugas: 'Petugas Loket',
    nakes: 'Dokter / Nakes',
};
</script>

<template>
    <div class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">
        <!-- Top Notification / Emergency Bar -->
        <div class="no-print border-b border-emerald-900/10 bg-gradient-to-r from-emerald-900 via-brand-800 to-emerald-900 px-4 py-1.5 text-xs text-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-2 w-2 relative">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    <span class="font-medium">Layanan Buka Hari Ini</span>
                    <span class="hidden sm:inline text-emerald-200">|</span>
                    <span class="hidden sm:inline text-emerald-100">Senin – Sabtu: 07.30 – 14.00 WIB</span>
                </div>
                <div class="flex items-center gap-4 text-emerald-100">
                    <span class="hidden md:inline">Hotline Darurat: <strong class="text-white">119</strong></span>
                    <button
                        @click="modalCek = true"
                        class="inline-flex items-center gap-1 font-semibold text-emerald-200 hover:text-white transition"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <span>Cek Tiket Saya</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sticky Header Navigation -->
        <header class="no-print sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md shadow-xs">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
                <!-- Brand Logo -->
                <Link href="/" class="group flex items-center gap-3 transition">
                    <div class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-md shadow-brand-600/30 group-hover:scale-105 transition-transform">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 6v12m-6-6h12" />
                        </svg>
                        <div class="absolute -bottom-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-white text-brand-700 shadow-xs">
                            <svg class="h-2.5 w-2.5 fill-current" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </div>
                    </div>
                    <div class="leading-tight">
                        <div class="flex items-center gap-1.5">
                            <span class="text-base font-extrabold tracking-tight text-slate-900 group-hover:text-brand-700 transition">PUSKESMAS DIGITAL</span>
                            <span class="rounded bg-brand-100 px-1.5 py-0.2 text-[10px] font-bold text-brand-800">SIM-ANTRI</span>
                        </div>
                        <span class="block text-xs font-medium text-slate-500">Bandar Jaya Barat</span>
                    </div>
                </Link>

                <!-- Mobile Menu Button -->
                <div class="flex items-center gap-2 lg:hidden">
                    <button
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100"
                        @click="modalCek = true"
                        aria-label="Cari Tiket"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </button>
                    <button
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-700 hover:bg-slate-100"
                        @click="menuBuka = !menuBuka"
                        aria-label="Toggle Menu"
                    >
                        <svg v-if="!menuBuka" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
                        <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden items-center gap-1 lg:flex">
                    <template v-for="m in menu" :key="m.href">
                        <a
                            v-if="m.newTab"
                            :href="m.href"
                            target="_blank"
                            class="group relative inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition"
                        >
                            <span>{{ m.label }}</span>
                            <span v-if="m.live" class="inline-flex items-center gap-1 rounded-full bg-rose-100 px-1.5 py-0.5 text-[10px] font-bold text-rose-700">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-rose-600"></span> LIVE
                            </span>
                            <svg class="h-3.5 w-3.5 text-slate-400 group-hover:text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6m4-3h6v6m-11 5L21 3"/></svg>
                        </a>
                        <Link
                            v-else
                            :href="m.href"
                            class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-semibold transition"
                            :class="aktif(m.href) ? 'bg-brand-50 text-brand-700 ring-1 ring-brand-500/20 shadow-2xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
                        >
                            {{ m.label }}
                        </Link>
                    </template>

                    <!-- User Actions -->
                    <div class="ml-3 flex items-center gap-2 border-l border-slate-200 pl-3">
                        <Link v-if="!user" href="/login" class="btn-primary !py-2 !px-4 text-xs font-bold uppercase tracking-wider">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4m-5-4 5-5-5-5m5 5H3"/></svg>
                            Masuk Petugas
                        </Link>
                        <div v-else class="flex items-center gap-2">
                            <div class="text-right">
                                <span class="block text-xs font-bold text-slate-800">{{ user.name }}</span>
                                <span class="block text-[10px] font-semibold text-brand-700 uppercase tracking-wider">{{ labelRole[user.role] ?? user.role }}</span>
                            </div>
                            <button
                                @click="keluar"
                                title="Keluar dari sistem"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-500 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600 transition"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Mobile Drawer Menu -->
            <div v-if="menuBuka" class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden shadow-lg space-y-2">
                <template v-for="m in menu" :key="m.href">
                    <a
                        v-if="m.newTab"
                        :href="m.href"
                        target="_blank"
                        class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        <span>{{ m.label }}</span>
                        <span v-if="m.live" class="rounded bg-rose-100 px-1.5 py-0.5 text-[10px] font-bold text-rose-700">LIVE</span>
                    </a>
                    <Link
                        v-else
                        :href="m.href"
                        class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold"
                        :class="aktif(m.href) ? 'bg-brand-50 text-brand-700 font-bold' : 'text-slate-700 hover:bg-slate-50'"
                        @click="menuBuka = false"
                    >
                        <span>{{ m.label }}</span>
                    </Link>
                </template>

                <div class="pt-3 border-t border-slate-100">
                    <Link v-if="!user" href="/login" class="btn-primary w-full" @click="menuBuka = false">Masuk Petugas</Link>
                    <div v-else class="space-y-2">
                        <div class="rounded-xl bg-slate-50 p-2.5 text-xs">
                            <span class="block font-bold text-slate-800">{{ user.name }}</span>
                            <span class="text-brand-700 font-medium">{{ labelRole[user.role] }}</span>
                        </div>
                        <button class="btn-outline w-full text-rose-600 hover:bg-rose-50" @click="keluar">Keluar</button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Alert Messages -->
        <div v-if="flash.success || flash.error" class="no-print mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6">
            <div
                v-if="flash.success"
                class="flex items-center justify-between rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900 shadow-xs"
            >
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ flash.success }}</span>
                </div>
            </div>
            <div
                v-if="flash.error"
                class="flex items-center justify-between rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3.5 text-sm text-rose-900 shadow-xs"
            >
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span class="font-medium">{{ flash.error }}</span>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8">
            <slot />
        </main>

        <!-- Modal Cek Status Tiket -->
        <div v-if="modalCek" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-800">Cari & Cek Status Tiket</h3>
                    <button @click="modalCek = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
                </div>
                <form @submit.prevent="cariTiket" class="mt-4 space-y-3">
                    <p class="text-xs text-slate-500">Masukkan kode antrean hari ini (misal: <strong>A001</strong>), NIK 16 digit, atau nomor HP saat mendaftar.</p>
                    <input
                        v-model="inputCek"
                        autofocus
                        class="input"
                        placeholder="Contoh: A001 / 1802... / 0812..."
                    />
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalCek = false" class="btn-outline">Batal</button>
                        <button type="submit" class="btn-primary">Temukan Tiket</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modern Puskesmas Footer -->
        <footer class="no-print mt-auto border-t border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Brand Column -->
                    <div class="space-y-3">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-600 text-white font-bold">
                                +
                            </div>
                            <span class="font-extrabold text-slate-900">UPTD PUSKESMAS</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-500">
                            Puskesmas Bandar Jaya Barat berkomitmen menyediakan layanan kesehatan primer yang terintegrasi, transparan, dan ramah masyarakat.
                        </p>
                        <div class="flex items-center gap-2 text-xs font-semibold text-brand-700">
                            <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
                            Terakreditasi Paripurna Kemenkes RI
                        </div>
                    </div>

                    <!-- Hours Column -->
                    <div class="space-y-2.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Jam Pelayanan Loket</h4>
                        <ul class="space-y-1.5 text-xs text-slate-600">
                            <li class="flex justify-between"><span>Senin – Kamis:</span> <strong class="text-slate-800">07.30 – 12.00 WIB</strong></li>
                            <li class="flex justify-between"><span>Jumat:</span> <strong class="text-slate-800">07.30 – 11.00 WIB</strong></li>
                            <li class="flex justify-between"><span>Sabtu:</span> <strong class="text-slate-800">07.30 – 12.00 WIB</strong></li>
                            <li class="flex justify-between"><span>UGD & Bersalin:</span> <strong class="text-brand-700 font-bold">24 Jam Setiap Hari</strong></li>
                        </ul>
                    </div>

                    <!-- Contact Column -->
                    <div class="space-y-2.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Kontak & Lokasi</h4>
                        <ul class="space-y-1.5 text-xs text-slate-600">
                            <li>Jl. Proklamator Raya No. 45, Bandar Jaya Barat, Kab. Lampung Tengah</li>
                            <li>Telepon: (0725) 529123</li>
                            <li>WhatsApp Aduan: 0821-7788-9900</li>
                            <li>Layanan Gawat Darurat: <strong class="text-rose-600">119</strong></li>
                        </ul>
                    </div>

                    <!-- Quick Links Column -->
                    <div class="space-y-2.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Akses Cepat</h4>
                        <ul class="space-y-1.5 text-xs">
                            <li><Link href="/ambil-antrean" class="text-slate-600 hover:text-brand-700 transition">Daftar Antrean Online</Link></li>
                            <li><a href="/display" target="_blank" class="text-slate-600 hover:text-brand-700 transition">Layar TV Ruang Tunggu</a></li>
                            <li><button @click="modalCek = true" class="text-slate-600 hover:text-brand-700 transition">Cek Tiket Pasien</button></li>
                            <li><Link href="/login" class="text-slate-600 hover:text-brand-700 transition">Portal Masuk Petugas</Link></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-8 border-t border-slate-100 pt-6 text-center text-xs text-slate-400">
                    Sistem Informasi Manajemen Antrean Puskesmas Bandar Jaya Barat &copy; 2026 &middot; Dikembangkan untuk Proyek Perangkat Lunak (PPL) Kelompok ABF.
                </div>
            </div>
        </footer>
    </div>
</template>
