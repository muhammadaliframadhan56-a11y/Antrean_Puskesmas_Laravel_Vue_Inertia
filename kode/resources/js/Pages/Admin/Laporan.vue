<script setup>
import { computed } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';

const props = defineProps({
    filter: Object,
    polis: Array,
    harian: Array,
    perPoli: Array,
    total: Object,
});

const form = useForm({
    dari: props.filter.dari,
    sampai: props.filter.sampai,
    poli_id: props.filter.poli_id ?? '',
});

const terapkan = () => router.get('/admin/laporan', { ...form.data() }, { preserveState: true });

const setRentang = (hari) => {
    const d = new Date();
    form.sampai = d.toISOString().split('T')[0];
    if (hari === 0) {
        form.dari = form.sampai;
    } else {
        d.setDate(d.getDate() - hari);
        form.dari = d.toISOString().split('T')[0];
    }
    terapkan();
};

const query = computed(() => new URLSearchParams(
    Object.fromEntries(Object.entries(form.data()).filter(([, v]) => v !== '' && v !== null)),
).toString());

const maks = computed(() => Math.max(1, ...props.harian.map((h) => h.total)));
const tinggi = (v) => Math.max(6, Math.round((v / maks.value) * 100)) + '%';
const tgl = (s) => new Date(s + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
</script>

<template>
    <Head title="Laporan & Analitik Kunjungan" />

    <div class="space-y-6">
        <!-- Page Title & CSV Button -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Laporan & Analitik Antrean</h1>
                <p class="text-sm text-slate-500">Statistik dan rekapitulasi data kunjungan pasien Puskesmas.</p>
            </div>
            <a
                :href="`/admin/laporan/csv?${query}`"
                class="btn-primary text-xs font-bold shadow-md"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh File CSV (Excel)</span>
            </a>
        </div>

        <!-- Filter Card with Quick Date Presets -->
        <div class="card space-y-4 shadow-sm border border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Filter Periode & Poliklinik</span>
                <div class="flex items-center gap-1.5 text-xs">
                    <span class="text-slate-400">Pintasan:</span>
                    <button type="button" @click="setRentang(0)" class="rounded-lg border px-2 py-1 font-semibold text-slate-600 hover:bg-slate-50">Hari Ini</button>
                    <button type="button" @click="setRentang(7)" class="rounded-lg border px-2 py-1 font-semibold text-slate-600 hover:bg-slate-50">7 Hari</button>
                    <button type="button" @click="setRentang(30)" class="rounded-lg border px-2 py-1 font-semibold text-slate-600 hover:bg-slate-50">30 Hari</button>
                </div>
            </div>

            <form class="grid items-end gap-3 sm:grid-cols-4" @submit.prevent="terapkan">
                <div>
                    <label class="label">Dari Tanggal</label>
                    <input v-model="form.dari" type="date" class="input" />
                </div>
                <div>
                    <label class="label">Sampai Tanggal</label>
                    <input v-model="form.sampai" type="date" class="input" />
                    <p v-if="form.errors.sampai" class="err">{{ form.errors.sampai }}</p>
                </div>
                <div>
                    <label class="label">Filter Poliklinik</label>
                    <select v-model="form.poli_id" class="input">
                        <option value="">Semua Poliklinik</option>
                        <option v-for="p in polis" :key="p.id" :value="p.id">{{ p.nama }}</option>
                    </select>
                </div>
                <button class="btn-primary !py-2.5 font-bold">
                    Terapkan Filter
                </button>
            </form>
        </div>

        <!-- Summary Metrics -->
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="card !p-5 border-slate-200">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kunjungan</span>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ total.pasien }}</p>
                <span class="text-[11px] text-slate-400">Pada rentang tanggal ini</span>
            </div>
            <div class="card !p-5 border-emerald-200 bg-emerald-50/30">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Selesai Dilayani</span>
                <p class="mt-2 text-3xl font-black text-emerald-700">{{ total.selesai }}</p>
                <span class="text-[11px] text-emerald-600">Pelayanan tuntas</span>
            </div>
            <div class="card !p-5 border-blue-200 bg-blue-50/30">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Rasio Keberhasilan</span>
                <p class="mt-2 text-3xl font-black text-blue-800">
                    {{ total.pasien ? Math.round((total.selesai / total.pasien) * 100) : 0 }}%
                </p>
                <span class="text-[11px] text-blue-600">Pasien terlayani dokter</span>
            </div>
            <div class="card !p-5 border-amber-200 bg-amber-50/30">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Poliklinik Aktif</span>
                <p class="mt-2 text-3xl font-black text-amber-700">{{ perPoli.length }}</p>
                <span class="text-[11px] text-amber-600">Unit poli melayani</span>
            </div>
        </div>

        <!-- Chart & Distribution Section -->
        <div class="grid gap-6 lg:grid-cols-12 items-start">
            <!-- Grafik Bar Kunjungan Harian -->
            <section class="card lg:col-span-8 shadow-sm">
                <div class="border-b border-slate-100 pb-3 mb-4">
                    <h2 class="text-base font-bold text-slate-900">Grafik Kunjungan Harian</h2>
                    <p class="text-xs text-slate-500">Tren volume antrean pasien per hari.</p>
                </div>

                <p v-if="!harian.length" class="py-12 text-center text-xs text-slate-400">
                    Tidak ada riwayat data kunjungan pada rentang tanggal yang dipilih.
                </p>

                <div v-else class="flex h-56 items-end gap-2 overflow-x-auto pb-2 pt-6 px-2">
                    <div
                        v-for="h in harian"
                        :key="h.tanggal"
                        class="group relative flex h-full min-w-10 flex-1 flex-col items-center justify-end gap-1.5"
                    >
                        <!-- Tooltip on hover -->
                        <div class="absolute -top-7 hidden rounded bg-slate-800 px-2 py-0.5 text-[10px] font-bold text-white group-hover:block z-10 whitespace-nowrap shadow-md">
                            {{ h.total }} pasien ({{ h.selesai }} selesai)
                        </div>

                        <span class="text-[10px] font-bold text-slate-600">{{ h.total }}</span>
                        <div
                            class="w-full rounded-t-lg bg-gradient-to-t from-brand-600 to-emerald-500 group-hover:brightness-110 transition-all duration-300"
                            :style="{ height: tinggi(h.total) }"
                        ></div>
                        <span class="text-[10px] font-semibold text-slate-400 truncate max-w-full">
                            {{ tgl(h.tanggal) }}
                        </span>
                    </div>
                </div>
            </section>

            <!-- Ringkasan per Poli -->
            <section class="card lg:col-span-4 shadow-sm space-y-3">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Volume per Poli</h2>
                    <p class="text-xs text-slate-500">Total pasien terlayani per poliklinik.</p>
                </div>

                <p v-if="!perPoli.length" class="text-xs text-slate-400 py-4 text-center">—</p>

                <div class="space-y-2.5">
                    <div
                        v-for="p in perPoli"
                        :key="p.nama"
                        class="flex items-center justify-between rounded-xl bg-slate-50 p-3 text-xs"
                    >
                        <div>
                            <span class="font-bold text-slate-800">{{ p.nama }}</span>
                            <span class="block text-[10px] text-slate-400">{{ p.selesai }} selesai dari {{ p.total }}</span>
                        </div>
                        <span class="text-base font-black text-brand-700">{{ p.total }}</span>
                    </div>
                </div>
            </section>
        </div>

        <!-- Tabel Detail Harian -->
        <div class="card overflow-x-auto !p-0 shadow-sm border border-slate-200">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="text-sm font-bold text-slate-800">Tabel Rincian Data Harian</h3>
            </div>
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 uppercase tracking-wider text-slate-500 font-bold border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="py-3">Total Kunjungan</th>
                        <th class="py-3">Selesai</th>
                        <th class="py-3">Dilewati</th>
                        <th class="py-3">Dibatalkan</th>
                        <th class="px-5 py-3 text-right">Rata² Waktu Tunggu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr v-for="h in harian" :key="h.tanggal" class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-3.5 font-bold text-slate-900">{{ h.tanggal }}</td>
                        <td class="py-3.5 font-black text-slate-800">{{ h.total }} pasien</td>
                        <td class="py-3.5 text-emerald-700 font-bold">{{ h.selesai }}</td>
                        <td class="py-3.5 text-orange-600 font-bold">{{ h.dilewati }}</td>
                        <td class="py-3.5 text-rose-600 font-bold">{{ h.batal }}</td>
                        <td class="px-5 py-3.5 text-right font-bold text-slate-700">
                            {{ h.rata_tunggu ? h.rata_tunggu + ' menit' : '-' }}
                        </td>
                    </tr>
                    <tr v-if="!harian.length">
                        <td colspan="6" class="py-10 text-center text-slate-400">Tidak ada data untuk ditampilkan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
