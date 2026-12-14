<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowUpRight,
    BarChart3,
    Building2,
    CheckCircle2,
    ClipboardList,
    Clock,
    ExternalLink,
    HeartPulse,
    Home,
    KeyRound,
    LayoutDashboard,
    LogIn,
    LogOut,
    MapPin,
    Menu,
    Phone,
    Plus,
    Search,
    Settings,
    Stethoscope,
    Ticket,
    Tv,
    Users,
    X,
} from 'lucide-vue-next';
import Modal from '../Components/Modal.vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const flash = computed(() => page.props.flash ?? {});
const pengaturan = computed(() => page.props.pengaturan ?? {});

const menuBuka = ref(false);
const sidebarBuka = ref(false);
const modalCek = ref(false);
const inputCek = ref('');
const flashTutup = ref({ success: false, error: false });

watch(
    () => [flash.value.success, flash.value.error],
    () => {
        flashTutup.value = { success: false, error: false };
    },
);

watch(
    () => page.url,
    () => {
        menuBuka.value = false;
        sidebarBuka.value = false;
    },
);

const isAuthPage = computed(() => page.url.startsWith('/login'));
const isWorkspacePage = computed(() => {
    if (!user.value) return false;
    return (
        page.url.startsWith('/admin') ||
        page.url.startsWith('/loket') ||
        page.url.startsWith('/nakes') ||
        page.url.startsWith('/profil')
    );
});

const workspaceHome = computed(() => {
    const role = user.value?.role;
    if (role === 'admin') return { href: '/admin', label: 'Dashboard Admin' };
    if (role === 'nakes') return { href: '/nakes', label: 'Panel Dokter' };
    return { href: '/loket', label: 'Loket Pendaftaran' };
});

const labelRole = {
    admin: 'Administrator',
    petugas: 'Petugas Loket',
    nakes: 'Dokter / Nakes',
};

const inisialUser = computed(() => {
    const name = user.value?.name || 'U';
    return name
        .split(' ')
        .filter((w) => !w.includes('.'))
        .slice(0, 2)
        .map((w) => w[0]?.toUpperCase())
        .join('') || name[0]?.toUpperCase();
});

const publicMenu = [
    { label: 'Beranda', href: '/', icon: Home },
    { label: 'Ambil Antrean', href: '/ambil-antrean', icon: Ticket },
];

const workspaceGroups = computed(() => {
    const role = user.value?.role;
    const groups = [];

    const pelayanan = [];
    if (role === 'petugas' || role === 'admin') {
        pelayanan.push({ label: 'Loket Pendaftaran', href: '/loket', icon: ClipboardList });
    }
    if (role === 'nakes' || role === 'admin') {
        pelayanan.push({ label: 'Panel Dokter / Nakes', href: '/nakes', icon: Stethoscope });
    }
    if (pelayanan.length) {
        groups.push({ title: 'Pelayanan Harian', items: pelayanan });
    }

    if (role === 'admin') {
        groups.push({
            title: 'Manajemen & Admin',
            items: [
                { label: 'Dashboard', href: '/admin', icon: LayoutDashboard, exact: true },
                { label: 'Kelola Poliklinik', href: '/admin/poli', icon: Building2 },
                { label: 'Pengguna & Nakes', href: '/admin/pengguna', icon: Users },
                { label: 'Laporan Kunjungan', href: '/admin/laporan', icon: BarChart3 },
                { label: 'Pengaturan', href: '/admin/pengaturan', icon: Settings },
            ],
        });
    }

    groups.push({
        title: 'Portal & Akun',
        items: [
            { label: 'Profil & Kata Sandi', href: '/profil', icon: KeyRound },
            { label: 'Beranda Publik', href: '/', icon: Home, exact: true },
            { label: 'Layar Monitor TV', href: '/display', icon: Tv, newTab: true, live: true },
        ],
    });

    return groups;
});

const pageTitle = computed(() => {
    const u = page.url.split('?')[0];
    if (u === '/admin') return 'Dashboard Administrator';
    if (u.startsWith('/admin/poli')) return 'Manajemen Poliklinik';
    if (u.startsWith('/admin/pengguna')) return 'Pengguna & Hak Akses';
    if (u.startsWith('/admin/laporan')) return 'Laporan & Analitik';
    if (u.startsWith('/admin/pengaturan')) return 'Pengaturan Instansi';
    if (u.startsWith('/loket')) return 'Loket Pendaftaran Pasien';
    if (u.startsWith('/nakes')) return 'Panel Pemanggilan Dokter';
    if (u.startsWith('/profil')) return 'Profil & Keamanan Akun';
    return 'Portal Manajemen';
});

