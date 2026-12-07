<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, usePage, usePoll } from '@inertiajs/vue3';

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
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen().catch(() => {});
            isFullscreen.value = false;
        }
    }
};

const bunyiChime = () => {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        // Melodi Chime: Sol - Mi - Do (G5 - E5 - C5)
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
        // Abaikan
    }
};

const sebutNomor = (kode) => {
    // Ubah "A001" menjadi "A... kosong... kosong... satu" agar pelafalan jelas
    const huruf = kode.charAt(0);
    const sisa = kode.slice(1);
    const angkaArray = sisa.split('').map((char) => {
        if (char === '0') return 'kosong';
        return char;
    });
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

onMounted(() => {
    tick();
    timer = setInterval(tick, 1000);
    document.addEventListener('fullscreenchange', () => {
        isFullscreen.value = !!document.fullscreenElement;
    });
});

onBeforeUnmount(() => clearInterval(timer));
</script>

<template>
    <Head title="Layar Antrean Pasien - Monitor TV" />

    <div class="flex min-h-screen flex-col bg-slate-950 text-white select-none">
        <!-- Top Screen Header for Waiting Hall -->
        <header class="flex flex-wrap items-center justify-between border-b border-slate-800 bg-slate-900/90 px-6 py-4 shadow-lg sm:px-8">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-emerald-600 font-extrabold text-2xl text-white shadow-lg shadow-emerald-500/20">
                    +
                </div>
                <div>
                    <span class="block text-xs font-bold uppercase tracking-widest text-emerald-400">
                        {{ pengaturan.subjudul || 'UPTD PUSKESMAS RAWAT INAP' }}
                    </span>
                    <h1 class="text-xl font-black tracking-tight text-white sm:text-2xl">
                        {{ pengaturan.nama_puskesmas || 'BANDAR JAYA BARAT' }}
                    </h1>
                </div>
            </div>

            <!-- Controls & Digital Clock -->
            <div class="flex items-center gap-3 sm:gap-5">
                <!-- Audio Wave Visualizer if speaking -->
                <div v-if="sedangBicara" class="hidden md:flex items-center gap-1 bg-emerald-950/80 px-3 py-1.5 rounded-xl border border-emerald-500/40">
                    <span class="h-4 w-1 bg-emerald-400 animate-pulse rounded-full"></span>
                    <span class="h-6 w-1 bg-emerald-300 animate-bounce rounded-full"></span>
                    <span class="h-5 w-1 bg-emerald-400 animate-pulse rounded-full"></span>
                    <span class="h-3 w-1 bg-emerald-300 animate-bounce rounded-full"></span>
                    <span class="text-[11px] font-bold text-emerald-300 ml-1">PANGGILAN AKTIF</span>
                </div>

                <!-- Sound Toggle & Test -->
                <div class="flex items-center gap-2">
                    <button
                        v-if="!suaraAktif"
                        class="flex items-center gap-2 rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-black uppercase text-slate-950 shadow-lg hover:bg-amber-300 transition animate-bounce"
                        @click="aktifkanSuara"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
                        <span>Aktifkan Suara</span>
                    </button>
                    <div v-else class="flex items-center gap-2">
                        <span class="rounded-xl border border-emerald-500/30 bg-emerald-950/60 px-3 py-2 text-xs font-bold text-emerald-300">
                            🔊 Suara Aktif
                        </span>
                        <button
                            @click="tesSuara"
                            class="rounded-xl border border-slate-700 bg-slate-800 px-2.5 py-2 text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-700 transition"
                            title="Uji coba nada dan suara panggil"
                        >
                            Tes Panggilan
                        </button>
                    </div>
                </div>

                <!-- Fullscreen Toggle -->
                <button
                    @click="toggleFullscreen"
                    title="Layar Penuh"
                    class="rounded-xl border border-slate-700 bg-slate-800 p-2.5 text-slate-300 hover:bg-slate-700 hover:text-white transition"
                >
                    <svg v-if="!isFullscreen" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
                    <svg v-else class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 14h6m0 0v6m0-6L3 21m17-7h-6m0 0v6m0-6l7 7M14 4v6m0 0h6m-6 0L21 3M4 10h6m0 0V4m0 6L3 3"/></svg>
                </button>

                <!-- Digital Clock Display -->
                <div class="border-l border-slate-700 pl-4 text-right">
                    <div class="font-mono text-2xl font-black tracking-wider text-white sm:text-3xl tabular-nums">
                        {{ jam }}
                    </div>
                    <div class="text-[11px] font-medium text-emerald-400">
                        {{ tanggal }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Display Cards Grid -->
        <main class="grid flex-1 gap-6 p-6 sm:p-8 sm:grid-cols-2 lg:grid-cols-4 items-stretch">
            <section
                v-for="p in papan"
                :key="p.id"
                class="relative flex flex-col justify-between overflow-hidden rounded-3xl border-2 p-6 transition-all duration-300"
                :class="p.sekarang
                    ? 'border-emerald-400/90 bg-gradient-to-b from-slate-900 via-slate-900 to-emerald-950/80 shadow-2xl ring-4 ring-emerald-500/20'
                    : 'border-slate-800/80 bg-slate-900/60 shadow-lg'"
            >
                <!-- Top Badge & Title -->
                <div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl font-black text-xl shadow-md"
                            :class="p.sekarang ? 'bg-emerald-500 text-slate-950' : 'bg-slate-800 text-slate-300'">
                            {{ p.kode }}
                        </span>
                        <span class="rounded-xl bg-slate-800/90 px-3 py-1 text-xs font-bold text-slate-300 border border-slate-700">
                            {{ p.ruangan ?? 'Ruang Pelayanan' }}
                        </span>
                    </div>

                    <h2 class="mt-4 text-xl font-black tracking-tight text-white">{{ p.nama }}</h2>
                </div>

                <!-- Call Area -->
                <div class="my-6 rounded-2xl border p-5 text-center transition"
                    :class="p.sekarang
                        ? 'border-emerald-400/40 bg-emerald-500/10 shadow-inner'
                        : 'border-slate-800 bg-slate-950/40'">
                    <span class="text-xs font-bold uppercase tracking-widest"
                        :class="p.sekarang ? 'text-emerald-400' : 'text-slate-500'">
                        Nomor Sedang Dipanggil
                    </span>
                    <p class="my-2 text-6xl font-black tracking-wider transition-all sm:text-7xl xl:text-8xl"
                        :class="p.sekarang ? 'text-emerald-400 drop-shadow-[0_0_20px_rgba(52,211,153,0.4)]' : 'text-slate-600'">
                        {{ p.sekarang ?? '—' }}
                    </p>
                    <span v-if="p.sekarang" class="inline-block rounded-full bg-emerald-400/20 px-3 py-0.5 text-xs font-bold text-emerald-300 animate-pulse">
                        Silakan Masuk ke Ruang Dokter
                    </span>
                    <span v-else class="text-xs text-slate-600">Menunggu giliran</span>
                </div>

                <!-- Footer Summary of Queue -->
                <div class="grid grid-cols-2 gap-3 pt-2 text-center text-xs">
                    <div class="rounded-2xl border border-slate-800 bg-slate-800/50 p-2.5">
                        <span class="block text-[10px] uppercase font-bold text-slate-400">Berikutnya</span>
                        <span class="text-lg font-black text-white">{{ p.berikutnya ?? '—' }}</span>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-800/50 p-2.5">
                        <span class="block text-[10px] uppercase font-bold text-slate-400">Sisa Antrean</span>
                        <span class="text-lg font-black text-amber-400">{{ p.menunggu }}</span>
                    </div>
                </div>
            </section>
        </main>

        <!-- Bottom Running Text / Marquee -->
        <footer class="border-t border-slate-800 bg-slate-900 py-3 px-6">
            <div class="flex items-center gap-3">
                <span class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-black uppercase tracking-wider text-white shrink-0">
                    Pengumuman
                </span>
                <marquee class="text-xs font-medium text-slate-300">
                    {{ pengaturan.teks_pengumuman || 'Selamat datang di UPTD Puskesmas Bandar Jaya Barat • Bagi pasien dengan gejala batuk/flu dimohon mengenakan masker • Harap selalu memperhatikan panggilan nomor antrean Anda di layar monitor • Pasien BPJS Kesehatan harap menyiapkan KTP dan kartu BPJS • Jagalah kebersihan dan ketertiban bersama demi kenyamanan seluruh pengunjung.' }}
                </marquee>
            </div>
        </footer>
    </div>
</template>
