<script setup>
import { computed, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Download, Filter } from 'lucide-vue-next';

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

const rentangAktif = ref(null);

const terapkan = () => router.get('/admin/laporan', { ...form.data() }, { preserveState: true });

const setRentang = (hari) => {
    rentangAktif.value = hari;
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

const query = computed(() =>
    new URLSearchParams(
        Object.fromEntries(Object.entries(form.data()).filter(([, v]) => v !== '' && v !== null)),
    ).toString(),
);

const maks = computed(() => Math.max(1, ...props.harian.map((h) => h.total)));
const tinggi = (v) => Math.max(6, Math.round((v / maks.value) * 100)) + '%';
const tgl = (s) => new Date(s + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
</script>

<template>
    <div>
        <Head title="Laporan & Analitik Kunjungan" />

        <div class="space-y-6">
            <!-- Header & CSV Button -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Laporan & Analitik Antrean</h1>
                    <p class="mt-0.5 text-sm text-slate-500">Statistik dan rekapitulasi data kunjungan pasien Puskesmas.</p>
                </div>
                <a :href="`/admin/laporan/csv?${query}`" class="btn-primary text-xs font-bold">
                    <Download class="h-4 w-4" />
                    <span>Unduh File CSV (Excel)</span>
                </a>
            </div>

            <!-- Filter Card -->
            <div class="card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-700">
                        <Filter class="h-3.5 w-3.5 text-brand-600" />
                        Filter Periode & Poliklinik
                    </span>
                    <div class="flex items-center gap-1.5 text-xs">
                        <span class="text-slate-400">Pintasan:</span>
                        <button
                            v-for="preset in [
                                { hari: 0, label: 'Hari Ini' },
                                { hari: 7, label: '7 Hari' },
                                { hari: 30, label: '30 Hari' },
                            ]"
                            :key="preset.hari"
                            type="button"
                            @click="setRentang(preset.hari)"
                            class="cursor-pointer rounded-lg border px-2.5 py-1 font-semibold transition"
                            :class="rentangAktif === preset.hari
                                ? 'border-brand-600 bg-brand-50 text-brand-700'
                                : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        >
                            {{ preset.label }}
                        </button>
                    </div>
                </div>

                <form class="grid items-end gap-3 sm:grid-cols-4" @submit.prevent="() => { rentangAktif = null; terapkan(); }">
                    <div>
                        <label class="label">Dari Tanggal</label>
                        <input v-model="form.dari" type="date" class="input tabular-nums" />
                    </div>
                    <div>
                        <label class="label">Sampai Tanggal</label>
                        <input v-model="form.sampai" type="date" class="input tabular-nums" />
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
                <div class="card !p-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kunjungan</span>
                    <p class="mt-2 text-3xl font-black tabular-nums text-slate-900">{{ total.pasien }}</p>
                    <span class="text-[11px] text-slate-400">Pada rentang tanggal ini</span>
                </div>
                <div class="card border-emerald-200 bg-emerald-50/30 !p-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Selesai Dilayani</span>
                    <p class="mt-2 text-3xl font-black tabular-nums text-emerald-700">{{ total.selesai }}</p>
                    <span class="text-[11px] text-emerald-600">Pelayanan tuntas</span>
                </div>
                <div class="card border-blue-200 bg-blue-50/30 !p-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Rasio Selesai</span>
                    <p class="mt-2 text-3xl font-black tabular-nums text-blue-800">
                        {{ total.pasien ? Math.round((total.selesai / total.pasien) * 100) : 0 }}%
                    </p>
                    <span class="text-[11px] text-blue-600">Pasien terlayani dokter</span>
                </div>
                <div class="card border-amber-200 bg-amber-50/30 !p-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Poliklinik Aktif</span>
                    <p class="mt-2 text-3xl font-black tabular-nums text-amber-700">{{ perPoli.length }}</p>
                    <span class="text-[11px] text-amber-600">Unit poli melayani</span>
                </div>
            </div>

            <!-- Chart & Distribution -->
            <div class="grid items-start gap-6 lg:grid-cols-12">
                <section class="card lg:col-span-8">
                    <div class="mb-4 border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900">Grafik Kunjungan Harian</h2>
                        <p class="text-xs text-slate-500">Tren volume antrean pasien per hari.</p>
                    </div>

                    <p v-if="!harian.length" class="py-12 text-center text-xs text-slate-400">
                        Tidak ada riwayat data kunjungan pada rentang tanggal yang dipilih.
                    </p>

                    <div v-else class="relative flex h-60 items-end gap-2.5 overflow-x-auto rounded-2xl border border-slate-100 bg-slate-50/50 px-3 pb-3 pt-8">
                        <div
                            v-for="h in harian"
                            :key="h.tanggal"
                            class="group relative flex h-full min-w-11 flex-1 flex-col items-center justify-end gap-1.5"
                        >
                            <div class="absolute -top-7 z-10 hidden whitespace-nowrap rounded-lg bg-slate-900 px-2.5 py-1 text-[10px] font-bold text-white shadow-lg group-hover:block">
                                {{ h.total }} pasien ({{ h.selesai }} selesai)
                            </div>

                            <span class="text-[10px] font-bold tabular-nums text-slate-600">{{ h.total }}</span>
                            <div
                                class="w-full max-w-10 rounded-t-xl bg-gradient-to-t from-brand-600 via-brand-500 to-emerald-400 shadow-xs transition-all duration-300 group-hover:brightness-110"
                                :style="{ height: tinggi(h.total) }"
                            ></div>
                            <span class="max-w-full truncate text-[10px] font-semibold text-slate-500">
                                {{ tgl(h.tanggal) }}
                            </span>
                        </div>
                    </div>
                </section>

                <section class="card space-y-3 lg:col-span-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900">Volume per Poli</h2>
                        <p class="text-xs text-slate-500">Total pasien terlayani per poliklinik.</p>
                    </div>

                    <p v-if="!perPoli.length" class="py-4 text-center text-xs text-slate-400">—</p>

                    <div class="space-y-2.5">
                        <div
                            v-for="p in perPoli"
                            :key="p.nama"
                            class="flex items-center justify-between rounded-xl bg-slate-50 p-3 text-xs"
                        >
                            <div>
                                <span class="font-bold text-slate-800">{{ p.nama }}</span>
                                <span class="block text-[10px] tabular-nums text-slate-400">{{ p.selesai }} selesai dari {{ p.total }}</span>
                            </div>
                            <span class="text-base font-black tabular-nums text-brand-700">{{ p.total }}</span>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Tabel Detail Harian -->
            <div class="card overflow-hidden !p-0">
                <div class="border-b border-slate-100 bg-slate-50/50 px-5 py-3.5">
                    <h3 class="text-sm font-bold text-slate-800">Tabel Rincian Data Harian</h3>
                </div>

                <!-- Mobile Card List -->
                <div class="divide-y divide-slate-100 sm:hidden">
                    <div v-for="h in harian" :key="`m-${h.tanggal}`" class="space-y-2 p-4 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold tabular-nums text-slate-900">{{ h.tanggal }}</span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-bold tabular-nums text-slate-800">{{ h.total }} pasien</span>
                        </div>
                        <div class="grid grid-cols-4 gap-2 pt-1 text-center text-[11px]">
                            <div class="rounded-lg bg-emerald-50 p-1.5 text-emerald-800">
                                <span class="block text-[9px] uppercase">Selesai</span>
                                <strong class="tabular-nums">{{ h.selesai }}</strong>
                            </div>
                            <div class="rounded-lg bg-orange-50 p-1.5 text-orange-700">
                                <span class="block text-[9px] uppercase">Lewat</span>
                                <strong class="tabular-nums">{{ h.dilewati }}</strong>
                            </div>
                            <div class="rounded-lg bg-rose-50 p-1.5 text-rose-700">
                                <span class="block text-[9px] uppercase">Batal</span>
                                <strong class="tabular-nums">{{ h.batal }}</strong>
                            </div>
                            <div class="rounded-lg bg-slate-50 p-1.5 text-slate-700">
                                <span class="block text-[9px] uppercase">Tunggu</span>
                                <strong class="tabular-nums">{{ h.rata_tunggu ? h.rata_tunggu + 'm' : '-' }}</strong>
                            </div>
                        </div>
                    </div>
                    <p v-if="!harian.length" class="py-10 text-center text-xs text-slate-400">Tidak ada data untuk ditampilkan.</p>
                </div>

                <!-- Desktop Table -->
                <div class="hidden overflow-x-auto sm:block">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-slate-100 bg-slate-50 font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Tanggal</th>
                                <th class="px-2 py-3">Total Kunjungan</th>
                                <th class="px-2 py-3">Selesai</th>
                                <th class="px-2 py-3">Dilewati</th>
                                <th class="px-2 py-3">Dibatalkan</th>
                                <th class="px-5 py-3 text-right">Rata² Waktu Tunggu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="h in harian" :key="h.tanggal" class="transition hover:bg-slate-50/80">
                                <td class="px-5 py-3.5 font-bold tabular-nums text-slate-900">{{ h.tanggal }}</td>
                                <td class="px-2 py-3.5 font-black tabular-nums text-slate-800">{{ h.total }} pasien</td>
                                <td class="px-2 py-3.5 font-bold tabular-nums text-emerald-700">{{ h.selesai }}</td>
                                <td class="px-2 py-3.5 font-bold tabular-nums text-orange-600">{{ h.dilewati }}</td>
                                <td class="px-2 py-3.5 font-bold tabular-nums text-rose-600">{{ h.batal }}</td>
                                <td class="px-5 py-3.5 text-right font-bold tabular-nums text-slate-700">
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
        </div>
    </div>
</template>
