<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, router, useForm, usePoll } from '@inertiajs/vue3';
import {
    AlertCircle,
    Check,
    CheckCircle2,
    Clock,
    Megaphone,
    RotateCcw,
    SkipForward,
    Users,
} from 'lucide-vue-next';
import Modal from '../../Components/Modal.vue';
import StatusBadge from '../../Components/StatusBadge.vue';

const props = defineProps({
    poli: Object,
    semuaPoli: Array,
    sekarang: Object,
    menunggu: Array,
    belumCheckin: { type: Array, default: () => [] },
    dilewati: Array,
    ringkas: Object,
});

usePoll(4000, { only: ['sekarang', 'menunggu', 'belumCheckin', 'dilewati', 'ringkas'] });

const opt = { preserveScroll: true };
const panggil = () => router.post(`/nakes/poli/${props.poli.id}/panggil`, {}, opt);
const aksi = (jenis, id) => router.patch(`/nakes/${id}/${jenis}`, {}, opt);
const pilihPoli = (e) => router.get('/nakes', { poli_id: e.target.value }, { preserveState: false });

const modalSelesai = ref(false);
const formSelesai = useForm({
    catatan_medis: '',
    tindakan_resep: '',
});

const bukaModalSelesai = () => {
    formSelesai.reset();
    modalSelesai.value = true;
};

const prosesSelesai = () => {
    if (!props.sekarang) return;
    formSelesai.patch(`/nakes/${props.sekarang.id}/selesai`, {
        preserveScroll: true,
        onSuccess: () => {
            modalSelesai.value = false;
            formSelesai.reset();
        },
    });
};

const durasiDetik = ref(0);
let timerDurasi;

watch(
    () => props.sekarang?.id,
    () => {
        durasiDetik.value = 0;
    },
);

const formatWaktu = (d) => {
    const m = Math.floor(d / 60);
    const s = d % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
};

onMounted(() => {
    timerDurasi = setInterval(() => {
        if (props.sekarang) {
            durasiDetik.value++;
        } else {
            durasiDetik.value = 0;
        }
    }, 1000);
});

onBeforeUnmount(() => clearInterval(timerDurasi));
</script>

