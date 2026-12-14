<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { AlertTriangle, ArrowLeft, Home, SearchX, ShieldAlert } from 'lucide-vue-next';

const props = defineProps({
    status: { type: Number, required: true },
});

const detail = computed(() => {
    switch (props.status) {
        case 403:
            return {
                title: 'Akses Ditolak',
                heading: 'Anda tidak memiliki izin ke halaman ini',
                desc: 'Halaman ini hanya tersedia untuk peran petugas atau administrator yang sesuai.',
                icon: ShieldAlert,
                badge: 'text-amber-700 bg-amber-100',
            };
        case 404:
            return {
                title: 'Halaman Tidak Ditemukan',
                heading: 'Halaman atau tiket tidak ditemukan',
                desc: 'Tautan yang Anda buka mungkin salah, sudah kedaluwarsa, atau tiket tidak tersedia.',
                icon: SearchX,
                badge: 'text-brand-700 bg-brand-100',
            };
        default:
            return {
                title: 'Gangguan Sistem',
                heading: 'Terjadi kendala sementara pada server',
                desc: 'Silakan muat ulang halaman beberapa saat lagi atau kembali ke beranda.',
                icon: AlertTriangle,
                badge: 'text-rose-700 bg-rose-100',
            };
    }
});
</script>

<template>
    <div>
        <Head :title="`${status} - ${detail.title}`" />

        <div class="mx-auto flex min-h-[60vh] max-w-lg items-center justify-center py-8">
            <div class="card w-full space-y-5 p-8 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl" :class="detail.badge">
                    <component :is="detail.icon" class="h-8 w-8" />
                </div>

                <div>
                    <span class="inline-block rounded-full px-3 py-0.5 text-xs font-black tracking-widest" :class="detail.badge">
                        ERROR {{ status }}
                    </span>
                    <h1 class="mt-3 text-2xl font-black tracking-tight text-slate-900">{{ detail.heading }}</h1>
                    <p class="mt-2 text-xs leading-relaxed text-slate-500 sm:text-sm">{{ detail.desc }}</p>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2.5 border-t border-slate-100 pt-5">
                    <Link href="/" class="btn-primary text-xs font-bold">
                        <Home class="h-4 w-4" />
                        <span>Kembali ke Beranda</span>
                    </Link>
                    <Link href="/ambil-antrean" class="btn-outline text-xs font-semibold">
                        <ArrowLeft class="h-4 w-4" />
                        <span>Daftar Antrean</span>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