const aktif = (href, exact = false) => {
    const current = page.url.split('?')[0];
    if (exact || href === '/') {
        return current === href;
    }
    return current === href || current.startsWith(href + '/');
};

const cariTiket = () => {
    if (!inputCek.value.trim()) return;
    router.get('/cek-tiket', { q: inputCek.value.trim() }, {
        onFinish: () => {
            modalCek.value = false;
            inputCek.value = '';
        },
    });
};

const keluar = () => router.post('/logout');

const namaInstansi = computed(() => pengaturan.value.nama_puskesmas || 'UPTD PUSKESMAS BANDAR JAYA BARAT');
const jamOperasional = computed(() => {
    const buka = pengaturan.value.jam_buka || '07:30';
    const tutup = pengaturan.value.jam_tutup || '14:00';
    return `${buka} – ${tutup} WIB`;
});
</script>

<template>
    <div class="min-h-screen text-slate-800 antialiased">
        <!-- =========================================================
             MODE 1: AUTH PAGE (Minimal Clean Shell)
             ========================================================= -->
        <div v-if="isAuthPage" class="relative flex min-h-screen flex-col overflow-hidden bg-gradient-to-br from-slate-100 via-emerald-50/50 to-slate-100">
            <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-brand-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>

            <div v-if="(flash.success && !flashTutup.success) || (flash.error && !flashTutup.error)" class="relative z-10 mx-auto mt-4 w-full max-w-md px-4">
                <div v-if="flash.success && !flashTutup.success" class="flex items-center justify-between gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-900 shadow-xs">
                    <span class="flex items-center gap-2"><CheckCircle2 class="h-4 w-4 shrink-0 text-emerald-600" /> {{ flash.success }}</span>
                    <button type="button" @click="flashTutup.success = true" class="text-emerald-600 hover:text-emerald-800"><X class="h-3.5 w-3.5" /></button>
                </div>
                <div v-if="flash.error && !flashTutup.error" class="flex items-center justify-between gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-900 shadow-xs">
                    <span class="flex items-center gap-2"><AlertCircle class="h-4 w-4 shrink-0 text-rose-600" /> {{ flash.error }}</span>
                    <button type="button" @click="flashTutup.error = true" class="text-rose-600 hover:text-rose-800"><X class="h-3.5 w-3.5" /></button>
                </div>
            </div>
            <main class="relative z-10 flex flex-1 items-center justify-center p-4 sm:p-6">
                <slot />
            </main>
        </div>

        <!-- =========================================================
             MODE 2: STAFF WORKSPACE SHELL (Sidebar + Topbar)
             ========================================================= -->
        <div v-else-if="isWorkspacePage" class="flex min-h-screen">
            <!-- Mobile Sidebar Overlay -->
            <div
                v-if="sidebarBuka"
                class="no-print fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"
                @click="sidebarBuka = false"
            ></div>

            <!-- Sidebar Navigation -->
            <aside
                class="no-print fixed inset-y-0 left-0 z-50 flex w-68 flex-col border-r border-slate-200/80 bg-white/95 backdrop-blur-md transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
                :class="sidebarBuka ? 'translate-x-0 shadow-2xl' : '-translate-x-full'"
            >
                <!-- Sidebar Brand -->
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <Link href="/" class="group flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-md shadow-brand-600/25 transition-transform group-hover:scale-105">
                            <HeartPulse class="h-5 w-5" />
                        </div>
                        <div class="min-w-0 leading-tight">
                            <div class="flex items-center gap-1.5">
                                <span class="text-sm font-extrabold tracking-tight text-slate-900">SIM-ANTRI</span>
                                <span class="rounded-md bg-brand-100 px-1.5 py-0.5 text-[9px] font-bold text-brand-800">PRO</span>
                            </div>
                            <span class="block truncate text-[11px] font-medium text-slate-500">Puskesmas Digital</span>
                        </div>
                    </Link>
                    <button
                        type="button"
                        @click="sidebarBuka = false"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 lg:hidden"
                    >
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <!-- Sidebar Menu Groups -->
                <nav class="flex-1 space-y-5 overflow-y-auto px-3.5 py-5">
                    <div v-for="group in workspaceGroups" :key="group.title" class="space-y-1">
                        <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                            {{ group.title }}
                        </p>
                        <template v-for="item in group.items" :key="item.href">
                            <a
                                v-if="item.newTab"
                                :href="item.href"
                                target="_blank"
                                class="flex items-center justify-between rounded-xl px-3 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                            >
                                <span class="flex items-center gap-2.5">
                                    <component :is="item.icon" class="h-4 w-4 text-slate-400" />
                                    <span>{{ item.label }}</span>
                                </span>
                                <span v-if="item.live" class="inline-flex items-center gap-1 rounded-full bg-rose-100 px-1.5 py-0.5 text-[9px] font-bold text-rose-700">
                                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-rose-600"></span>
                                    LIVE
                                </span>
                            </a>
                            <Link
                                v-else
                                :href="item.href"
                                class="group relative flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-xs font-semibold transition"
                                :class="aktif(item.href, item.exact)
                                    ? 'bg-gradient-to-r from-brand-50 to-emerald-50/70 text-brand-800 shadow-2xs ring-1 ring-brand-500/20'
                                    : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900'"
                            >
                                <span
                                    v-if="aktif(item.href, item.exact)"
                                    class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-brand-600"
                                ></span>
                                <component
                                    :is="item.icon"
                                    class="h-4 w-4 shrink-0 transition"
                                    :class="aktif(item.href, item.exact) ? 'text-brand-600' : 'text-slate-400 group-hover:text-slate-600'"
                                />
                                <span class="truncate">{{ item.label }}</span>
                            </Link>
                        </template>
                    </div>
                </nav>

                <!-- User Profile Card at Bottom -->
                <div class="border-t border-slate-100 p-3.5">
                    <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-slate-50/90 p-3 shadow-2xs">
                        <Link
                            href="/profil"
                            title="Buka Profil & Ganti Kata Sandi"
                            class="flex min-w-0 flex-1 items-center gap-3 transition hover:opacity-80"
                        >
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-emerald-700 text-xs font-extrabold text-white shadow-xs">
                                {{ inisialUser }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-bold text-slate-900">{{ user.name }}</p>
                                <p class="truncate text-[10px] font-semibold uppercase tracking-wider text-brand-700">
                                    {{ labelRole[user.role] ?? user.role }}
                                </p>
                            </div>
                        </Link>
                        <button
                            type="button"
                            @click="keluar"
                            title="Keluar dari sistem"
                            class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                        >
                            <LogOut class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </aside>

            <!-- Workspace Main Column -->
            <div class="flex min-w-0 flex-1 flex-col">
                <!-- Workspace Topbar -->
                <header class="no-print sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-slate-200/80 bg-white/85 px-4 py-3 backdrop-blur-md sm:px-6">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="sidebarBuka = true"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 lg:hidden"
                            aria-label="Buka menu navigasi"
                        >
                            <Menu class="h-4 w-4" />
                        </button>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-brand-700">
                                {{ namaInstansi }}
                            </p>
                            <h2 class="text-sm font-extrabold text-slate-900 sm:text-base">{{ pageTitle }}</h2>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="modalCek = true"
                            class="btn-outline !px-3 !py-2 text-xs"
                        >
                            <Search class="h-3.5 w-3.5 text-slate-500" />
                            <span class="hidden sm:inline">Cek Tiket</span>
                        </button>
                        <a
                            href="/display"
                            target="_blank"
                            class="btn-outline !px-3 !py-2 text-xs"
                        >
                            <Tv class="h-3.5 w-3.5 text-brand-600" />
                            <span class="hidden sm:inline">Layar TV</span>
                            <ExternalLink class="h-3 w-3 text-slate-400" />
                        </a>
                    </div>
                </header>

                <!-- Flash Alerts -->
                <div v-if="(flash.success && !flashTutup.success) || (flash.error && !flashTutup.error)" class="no-print mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6">
                    <div
                        v-if="flash.success && !flashTutup.success"
                        class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/95 px-4 py-3 text-xs text-emerald-900 shadow-xs sm:text-sm"
                    >
                        <span class="flex items-center gap-2.5 font-medium">
                            <CheckCircle2 class="h-4 w-4 shrink-0 text-emerald-600" />
                            {{ flash.success }}
                        </span>
                        <button type="button" @click="flashTutup.success = true" class="cursor-pointer rounded-lg p-1 text-emerald-600 hover:bg-emerald-100">
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                    <div
                        v-if="flash.error && !flashTutup.error"
                        class="flex items-center justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50/95 px-4 py-3 text-xs text-rose-900 shadow-xs sm:text-sm"
                    >
                        <span class="flex items-center gap-2.5 font-medium">
                            <AlertCircle class="h-4 w-4 shrink-0 text-rose-600" />
                            {{ flash.error }}
                        </span>
                        <button type="button" @click="flashTutup.error = true" class="cursor-pointer rounded-lg p-1 text-rose-600 hover:bg-rose-100">
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <!-- Workspace Content -->
                <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6">
                    <slot />
                </main>

                <footer class="no-print border-t border-slate-200/70 bg-white/70 px-6 py-3 text-center text-[11px] text-slate-400">
                    {{ namaInstansi }} &middot; Sistem Informasi Manajemen Antrean
                </footer>
            </div>
        </div>

        <!-- =========================================================
             MODE 3: PUBLIC PORTAL SHELL (Clean Header + Informative Footer)
             ========================================================= -->
        <div v-else class="flex min-h-screen flex-col">
            <!-- Top Info Bar -->
            <div class="no-print border-b border-emerald-900/10 bg-gradient-to-r from-brand-950 via-brand-900 to-emerald-900 px-4 py-2 text-xs text-white">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5">
                        <span class="relative flex h-2 w-2 shrink-0">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        </span>
                        <span class="font-semibold">Layanan Aktif</span>
                        <span class="hidden text-emerald-300/50 sm:inline">&bull;</span>
                        <span class="hidden items-center gap-1.5 text-emerald-100 sm:inline-flex">
                            <Clock class="h-3.5 w-3.5 text-emerald-300" />
                            Senin – Sabtu: {{ jamOperasional }}
                        </span>
                    </div>
                    <div class="flex items-center gap-3 text-emerald-100">
                        <span class="hidden items-center gap-1.5 md:inline-flex">
                            <Phone class="h-3.5 w-3.5 text-emerald-300" />
                            Darurat: <strong class="text-white">{{ pengaturan.hotline_darurat || '119' }}</strong>
                        </span>
                        <button
                            type="button"
                            @click="modalCek = true"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-white/15 bg-white/10 px-2.5 py-1 font-semibold text-white transition hover:bg-white/20"
                        >
                            <Search class="h-3.5 w-3.5 text-emerald-300" />
                            <span>Cek Tiket</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sticky Public Header -->
            <header class="no-print sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 shadow-[0_1px_2px_rgba(15,23,42,0.03)] backdrop-blur-md">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
                    <!-- Brand -->
                    <Link href="/" class="group flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-md shadow-brand-600/25 transition-transform group-hover:scale-105">
                            <HeartPulse class="h-5 w-5" />
                        </div>
                        <div class="leading-tight">
                            <div class="flex items-center gap-1.5">
                                <span class="text-sm font-extrabold tracking-tight text-slate-900 transition group-hover:text-brand-700 sm:text-base">
                                    PUSKESMAS DIGITAL
                                </span>
                                <span class="rounded-md bg-brand-100 px-1.5 py-0.5 text-[10px] font-bold text-brand-800">SIM-ANTRI</span>
                            </div>
                            <span class="block max-w-[200px] truncate text-[11px] font-medium text-slate-500 sm:max-w-xs">
                                {{ namaInstansi }}
                            </span>
                        </div>
                    </Link>

                    <!-- Mobile Controls -->
                    <div class="flex items-center gap-2 lg:hidden">
                        <button
                            type="button"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100"
                            @click="modalCek = true"
                            aria-label="Cari Tiket"
                        >
                            <Search class="h-4 w-4" />
                        </button>
                        <button
                            type="button"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100"
                            @click="menuBuka = !menuBuka"
                            aria-label="Toggle Menu"
                        >
                            <Menu v-if="!menuBuka" class="h-5 w-5" />
                            <X v-else class="h-5 w-5" />
                        </button>
                    </div>

                    <!-- Desktop Nav -->
                    <nav class="hidden items-center gap-1.5 lg:flex">
                        <Link
                            v-for="m in publicMenu"
                            :key="m.href"
                            :href="m.href"
                            class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-semibold transition"
                            :class="aktif(m.href)
                                ? 'bg-brand-50 text-brand-700 ring-1 ring-brand-500/20'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
                        >
                            <component
                                :is="m.icon"
                                class="h-4 w-4"
                                :class="aktif(m.href) ? 'text-brand-600' : 'text-slate-400'"
                            />
                            <span>{{ m.label }}</span>
                        </Link>

                        <!-- Actions -->
                        <div class="ml-3 flex items-center gap-2 border-l border-slate-200 pl-3">
                            <template v-if="!user">
                                <Link href="/ambil-antrean" class="btn-primary !px-4 !py-2 text-xs font-bold">
                                    <Plus class="h-3.5 w-3.5" />
                                    <span>Daftar Online</span>
                                </Link>
                                <Link href="/login" class="btn-outline !px-3.5 !py-2 text-xs font-semibold">
                                    <LogIn class="h-3.5 w-3.5 text-slate-500" />
                                    <span>Portal Petugas</span>
                                </Link>
                            </template>
                            <template v-else>
                                <Link :href="workspaceHome.href" class="btn-primary !px-3.5 !py-2 text-xs font-bold">
                                    <span>{{ workspaceHome.label }}</span>
                                    <ArrowUpRight class="h-3.5 w-3.5" />
                                </Link>
                                <button
                                    type="button"
                                    @click="keluar"
                                    title="Keluar dari sistem"
                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                                >
                                    <LogOut class="h-4 w-4" />
                                </button>
                            </template>
                        </div>
                    </nav>
                </div>

                <!-- Mobile Drawer -->
                <div v-if="menuBuka" class="space-y-1.5 border-t border-slate-200 bg-white px-4 py-4 shadow-lg lg:hidden">
                    <Link
                        v-for="m in publicMenu"
                        :key="m.href"
                        :href="m.href"
                        class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold"
                        :class="aktif(m.href) ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50'"
                    >
                        <component :is="m.icon" class="h-4 w-4" :class="aktif(m.href) ? 'text-brand-600' : 'text-slate-400'" />
                        <span>{{ m.label }}</span>
                    </Link>

                    <div class="space-y-2 border-t border-slate-100 pt-3">
                        <template v-if="!user">
                            <Link href="/ambil-antrean" class="btn-primary w-full text-xs">
                                <Plus class="h-4 w-4" />
                                Daftar Online
                            </Link>
                            <Link href="/login" class="btn-outline w-full text-xs">
                                <LogIn class="h-4 w-4" />
                                Portal Petugas
                            </Link>
                        </template>
                        <div v-else class="space-y-2">
                            <Link :href="workspaceHome.href" class="btn-primary w-full text-xs">
                                {{ workspaceHome.label }}
                                <ArrowUpRight class="h-4 w-4" />
                            </Link>
                            <button type="button" class="btn-outline w-full text-xs text-rose-600 hover:bg-rose-50" @click="keluar">
                                Keluar ({{ user.name }})
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div v-if="(flash.success && !flashTutup.success) || (flash.error && !flashTutup.error)" class="no-print mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6">
                <div
                    v-if="flash.success && !flashTutup.success"
                    class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/95 px-4 py-3.5 text-sm text-emerald-900 shadow-xs"
                >
                    <span class="flex items-center gap-2.5 font-medium">
                        <CheckCircle2 class="h-5 w-5 shrink-0 text-emerald-600" />
                        {{ flash.success }}
                    </span>
                    <button type="button" @click="flashTutup.success = true" class="cursor-pointer rounded-lg p-1 text-emerald-600 hover:bg-emerald-100">
                        <X class="h-4 w-4" />
                    </button>
                </div>
                <div
                    v-if="flash.error && !flashTutup.error"
                    class="flex items-center justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50/95 px-4 py-3.5 text-sm text-rose-900 shadow-xs"
                >
                    <span class="flex items-center gap-2.5 font-medium">
                        <AlertCircle class="h-5 w-5 shrink-0 text-rose-600" />
                        {{ flash.error }}
                    </span>
                    <button type="button" @click="flashTutup.error = true" class="cursor-pointer rounded-lg p-1 text-rose-600 hover:bg-rose-100">
                        <X class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <!-- Main Content -->
            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8">
                <slot />
            </main>

            <!-- Informative Puskesmas Footer -->
            <footer class="no-print mt-auto border-t border-slate-200/80 bg-white">
                <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
                    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="space-y-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-xs">
                                    <HeartPulse class="h-4 w-4" />
                                </div>
                                <span class="text-sm font-extrabold text-slate-900">{{ namaInstansi }}</span>
                            </div>
                            <p class="text-xs leading-relaxed text-slate-500">
                                {{ pengaturan.subjudul || 'Sistem Informasi Manajemen Antrean Pelayanan Kesehatan yang terintegrasi, transparan, dan ramah masyarakat.' }}
                            </p>
                            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200/80 bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-brand-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Terakreditasi Paripurna Kemenkes RI
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Jam Pelayanan Loket</h4>
                            <ul class="space-y-2 text-xs text-slate-600">
                                <li class="flex justify-between gap-2"><span>Senin – Kamis</span> <strong class="tabular-nums text-slate-800">{{ jamOperasional }}</strong></li>
                                <li class="flex justify-between gap-2"><span>Jumat</span> <strong class="tabular-nums text-slate-800">07:30 – 11:00 WIB</strong></li>
                                <li class="flex justify-between gap-2"><span>Sabtu</span> <strong class="tabular-nums text-slate-800">07:30 – 12:00 WIB</strong></li>
                                <li class="flex justify-between gap-2"><span>UGD & Bersalin</span> <strong class="text-brand-700">24 Jam</strong></li>
                            </ul>
                        </div>

                        <div class="space-y-2.5">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Kontak & Lokasi</h4>
                            <ul class="space-y-2.5 text-xs text-slate-600">
                                <li class="flex items-start gap-2">
                                    <MapPin class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-600" />
                                    <span>{{ pengaturan.alamat || 'Jl. Proklamator Raya No. 45, Bandar Jaya Barat, Kab. Lampung Tengah' }}</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <Phone class="h-3.5 w-3.5 shrink-0 text-brand-600" />
                                    <span>Telp: {{ pengaturan.telepon || '(0725) 529123' }} &middot; WA: {{ pengaturan.whatsapp || '0821-7788-9900' }}</span>
                                </li>
                                <li>
                                    Gawat Darurat: <strong class="text-rose-600">{{ pengaturan.hotline_darurat || '119' }}</strong>
                                </li>
                            </ul>
                        </div>

                        <div class="space-y-2.5">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Akses Cepat</h4>
                            <ul class="space-y-2 text-xs">
                                <li><Link href="/ambil-antrean" class="text-slate-600 transition hover:text-brand-700">Daftar Antrean Online</Link></li>
                                <li><button type="button" @click="modalCek = true" class="cursor-pointer text-slate-600 transition hover:text-brand-700">Cek Status Tiket</button></li>
                                <li><Link href="/login" class="text-slate-600 transition hover:text-brand-700">Portal Masuk Petugas</Link></li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-slate-100 pt-6 text-center text-xs text-slate-400">
                        {{ namaInstansi }} &copy; 2026 &middot; Sistem Informasi Manajemen Antrean Puskesmas.
                    </div>
                </div>
            </footer>
        </div>

        <!-- Modal Cek Status Tiket -->
        <Modal
            :show="modalCek"
            title="Cari & Cek Status Tiket"
            subtitle="Pantau progres nomor antrean Anda hari ini secara langsung."
            @close="modalCek = false"
        >
            <form @submit.prevent="cariTiket" class="mt-4 space-y-4">
                <div>
                    <label class="label" for="modal-cek-input">NIK / No. HP / Kode Token</label>
                    <input
                        id="modal-cek-input"
                        v-model="inputCek"
                        autofocus
                        class="input"
                        placeholder="Contoh: 1802... / 0812... / token tiket"
                    />
                    <p class="mt-1.5 text-[11px] text-slate-400">
                        Masukkan NIK 16 digit, nomor HP saat mendaftar hari ini, atau kode token pada tiket Anda.
                    </p>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" @click="modalCek = false" class="btn-outline">Batal</button>
                    <button type="submit" class="btn-primary">
                        <Search class="h-4 w-4" />
                        Temukan Tiket
                    </button>
                </div>
            </form>
        </Modal>
    </div>
</template>