<template>
    <div>
        <Head title="Panel Dokter / Nakes" />

        <div class="space-y-6">
            <!-- Top Title Bar -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="h-2.5 w-2.5 animate-pulse rounded-full bg-emerald-500"></span>
                        <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Panel Pemanggilan Pasien</h1>
                    </div>
                    <p class="mt-0.5 text-sm text-slate-500">
                        {{ poli ? `${poli.nama} (${poli.ruangan ?? 'Ruang Pelayanan'})` : 'Silakan pilih poliklinik tugas' }}
                    </p>
                </div>

                <!-- Poli Selector for Admin -->
                <div v-if="semuaPoli && semuaPoli.length" class="flex items-center gap-2">
                    <label class="text-xs font-bold text-slate-600">Ganti Poli:</label>
                    <select class="input !w-auto !py-2 text-xs font-semibold" :value="poli?.id ?? ''" @change="pilihPoli">
                        <option value="" disabled>Pilih poliklinik…</option>
                        <option v-for="p in semuaPoli" :key="p.id" :value="p.id">{{ p.nama }} ({{ p.kode }})</option>
                    </select>
                </div>
            </div>

            <!-- Warning if no poli assigned -->
            <div v-if="!poli" class="card py-12 text-center text-slate-600">
                <AlertCircle class="mx-auto mb-2.5 h-11 w-11 text-slate-400" />
                <h3 class="text-base font-bold text-slate-800">Akun Belum Ditempatkan di Poliklinik</h3>
                <p class="mt-1 text-xs text-slate-500">Silakan hubungi Administrator untuk mengatur poliklinik tugas Anda.</p>
            </div>

            <template v-else>
                <!-- Stats Counters -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="card flex items-center justify-between !p-4">
                        <div>
                            <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Total Pasien Hari Ini</span>
                            <span class="text-3xl font-black tabular-nums text-slate-900">{{ ringkas.total }}</span>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                            <Users class="h-5 w-5" />
                        </div>
                    </div>

                    <div class="card flex items-center justify-between border-amber-200 bg-amber-50/40 !p-4">
                        <div>
                            <span class="block text-xs font-bold uppercase tracking-wider text-amber-700">Masih Menunggu</span>
                            <span class="text-3xl font-black tabular-nums text-amber-700">{{ ringkas.menunggu }}</span>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <Clock class="h-5 w-5" />
                        </div>
                    </div>

                    <div class="card flex items-center justify-between border-emerald-200 bg-emerald-50/40 !p-4">
                        <div>
                            <span class="block text-xs font-bold uppercase tracking-wider text-emerald-800">Selesai Dilayani</span>
                            <span class="text-3xl font-black tabular-nums text-emerald-700">{{ ringkas.selesai }}</span>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <CheckCircle2 class="h-5 w-5" />
                        </div>
                    </div>
                </div>

                <!-- Workspace Console Grid -->
                <div class="grid items-start gap-6 lg:grid-cols-12">
                    <!-- Left Console: Active Patient -->
                    <section class="card space-y-6 border-2 border-brand-500/20 lg:col-span-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pasien Sedang Dilayani</span>
                            <span v-if="sekarang" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold tabular-nums text-emerald-800">
                                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-600"></span>
                                Konsultasi {{ formatWaktu(durasiDetik) }}
                            </span>
                        </div>

                        <div v-if="sekarang" class="relative overflow-hidden rounded-2xl border border-emerald-200 bg-gradient-to-b from-emerald-50/40 via-white to-emerald-50/60 p-6 text-center shadow-xs">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100/90 px-3 py-0.5 text-[10px] font-bold uppercase tracking-widest text-emerald-800">
                                <span class="h-1.5 w-1.5 animate-ping rounded-full bg-emerald-600"></span>
                                Nomor Antrean Aktif
                            </span>
                            <p class="my-3 text-7xl font-black tracking-tight tabular-nums text-brand-800">{{ sekarang.kode }}</p>
                            <h3 class="text-xl font-extrabold text-slate-900">{{ sekarang.nama_pasien }}</h3>

                            <div class="mt-2.5 flex flex-wrap items-center justify-center gap-2">
                                <span
                                    class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold"
                                    :class="sekarang.jenis_pasien === 'bpjs'
                                        ? 'border-emerald-300 bg-emerald-100 text-emerald-800'
                                        : 'border-slate-300 bg-slate-100 text-slate-700'"
                                >
                                    {{ sekarang.jenis_pasien === 'bpjs' ? 'BPJS / KIS' : 'Pasien Umum' }}
                                </span>
                                <span
                                    v-if="sekarang.kategori_usia === 'lansia'"
                                    class="rounded-full border border-amber-300 bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800"
                                >
                                    Prioritas Lansia
                                </span>
                                <span v-else class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold capitalize text-slate-600">
                                    {{ sekarang.kategori_usia }}
                                </span>
                            </div>

                            <p v-if="sekarang.keluhan" class="mx-auto mt-3 inline-block max-w-md rounded-xl border border-slate-200 bg-white/90 px-3.5 py-2 text-xs text-slate-600">
                                Keluhan: “{{ sekarang.keluhan }}”
                            </p>

                            <div class="mt-3 flex items-center justify-center gap-2 text-[11px] text-slate-500">
                                <span>Panggilan ke-{{ sekarang.panggil_count }}</span>
                                <span>&bull;</span>
                                <span>Daftar {{ sekarang.jam }} WIB</span>
                            </div>

                            <div class="mt-6 grid grid-cols-3 gap-2.5">
                                <button
                                    type="button"
                                    class="btn-outline flex-col gap-1 !py-3 font-bold"
                                    @click="aksi('ulang', sekarang.id)"
                                >
                                    <RotateCcw class="h-4 w-4 text-slate-700" />
                                    <span class="text-xs">Panggil Ulang</span>
                                </button>

                                <button
                                    type="button"
                                    class="btn-amber flex-col gap-1 !py-3 font-bold"
                                    @click="aksi('lewati', sekarang.id)"
                                >
                                    <SkipForward class="h-4 w-4" />
                                    <span class="text-xs">Lewati</span>
                                </button>

                                <button
                                    type="button"
                                    class="btn-primary flex-col gap-1 !py-3 font-bold"
                                    @click="bukaModalSelesai"
                                >
                                    <Check class="h-4 w-4" />
                                    <span class="text-xs">Selesai & Catat</span>
                                </button>
                            </div>
                        </div>

                        <div v-else class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-10 text-center">
                            <span class="text-5xl font-black text-slate-300">—</span>
                            <p class="mt-3 text-sm font-bold text-slate-700">Belum Ada Pasien yang Sedang Dipanggil</p>
                            <p class="mt-1 text-xs text-slate-400">Tekan tombol di bawah untuk memanggil nomor antrean berikutnya.</p>
                        </div>

                        <button
                            type="button"
                            class="btn-primary w-full !py-4 text-sm font-extrabold sm:text-base"
                            :disabled="!!sekarang || !menunggu.length"
                            @click="panggil"
                        >
                            <Megaphone class="h-5 w-5" />
                            <span>Panggil Pasien Berikutnya ({{ menunggu.length }} Menunggu)</span>
                        </button>
                    </section>

                    <!-- Right Column: Queue Lists -->
                    <section class="space-y-6 lg:col-span-6">
                        <div class="card">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700">
                                    Siap Dipanggil ({{ menunggu.length }})
                                </h2>
                                <span class="text-xs text-slate-400">Sudah check-in</span>
                            </div>

                            <p v-if="!menunggu.length" class="py-8 text-center text-xs text-slate-400">
                                Tidak ada pasien yang sudah check-in dan menunggu di poli ini.
                            </p>

                            <ul v-else class="max-h-80 divide-y divide-slate-100 overflow-y-auto pt-1">
                                <li v-for="a in menunggu" :key="a.id" class="flex items-center justify-between rounded-xl px-2 py-3 transition hover:bg-slate-50/80">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-sm font-black tabular-nums text-brand-800">
                                            {{ a.kode }}
                                        </span>
                                        <div>
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <p class="text-sm font-bold text-slate-900">{{ a.nama_pasien }}</p>
                                                <span
                                                    v-if="a.kategori_usia === 'lansia'"
                                                    class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-800"
                                                >
                                                    Prioritas Lansia
                                                </span>
                                            </div>
                                            <p v-if="a.keluhan" class="text-xs text-slate-500">“{{ a.keluhan }}”</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-xs font-semibold tabular-nums text-slate-400">{{ a.jam }}</span>
                                        <span class="text-[10px] font-bold uppercase" :class="a.jenis_pasien === 'bpjs' ? 'text-emerald-700' : 'text-slate-500'">
                                            {{ a.jenis_pasien }}
                                        </span>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div v-if="dilewati.length" class="card border-orange-200 bg-orange-50/30">
                            <div class="flex items-center justify-between border-b border-orange-200/60 pb-3">
                                <h2 class="text-sm font-bold uppercase tracking-wider text-orange-900">
                                    Pasien Terlewat ({{ dilewati.length }})
                                </h2>
                                <span class="text-xs text-orange-700">Dapat dipanggil kembali</span>
                            </div>

                            <ul class="divide-y divide-orange-100 pt-1">
                                <li v-for="a in dilewati" :key="a.id" class="flex items-center justify-between py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-12 items-center justify-center rounded-xl bg-orange-200 text-sm font-black tabular-nums text-orange-900">
                                            {{ a.kode }}
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">{{ a.nama_pasien }}</p>
                                            <StatusBadge status="dilewati" />
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn-outline !px-3 !py-1.5 text-xs font-bold text-brand-700 hover:bg-brand-50"
                                        :disabled="!!sekarang"
                                        @click="aksi('panggil-lewati', a.id)"
                                    >
                                        Panggil Lagi
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div v-if="belumCheckin.length" class="card border-slate-200/80 bg-slate-50/70">
                            <div class="flex items-center justify-between border-b border-slate-200/70 pb-3">
                                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-600">
                                    Daftar Online · Belum Check-in ({{ belumCheckin.length }})
                                </h2>
                                <span class="text-[11px] text-slate-400">Menunggu verifikasi di Loket</span>
                            </div>

                            <ul class="max-h-48 divide-y divide-slate-200/60 overflow-y-auto pt-1">
                                <li v-for="a in belumCheckin" :key="a.id" class="flex items-center justify-between py-2.5 text-xs">
                                    <div class="flex items-center gap-2.5">
                                        <span class="rounded-lg bg-slate-200/80 px-2 py-1 font-black tabular-nums text-slate-700">
                                            {{ a.kode }}
                                        </span>
                                        <span class="font-semibold text-slate-700">{{ a.nama_pasien }}</span>
                                    </div>
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">
                                        Belum Tiba
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </section>
                </div>
            </template>
        </div>

        <!-- Modal Selesai Pemeriksaan -->
        <Modal
            :show="modalSelesai"
            max-width="lg"
            title="Selesaikan Pemeriksaan Pasien"
            :subtitle="sekarang ? `Pasien: ${sekarang.kode} - ${sekarang.nama_pasien}` : ''"
            @close="modalSelesai = false"
        >
            <form @submit.prevent="prosesSelesai" class="mt-4 space-y-4">
                <div>
                    <label class="label">Diagnosis / Catatan Dokter (opsional)</label>
                    <textarea
                        v-model="formSelesai.catatan_medis"
                        rows="2"
                        class="input resize-none"
                        placeholder="Contoh: Faringitis akut, demam hari ke-3, anjuran istirahat cukup"
                    ></textarea>
                </div>

                <div>
                    <label class="label">Resep Obat / Tindakan Medis (opsional)</label>
                    <textarea
                        v-model="formSelesai.tindakan_resep"
                        rows="2"
                        class="input resize-none"
                        placeholder="Contoh: Paracetamol 500mg 3x1, Amoxicillin 500mg 3x1, Vitamin C 1x1"
                    ></textarea>
                    <p class="mt-1 text-[11px] text-slate-400">Catatan ini bersifat internal untuk arsip pemeriksaan (tidak ditampilkan di tiket publik).</p>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" @click="modalSelesai = false" class="btn-outline">Batal</button>
                    <button type="submit" class="btn-primary" :disabled="formSelesai.processing">
                        Simpan & Selesaikan Pelayanan
                    </button>
                </div>
            </form>
        </Modal>
    </div>
</template>
