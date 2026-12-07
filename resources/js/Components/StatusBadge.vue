<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: { type: String, required: true },
    size: { type: String, default: 'normal' }, // 'normal' | 'lg'
});

const map = {
    menunggu: {
        label: 'Menunggu',
        class: 'bg-amber-50 text-amber-800 border-amber-200/80',
        dot: 'bg-amber-500',
        ping: false,
    },
    dipanggil: {
        label: 'Sedang Dipanggil',
        class: 'bg-emerald-50 text-emerald-800 border-emerald-300 ring-2 ring-emerald-500/20',
        dot: 'bg-emerald-500',
        ping: true,
    },
    selesai: {
        label: 'Selesai',
        class: 'bg-slate-100 text-slate-700 border-slate-200',
        dot: 'bg-slate-400',
        ping: false,
    },
    dilewati: {
        label: 'Terlewat',
        class: 'bg-orange-50 text-orange-800 border-orange-200',
        dot: 'bg-orange-500',
        ping: false,
    },
    batal: {
        label: 'Dibatalkan',
        class: 'bg-rose-50 text-rose-800 border-rose-200',
        dot: 'bg-rose-500',
        ping: false,
    },
};

const info = computed(() => map[props.status] ?? {
    label: props.status,
    class: 'bg-slate-100 text-slate-700 border-slate-200',
    dot: 'bg-slate-400',
    ping: false,
});
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 rounded-full border font-semibold"
        :class="[
            info.class,
            size === 'lg' ? 'px-3.5 py-1 text-xs sm:text-sm' : 'px-2.5 py-0.5 text-[11px]'
        ]"
    >
        <span class="relative flex h-2 w-2 shrink-0">
            <span
                v-if="info.ping"
                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"
            ></span>
            <span
                class="relative inline-flex h-2 w-2 rounded-full"
                :class="info.dot"
            ></span>
        </span>
        <span>{{ info.label }}</span>
    </span>
</template>
