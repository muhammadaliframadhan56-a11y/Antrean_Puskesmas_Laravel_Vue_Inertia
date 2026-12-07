<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Head, router, useForm, usePoll } from '@inertiajs/vue3';
import StatusBadge from '../../Components/StatusBadge.vue';

const props = defineProps({
    poli: Object,
    semuaPoli: Array,
    sekarang: Object,
    menunggu: Array,
    dilewati: Array,
    ringkas: Object,
});

usePoll(4000, { only: ['sekarang', 'menunggu', 'dilewati', 'ringkas'] });

const opt = { preserveScroll: true };
const panggil = () => router.post(`/nakes/poli/${props.poli.id}/panggil`, {}, opt);
const aksi = (jenis, id) => router.patch(`/nakes/${id}/${jenis}`, {}, opt);
const pilihPoli = (e) => router.get('/nakes', { poli_id: e.target.value }, { preserveState: false });

// Modal Selesai dengan Catatan Medis & Resep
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

// Stopwatch durasi konsultasi pasien yang sedang dipanggil
const durasiDetik = ref(0);
let timerDurasi;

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
    <Head title="Panel Dokter / Nakes" />

    <div class="space-y-6">
        <!-- Top Title Bar -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-3 w-3 rounded-full bg-emerald-500 animate-pulse"></span>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Panel Pemanggilan Pasien</h1>
                </div>
                <p class="text-sm text-slate-500">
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
        <div v-if="!poli" class="card text-center py-12 text-slate-600">
            <svg class="mx-auto h-12 w-12 text-slate-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
            <h3 class="text-base font-bold text-slate-800">Akun Belum Ditempatkan di Poliklinik</h3>
            <p class="mt-1 text-xs text-slate-500">Silakan hubungi Administrator untuk mengatur poliklinik tugas Anda.</p>
        </div>

        <template v-else>
            <!-- Stats Counters -->
            <div class="grid grid-cols-3 gap-4">
                <div class="card !p-4 flex items-center justify-between">
                    <div>
                        <span class="block text-xs font-bold uppercase text-slate-400">Total Pasien Hari Ini</span>
                        <span class="text-3xl font-black text-slate-900">{{ ringkas.total }}</span>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-lg">
                        👥
                    </div>
                </div>
                <div class="card !p-4 flex items-center justify-between border-amber-200 bg-amber-50/40">
                    <div>
                        <span class="block text-xs font-bold uppercase text-amber-700">Masih Menunggu</span>
                        <span class="text-3xl font-black text-amber-700">{{ ringkas.menunggu }}</span>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-lg">
                        ⏳
                    </div>
                </div>
                <div class="card !p-4 flex items-center justify-between border-emerald-200 bg-emerald-50/40">
                    <div>
                        <span class="block text-xs font-bold uppercase text-emerald-800">Selesai Dilayani</span>
                        <span class="text-3xl font-black text-emerald-700">{{ ringkas.selesai }}</span>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                        ✅
                    </div>
                </div>
            </div>

            <!-- Workspace Console Grid -->
            <div class="grid gap-6 lg:grid-cols-12 items-start">
                <!-- Left Console: Calling Card -->
                <section class="card space-y-6 lg:col-span-6 shadow-md border-2 border-brand-500/20">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pasien Sedang Dilayani</span>
                        <span v-if="sekarang" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-0.5 text-xs font-bold text-emerald-800">
                            <span class="h-2 w-2 rounded-full bg-emerald-600 animate-pulse"></span>
                            Konsultasi ({{ formatWaktu(durasiDetik) }})
                        </span>
                    </div>

                    <!-- Calling Active Patient -->
                    <div v-if="sekarang" class="rounded-2xl border border-emerald-200 bg-gradient-to-b from-white to-emerald-50/50 p-6 text-center shadow-xs">
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Nomor Antrean</span>
                        <p class="my-2 text-7xl font-black text-brand-800 drop-shadow-xs">{{ sekarang.kode }}</p>
                        <h3 class="text-xl font-extrabold text-slate-900">{{ sekarang.nama_pasien }}</h3>

                        <!-- Badges for Patient Type -->
                        <div class="mt-2 flex items-center justify-center gap-2">
                            <span v-if="sekarang.jenis_pasien === 'bpjs'" class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800 border border-emerald-300">
                                BPJS / KIS
                            </span>
                            <span v-else class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-700 border border-slate-300">
                                Pasien Umum
                            </span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600 capitalize">
                                {{ sekarang.kategori_usia }}
                            </span>
                        </div>

                        <p v-if="sekarang.keluhan" class="mt-3 text-xs text-slate-600 bg-white/90 p-2.5 rounded-xl border border-slate-200 inline-block max-w-md">
                            Keluhan: “{{ sekarang.keluhan }}”
                        </p>

                        <div class="mt-3 flex items-center justify-center gap-2 text-[11px] text-slate-500">
                            <span>Panggilan ke-{{ sekarang.panggil_count }}</span>
                            <span>&bull;</span>
                            <span>Mendaftar jam {{ sekarang.jam }} WIB</span>
                        </div>

                        <!-- Action Control Buttons -->
                        <div class="mt-6 grid grid-cols-3 gap-2.5">
                            <button
                                class="btn-outline font-bold !py-3 flex flex-col items-center justify-center gap-1"
                                @click="aksi('ulang', sekarang.id)"
                            >
                                <svg class="h-5 w-5 text-slate-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span class="text-xs">Panggil Ulang</span>
                            </button>

                            <button
                                class="btn-amber font-bold !py-3 flex flex-col items-center justify-center gap-1"
                                @click="aksi('lewati', sekarang.id)"
                            >
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                                <span class="text-xs">Lewati</span>
                            </button>

                            <button
                                class="btn-primary font-bold !py-3 flex flex-col items-center justify-center gap-1"
                                @click="bukaModalSelesai"
                            >
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                <span class="text-xs">Selesai & Catat</span>
                            </button>
                        </div>
                    </div>

                    <!-- Empty State for Calling -->
                    <div v-else class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 p-10 text-center">
                        <span class="text-5xl font-black text-slate-300">—</span>
                        <p class="mt-3 text-sm font-bold text-slate-700">Belum Ada Pasien yang Sedang Dipanggil</p>
                        <p class="mt-1 text-xs text-slate-400">Tekan tombol di bawah untuk memanggil nomor antrean berikutnya.</p>
                    </div>

                    <!-- Call Next Patient Button -->
                    <button
                        class="btn-primary w-full !py-4 text-base font-extrabold shadow-lg hover:shadow-xl transition"
                        :disabled="!!sekarang || !menunggu.length"
                        @click="panggil"
                    >
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
                        <span>📢 Panggil Pasien Berikutnya ({{ menunggu.length }} Menunggu)</span>
                    </button>
                </section>

                <!-- Right Column: Queue Lists -->
                <section class="space-y-6 lg:col-span-6">
                    <!-- Daftar Menunggu -->
                    <div class="card shadow-sm">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700">
                                Daftar Menunggu ({{ menunggu.length }})
                            </h2>
                            <span class="text-xs text-slate-400">Urut sesuai nomor antrean</span>
                        </div>

                        <p v-if="!menunggu.length" class="py-8 text-center text-xs text-slate-400">
                            Tidak ada pasien yang sedang menunggu di poli ini.
                        </p>

                        <ul v-else class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                            <li v-for="a in menunggu" :key="a.id" class="flex items-center justify-between py-3 hover:bg-slate-50/80 px-2 rounded-xl transition">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-12 items-center justify-center rounded-xl bg-brand-100 font-black text-brand-800 text-sm">
                                        {{ a.kode }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ a.nama_pasien }}</p>
                                        <p v-if="a.keluhan" class="text-xs text-slate-500">“{{ a.keluhan }}”</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="block text-xs font-semibold text-slate-400">Jam {{ a.jam }}</span>
                                    <span class="text-[10px] font-bold uppercase" :class="a.jenis_pasien === 'bpjs' ? 'text-emerald-700' : 'text-slate-500'">
                                        {{ a.jenis_pasien }}
                                    </span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Daftar Terlewat -->
                    <div v-if="dilewati.length" class="card shadow-sm border-orange-200 bg-orange-50/30">
                        <div class="flex items-center justify-between border-b border-orange-200/60 pb-3">
                            <h2 class="text-sm font-bold uppercase tracking-wider text-orange-900">
                                Pasien Terlewat ({{ dilewati.length }})
                            </h2>
                            <span class="text-xs text-orange-700">Dapat dipanggil kembali</span>
                        </div>

                        <ul class="divide-y divide-orange-100">
                            <li v-for="a in dilewati" :key="a.id" class="flex items-center justify-between py-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-12 items-center justify-center rounded-xl bg-orange-200 font-black text-orange-900 text-sm">
                                        {{ a.kode }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ a.nama_pasien }}</p>
                                        <StatusBadge status="dilewati" />
                                    </div>
                                </div>
                                <button
                                    class="btn-outline !py-1.5 !px-3 text-xs font-bold text-brand-700 hover:bg-brand-50"
                                    :disabled="!!sekarang"
                                    @click="aksi('panggil-lewati', a.id)"
                                >
                                    Panggil Lagi
                                </button>
                            </li>
                        </ul>
                    </div>
                </section>
            </div>
        </template>

        <!-- Modal Selesai Pemeriksaan -->
        <div v-if="modalSelesai" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Selesaikan Pemeriksaan Pasien</h3>
                        <p class="text-xs text-slate-500">Pasien: <strong>{{ sekarang?.kode }} - {{ sekarang?.nama_pasien }}</strong></p>
                    </div>
                    <button @click="modalSelesai = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                </div>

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
                        <p class="mt-1 text-[11px] text-slate-400">Catatan dan resep ini akan dapat dilihat pasien di tiket digital mereka.</p>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="modalSelesai = false" class="btn-outline">Batal</button>
                        <button type="submit" class="btn-primary" :disabled="formSelesai.processing">
                            Simpan & Selesaikan Pelayanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
