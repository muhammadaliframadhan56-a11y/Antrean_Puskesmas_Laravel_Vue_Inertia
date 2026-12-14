<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, usePage, usePoll } from '@inertiajs/vue3';
import {
    HeartPulse,
    Maximize2,
    Megaphone,
    Minimize2,
    Volume2,
    VolumeX,
} from 'lucide-vue-next';

const props = defineProps({ papan: Array });
usePoll(3000, { only: ['papan'] });

const page = usePage();
const pengaturan = computed(() => page.props.pengaturan || {});

const suaraAktif = ref(false);
const sedangBicara = ref(false);
const volumeSuara = ref(1.0);
const jam = ref('');
const tanggal = ref('');
const isFullscreen = ref(false);
const panggilanTerakhir = ref(null);
let timer;
const terakhir = {};

const tick = () => {
    const now = new Date();
    jam.value = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    tanggal.value = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
};

const toggleFullscreen = () => {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch(() => {});
        isFullscreen.value = true;
    } else if (document.exitFullscreen) {
        document.exitFullscreen().catch(() => {});
        isFullscreen.value = false;
    }
};

const bunyiChime = () => {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const notes = [
            { freq: 783.99, time: 0, dur: 0.3 },
            { freq: 659.25, time: 0.28, dur: 0.35 },
            { freq: 523.25, time: 0.6, dur: 0.5 },
        ];

        notes.forEach((n) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.value = n.freq;
            osc.connect(gain);
            gain.connect(ctx.destination);

            const start = ctx.currentTime + n.time;
            gain.gain.setValueAtTime(0, start);
            gain.gain.linearRampToValueAtTime(0.25 * volumeSuara.value, start + 0.04);
            gain.gain.exponentialRampToValueAtTime(0.001, start + n.dur);

            osc.start(start);
            osc.stop(start + n.dur + 0.1);
        });
    } catch (e) {
        // Abaikan jika audio context dibatasi browser
    }
};

const sebutNomor = (kode) => {
    const huruf = kode.charAt(0);
    const sisa = kode.slice(1);
    const angkaArray = sisa.split('').map((char) => (char === '0' ? 'kosong' : char));
    return `${huruf}... ${angkaArray.join(' ')}`;
};

const umumkan = (p) => {
    if (!('speechSynthesis' in window)) return;

    panggilanTerakhir.value = {
        kode: p.sekarang,
        poli: p.nama,
        ruangan: p.ruangan,
        jam: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
    };

    const nomorEjaan = sebutNomor(p.sekarang);
    const teks = `Nomor antrean... ${nomorEjaan}... Silakan menuju ke ${p.nama}${p.ruangan ? ', ' + p.ruangan : ''}.`;

    bunyiChime();
    setTimeout(() => {
        const u = new SpeechSynthesisUtterance(teks);
        u.lang = 'id-ID';
        u.rate = 0.85;
        u.pitch = 1.05;
        u.volume = volumeSuara.value;

        u.onstart = () => { sedangBicara.value = true; };
        u.onend = () => { sedangBicara.value = false; };
        u.onerror = () => { sedangBicara.value = false; };

        window.speechSynthesis.speak(u);
    }, 1100);
};

const aktifkanSuara = () => {
    suaraAktif.value = true;
    if ('speechSynthesis' in window) {
        window.speechSynthesis.speak(new SpeechSynthesisUtterance(' '));
    }
};

const tesSuara = () => {
    aktifkanSuara();
    umumkan({
        sekarang: 'A001',
        nama: 'Poli Umum',
        ruangan: 'Ruang 1',
    });
};

watch(
    () => props.papan,
    (baru) => {
        baru.forEach((p) => {
            const sebelum = terakhir[p.id];
            if (p.sinyal && p.sinyal !== sebelum && suaraAktif.value) {
                umumkan(p);
            }
            terakhir[p.id] = p.sinyal;
        });
    },
    { deep: true, immediate: true },
);

const teksPengumuman = computed(
    () =>
        pengaturan.value.teks_pengumuman ||
        'Selamat datang di UPTD Puskesmas Bandar Jaya Barat • Bagi pasien dengan gejala batuk/flu dimohon mengenakan masker • Harap selalu memperhatikan panggilan nomor antrean Anda di layar monitor • Pasien BPJS Kesehatan harap menyiapkan KTP dan kartu BPJS • Jagalah kebersihan dan ketertiban bersama.',
);

const onFullscreenChange = () => {
    isFullscreen.value = !!document.fullscreenElement;
};

