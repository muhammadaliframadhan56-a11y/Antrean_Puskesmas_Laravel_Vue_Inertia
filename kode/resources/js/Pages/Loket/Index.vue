<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, useForm, usePoll } from '@inertiajs/vue3';
import StatusBadge from '../../Components/StatusBadge.vue';

const props = defineProps({
    polis: Array,
    daftar: Array,
    filterPoli: Number,
});

usePoll(6000, { only: ['daftar'] });

const cari = ref('');
const batalModal = ref(null);

const form = useForm({
    nama_pasien: '',
    nik: '',
    no_hp: '',
    poli_id: '',
    keluhan: '',
    jenis_pasien: 'bpjs',
    no_bpjs: '',
    kategori_usia: 'dewasa',
});

const simpan = () => {
    form.post('/loket', {
        onSuccess: () => form.reset(),
        preserveScroll: true,
    });
};

const filter = (e) => {
    router.get('/loket', e.target.value ? { poli_id: e.target.value } : {}, {
        preserveState: true,
        preserveScroll: true,
    });
};

const konfirmasiBatal = (a) => {
    batalModal.value = a;
};

const prosesBatal = () => {
    if (!batalModal.value) return;
    router.patch(`/loket/${batalModal.value.id}/batal`, {}, {
        preserveScroll: true,
        onFinish: () => { batalModal.value = null; },
    });
};

const antreanTerfilter = computed(() => {
    if (!cari.value.trim()) return props.daftar;
    const q = cari.value.toLowerCase();
    return props.daftar.filter((a) =>
        a.kode.toLowerCase().includes(q) ||
        a.nama_pasien.toLowerCase().includes(q) ||
        (a.poli && a.poli.toLowerCase().includes(q))
    );
});

const metrik = computed(() => {
    const list = props.daftar || [];
    return {
        total: list.length,
        loket: list.filter((a) => a.sumber === 'loket').length,
        online: list.filter((a) => a.sumber === 'online').length,
        bpjs: list.filter((a) => a.jenis_pasien === 'bpjs').length,
        selesai: list.filter((a) => a.status === 'selesai').length,
    };
});
</script>

<template>
    <Head title="Loket Pendaftaran Pasien" />

    <div class="space-y-6">
        <!-- Page Title & Header -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Loket Pendaftaran Pasien</h1>
                <p class="text-sm text-slate-500">Pendaftaran pasien langsung di tempat (walk-in) dan manajemen tiket harian.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="/display" target="_blank" class="btn-outline text-xs font-bold">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="15" x="2" y="3" rx="2"/><path d="M7 21h10M12 18v3"/></svg>
                    Buka Layar Display TV
                </a>
            </div>
        </div>

        <!-- Metrics Cards -->
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="card !p-4 flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-800 font-bold">
                    📋
                </div>
                <div>
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Total Tiket</span>
                    <span class="text-2xl font-black text-slate-900">{{ metrik.total }}</span>
                </div>
            </div>
            <div class="card !p-4 flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700 font-bold">
                    🏢
                </div>
                <div>
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Walk-in Loket</span>
                    <span class="text-2xl font-black text-brand-700">{{ metrik.loket }}</span>
                </div>
            </div>
            <div class="card !p-4 flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 font-bold">
                    🏥
                </div>
                <div>
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Pasien BPJS/KIS</span>
                    <span class="text-2xl font-black text-emerald-700">{{ metrik.bpjs }}</span>
                </div>
            </div>
            <div class="card !p-4 flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700 font-bold">
                    ✅
                </div>
                <div>
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase">Selesai Dilayani</span>
                    <span class="text-2xl font-black text-blue-700">{{ metrik.selesai }}</span>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12 items-start">
            <!-- Form Pendaftaran Walk-in -->
            <form class="card space-y-4 lg:col-span-4 shadow-sm" @submit.prevent="simpan">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Daftarkan Pasien Baru (Walk-in)</h2>
                    <p class="text-xs text-slate-500">Terbitkan nomor antrean langsung untuk pasien di loket.</p>
                </div>

                <!-- Jenis Pasien -->
                <div class="grid grid-cols-2 gap-2">
                    <label
                        class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border p-2 text-xs font-bold transition"
                        :class="form.jenis_pasien === 'bpjs'
                            ? 'border-brand-600 bg-brand-50 text-brand-800 ring-1 ring-brand-500/20'
                            : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                    >
                        <input type="radio" value="bpjs" v-model="form.jenis_pasien" class="sr-only" />
                        <span>BPJS / KIS</span>
                    </label>
                    <label
                        class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border p-2 text-xs font-bold transition"
                        :class="form.jenis_pasien === 'umum'
                            ? 'border-brand-600 bg-brand-50 text-brand-800 ring-1 ring-brand-500/20'
                            : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                    >
                        <input type="radio" value="umum" v-model="form.jenis_pasien" class="sr-only" />
                        <span>Pasien UMUM</span>
                    </label>
                </div>

                <div>
                    <label class="label" for="l-nama">Nama Lengkap Pasien *</label>
                    <input id="l-nama" v-model="form.nama_pasien" class="input font-semibold" placeholder="Nama pasien" />
                    <p v-if="form.errors.nama_pasien" class="err">{{ form.errors.nama_pasien }}</p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label" for="l-nik">NIK KTP (opsional)</label>
                        <input id="l-nik" v-model="form.nik" maxlength="16" inputmode="numeric" class="input" placeholder="16 digit" />
                        <p v-if="form.errors.nik" class="err">{{ form.errors.nik }}</p>
                    </div>
                    <div>
                        <label class="label" for="l-hp">No. HP (opsional)</label>
                        <input id="l-hp" v-model="form.no_hp" inputmode="tel" class="input" placeholder="08..." />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label">Poliklinik Tujuan *</label>
                        <select v-model="form.poli_id" class="input">
                            <option value="" disabled>Pilih poli…</option>
                            <option v-for="p in polis" :key="p.id" :value="p.id">
                                {{ p.kode }} – {{ p.nama }}
                            </option>
                        </select>
                        <p v-if="form.errors.poli_id" class="err">{{ form.errors.poli_id }}</p>
                    </div>
                    <div>
                        <label class="label">Kategori Usia</label>
                        <select v-model="form.kategori_usia" class="input capitalize">
                            <option value="dewasa">Dewasa</option>
                            <option value="anak">Anak-anak</option>
                            <option value="lansia">Lansia</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="label" for="l-keluhan">Keluhan Singkat</label>
                    <input id="l-keluhan" v-model="form.keluhan" class="input" placeholder="Keluhan utama pasien" />
                </div>

                <button class="btn-primary w-full !py-3 font-bold" :disabled="form.processing">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                    <span>{{ form.processing ? 'Menerbitkan...' : 'Terbitkan Tiket Antrean' }}</span>
                </button>
            </form>

            <!-- Tabel Antrean Hari Ini -->
            <section class="card lg:col-span-8 shadow-sm">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Antrean Hari Ini</h2>
                        <p class="text-xs text-slate-500">Menampilkan {{ antreanTerfilter.length }} antrean tercatat.</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Search Box -->
                        <div class="relative">
                            <input
                                v-model="cari"
                                placeholder="Cari nama / kode..."
                                class="rounded-xl border border-slate-300 py-1.5 pl-8 pr-3 text-xs focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500"
                            />
                            <svg class="absolute left-2.5 top-2 h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        </div>

                        <!-- Filter Poli -->
                        <select
                            class="rounded-xl border border-slate-300 py-1.5 px-3 text-xs focus:border-brand-500 focus:outline-none"
                            :value="filterPoli ?? ''"
                            @change="filter"
                        >
                            <option value="">Semua Poli</option>
                            <option v-for="p in polis" :key="p.id" :value="p.id">{{ p.nama }}</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-100">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 uppercase tracking-wider text-slate-500 font-bold border-b border-slate-100">
                            <tr>
                                <th class="px-4 py-3">Kode</th>
                                <th class="py-3">Nama Pasien</th>
                                <th class="py-3">Poli</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Jam</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="a in antreanTerfilter" :key="a.id" class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 font-black text-brand-700 text-sm">{{ a.kode }}</td>
                                <td class="py-3">
                                    <span class="font-bold text-slate-800">{{ a.nama_pasien }}</span>
                                    <div class="flex items-center gap-1 mt-0.5">
                                        <span v-if="a.jenis_pasien === 'bpjs'" class="rounded bg-emerald-50 px-1.5 py-0.2 text-[9px] font-bold text-emerald-800 border border-emerald-200">BPJS</span>
                                        <span v-else class="rounded bg-slate-100 px-1.5 py-0.2 text-[9px] font-bold text-slate-700">UMUM</span>
                                        <span v-if="a.sumber === 'loket'" class="text-[9px] text-slate-400 font-semibold">(Loket)</span>
                                        <span v-else class="text-[9px] text-blue-600 font-semibold">(Online)</span>
                                    </div>
                                </td>
                                <td class="py-3 text-slate-600">{{ a.poli }}</td>
                                <td class="py-3"><StatusBadge :status="a.status" /></td>
                                <td class="py-3 text-slate-500">{{ a.jam }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    <Link
                                        :href="`/tiket/${a.token}`"
                                        target="_blank"
                                        class="inline-flex items-center gap-1 font-bold text-brand-700 hover:text-brand-800 hover:underline"
                                    >
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Tiket
                                    </Link>
                                    <button
                                        v-if="['menunggu', 'dilewati'].includes(a.status)"
                                        class="font-semibold text-rose-600 hover:text-rose-800 hover:underline"
                                        @click="konfirmasiBatal(a)"
                                    >
                                        Batalkan
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!antreanTerfilter.length">
                                <td colspan="6" class="py-10 text-center text-slate-400">
                                    Belum ada antrean yang sesuai.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Modal Konfirmasi Batal -->
        <div v-if="batalModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
                <div class="text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <h3 class="mt-3 text-base font-bold text-slate-900">Batalkan Antrean?</h3>
                    <p class="mt-2 text-xs text-slate-500">
                        Antrean nomor <strong>{{ batalModal.kode }}</strong> atas nama <strong>{{ batalModal.nama_pasien }}</strong> akan dibatalkan secara permanen.
                    </p>
                </div>
                <div class="mt-5 flex gap-2">
                    <button class="btn-outline flex-1" @click="batalModal = null">Tutup</button>
                    <button class="btn-danger flex-1" @click="prosesBatal">Ya, Batalkan</button>
                </div>
            </div>
        </div>
    </div>
</template>