onMounted(() => {
    tick();
    timer = setInterval(tick, 1000);
    document.addEventListener('fullscreenchange', onFullscreenChange);
});

onBeforeUnmount(() => {
    clearInterval(timer);
    document.removeEventListener('fullscreenchange', onFullscreenChange);
});
</script>

<template>
    <div>
        <Head title="Layar Antrean Pasien - Monitor TV" />

        <div class="relative flex min-h-screen select-none flex-col overflow-hidden bg-slate-950 text-white">
            <div class="bg-grid-pattern pointer-events-none absolute inset-0 opacity-20"></div>
            <div class="pointer-events-none absolute -top-40 left-1/3 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>

            <!-- Top Monitor Header -->
            <header class="relative z-10 flex flex-wrap items-center justify-between gap-4 border-b border-slate-800/90 bg-slate-900/90 px-6 py-4 shadow-xl backdrop-blur-md sm:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-emerald-600 text-white shadow-lg shadow-emerald-500/25">
                        <HeartPulse class="h-6 w-6" />
                    </div>
                    <div>
                        <span class="block text-xs font-bold uppercase tracking-widest text-emerald-400">
                            {{ pengaturan.subjudul || 'Sistem Informasi Manajemen Antrean' }}
                        </span>
                        <h1 class="text-xl font-black tracking-tight text-white sm:text-2xl">
                            {{ pengaturan.nama_puskesmas || 'UPTD PUSKESMAS BANDAR JAYA BARAT' }}
                        </h1>
                    </div>
                </div>

                <!-- Controls & Digital Clock -->
                <div class="flex items-center gap-3 sm:gap-5">
                    <div
                        v-if="sedangBicara"
                        class="hidden items-center gap-1.5 rounded-xl border border-emerald-500/40 bg-emerald-950/80 px-3 py-1.5 md:flex"
                    >
                        <span class="h-4 w-1 animate-pulse rounded-full bg-emerald-400"></span>
                        <span class="h-6 w-1 animate-bounce rounded-full bg-emerald-300"></span>
                        <span class="h-5 w-1 animate-pulse rounded-full bg-emerald-400"></span>
                        <span class="ml-1 text-[11px] font-bold text-emerald-300">PANGGILAN AKTIF</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            v-if="!suaraAktif"
                            type="button"
                            class="flex cursor-pointer items-center gap-2 rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-black uppercase text-slate-950 shadow-lg transition hover:bg-amber-300"
                            @click="aktifkanSuara"
                        >
                            <VolumeX class="h-4 w-4" />
                            <span>Aktifkan Suara</span>
                        </button>
                        <div v-else class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-500/30 bg-emerald-950/70 px-3 py-2 text-xs font-bold text-emerald-300">
                                <Volume2 class="h-4 w-4" />
                                <span>Suara Aktif</span>
                            </span>
                            <button
                                type="button"
                                @click="tesSuara"
                                class="cursor-pointer rounded-xl border border-slate-700 bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-300 transition hover:bg-slate-700 hover:text-white"
                                title="Uji coba nada dan suara panggil"
                            >
                                Tes Suara
                            </button>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="toggleFullscreen"
                        title="Layar Penuh"
                        class="cursor-pointer rounded-xl border border-slate-700 bg-slate-800 p-2.5 text-slate-300 transition hover:bg-slate-700 hover:text-white"
                    >
                        <Maximize2 v-if="!isFullscreen" class="h-4 w-4" />
                        <Minimize2 v-else class="h-4 w-4" />
                    </button>

                    <div class="rounded-2xl border border-slate-800 bg-slate-950/60 px-4 py-2 text-right">
                        <div class="font-mono text-2xl font-black tracking-wider tabular-nums text-white sm:text-3xl">
                            {{ jam }}
                        </div>
                        <div class="text-[11px] font-medium text-emerald-400">
                            {{ tanggal }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Last Call Spotlight Banner -->
            <div
                v-if="panggilanTerakhir"
                class="relative z-10 border-b border-emerald-500/30 bg-gradient-to-r from-emerald-950/90 via-emerald-900/70 to-emerald-950/90 px-6 py-2.5 text-center text-xs sm:text-sm"
            >
                <span class="font-semibold text-emerald-300">Panggilan Terakhir:</span>
                <strong class="mx-2 rounded-lg bg-emerald-400 px-2.5 py-0.5 font-black tabular-nums text-slate-950 shadow-xs">
                    {{ panggilanTerakhir.kode }}
                </strong>
                <span class="font-bold text-white">{{ panggilanTerakhir.poli }}</span>
                <span v-if="panggilanTerakhir.ruangan" class="text-emerald-200"> ({{ panggilanTerakhir.ruangan }})</span>
                <span class="ml-2 text-slate-400">&bull; {{ panggilanTerakhir.jam }} WIB</span>
            </div>

            <!-- Main Display Cards Grid -->
            <main class="relative z-10 grid flex-1 items-stretch gap-6 p-6 sm:grid-cols-2 sm:p-8 lg:grid-cols-4">
                <section
                    v-for="p in papan"
                    :key="p.id"
                    class="relative flex flex-col justify-between overflow-hidden rounded-3xl border-2 p-6 transition-all duration-300"
                    :class="p.sekarang
                        ? 'border-emerald-400/90 bg-gradient-to-b from-slate-900 via-slate-900 to-emerald-950/90 shadow-2xl ring-4 ring-emerald-500/20'
                        : 'border-slate-800/80 bg-slate-900/70 shadow-lg'"
                >
                    <div
                        v-if="p.sekarang"
                        class="pointer-events-none absolute -right-12 -top-12 h-36 w-36 rounded-full bg-emerald-500/20 blur-2xl"
                    ></div>

                    <div>
                        <div class="flex items-center justify-between">
                            <span
                                class="inline-flex h-11 w-11 items-center justify-center rounded-2xl text-xl font-black shadow-md"
                                :class="p.sekarang ? 'bg-emerald-500 text-slate-950' : 'bg-slate-800 text-slate-300'"
                            >
                                {{ p.kode }}
                            </span>
                            <span class="rounded-xl border border-slate-700 bg-slate-800/90 px-3 py-1 text-xs font-bold text-slate-300">
                                {{ p.ruangan ?? 'Ruang Pelayanan' }}
                            </span>
                        </div>

                        <h2 class="mt-4 text-xl font-black tracking-tight text-white">{{ p.nama }}</h2>
                    </div>

                    <div
                        class="my-6 rounded-2xl border p-5 text-center transition"
                        :class="p.sekarang ? 'border-emerald-400/40 bg-emerald-500/10 shadow-inner' : 'border-slate-800 bg-slate-950/50'"
                    >
                        <span
                            class="text-xs font-bold uppercase tracking-widest"
                            :class="p.sekarang ? 'text-emerald-400' : 'text-slate-500'"
                        >
                            Nomor Sedang Dipanggil
                        </span>
                        <p
                            class="my-2 text-6xl font-black tracking-wider tabular-nums transition-all sm:text-7xl xl:text-8xl"
                            :class="p.sekarang ? 'text-emerald-400 drop-shadow-[0_0_28px_rgba(52,211,153,0.45)]' : 'text-slate-700'"
                        >
                            {{ p.sekarang ?? '—' }}
                        </p>
                        <span v-if="p.sekarang" class="inline-block animate-pulse rounded-full bg-emerald-400/20 px-3 py-1 text-xs font-bold text-emerald-300">
                            Silakan Masuk ke Ruang Dokter
                        </span>
                        <span v-else class="text-xs text-slate-600">Menunggu giliran</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2 text-center text-xs">
                        <div class="rounded-2xl border border-slate-800 bg-slate-800/60 p-3">
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Berikutnya</span>
                            <span class="mt-0.5 block text-lg font-black tabular-nums text-white">{{ p.berikutnya ?? '—' }}</span>
                        </div>
                        <div class="rounded-2xl border border-slate-800 bg-slate-800/60 p-3">
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Sisa Antrean</span>
                            <span class="mt-0.5 block text-lg font-black tabular-nums text-amber-400">{{ p.menunggu }}</span>
                        </div>
                    </div>
                </section>
            </main>

            <!-- Smooth Running Text Announcement Footer -->
            <footer class="relative z-10 overflow-hidden border-t border-slate-800 bg-slate-900/95 px-6 py-3.5">
                <div class="flex items-center gap-4">
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1 text-[11px] font-black uppercase tracking-wider text-white">
                        <Megaphone class="h-3.5 w-3.5" />
                        <span>Pengumuman</span>
                    </span>
                    <div class="relative flex-1 overflow-hidden">
                        <div class="animate-marquee text-xs font-medium text-slate-300">
                            <span class="pr-16">{{ teksPengumuman }}</span>
                            <span class="pr-16" aria-hidden="true">{{ teksPengumuman }}</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</template>
