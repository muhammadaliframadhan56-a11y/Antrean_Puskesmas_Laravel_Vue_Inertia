<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, useForm, usePoll } from '@inertiajs/vue3';
import {
    AlertTriangle,
    ArrowRightLeft,
    CheckCircle2,
    ClipboardList,
    Clock,
    Eye,
    Pencil,
    Plus,
    QrCode,
    Search,
    ShieldCheck,
    Tv,
    UserCheck,
} from 'lucide-vue-next';
import Modal from '../../Components/Modal.vue';
import StatusBadge from '../../Components/StatusBadge.vue';

const props = defineProps({
    polis: Array,
    daftar: Array,
    filterPoli: Number,
});

usePoll(6000, { only: ['daftar'] });

const cari = ref('');
const statusTab = ref('semua'); // 'semua' | 'belum_checkin' | 'siap' | 'selesai'
const batalModal = ref(null);
const editModal = ref(null);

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

const checkinForm = useForm({
    q: '',
});

const editForm = useForm({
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

const kirimCheckinKode = () => {
    if (!checkinForm.q.trim()) return;
    checkinForm.post('/loket/checkin-kode', {
        preserveScroll: true,
        onSuccess: () => checkinForm.reset(),
    });
};

const checkinLangsung = (a) => {
    router.patch(`/loket/${a.id}/checkin`, {}, { preserveScroll: true });
};

const bukaEditModal = (a) => {
    editModal.value = a;
    editForm.clearErrors();
    editForm.nama_pasien = a.nama_pasien;
    editForm.nik = a.nik ?? '';
    editForm.no_hp = a.no_hp ?? '';
    editForm.poli_id = a.poli_id;
    editForm.keluhan = a.keluhan ?? '';
    editForm.jenis_pasien = a.jenis_pasien ?? 'umum';
    editForm.no_bpjs = a.no_bpjs ?? '';
    editForm.kategori_usia = a.kategori_usia ?? 'dewasa';
};

const simpanEdit = () => {
    if (!editModal.value) return;
    editForm.put(`/loket/${editModal.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editModal.value = null;
            editForm.reset();
        },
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
    let list = props.daftar || [];

    if (statusTab.value === 'belum_checkin') {
        list = list.filter((a) => a.status === 'menunggu' && !a.sudah_checkin);
    } else if (statusTab.value === 'siap') {
        list = list.filter((a) => a.status === 'menunggu' && a.sudah_checkin);
    } else if (statusTab.value === 'selesai') {
        list = list.filter((a) => a.status === 'selesai');
    }

    if (!cari.value.trim()) return list;
    const q = cari.value.toLowerCase();
    return list.filter((a) =>
        a.kode.toLowerCase().includes(q) ||
        a.nama_pasien.toLowerCase().includes(q) ||
        (a.poli && a.poli.toLowerCase().includes(q)),
    );
});

const metrik = computed(() => {
    const list = props.daftar || [];
    return {
        total: list.length,
        belumCheckin: list.filter((a) => a.status === 'menunggu' && !a.sudah_checkin).length,
        bpjs: list.filter((a) => a.jenis_pasien === 'bpjs').length,
        selesai: list.filter((a) => a.status === 'selesai').length,
    };
});
</script>

<template>
    <div>
        <Head title="Loket Pendaftaran Pasien" />

        <div class="space-y-6">
            <!-- Page Header -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Loket Pendaftaran Pasien</h1>
                    <p class="mt-0.5 text-sm text-slate-500">Pendaftaran walk-in, verifikasi kedatangan (check-in) pasien online, serta edit & pindah poli.</p>
                </div>
                <a href="/display" target="_blank" class="btn-outline text-xs font-bold">
                    <Tv class="h-4 w-4 text-brand-600" />
                    <span>Buka Layar Display TV</span>
                </a>
            </div>

            <!-- Metrics Cards -->
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="card flex items-center gap-3.5 !p-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                        <ClipboardList class="h-5 w-5" />
                    </div>
                    <div>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Tiket</span>
                        <span class="text-2xl font-black tabular-nums text-slate-900">{{ metrik.total }}</span>
                    </div>
                </div>

                <div class="card flex items-center gap-3.5 !p-4" :class="metrik.belumCheckin ? 'border-amber-200 bg-amber-50/40' : ''">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <Clock class="h-5 w-5" />
                    </div>
                    <div>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-amber-700">Belum Check-in</span>
                        <span class="text-2xl font-black tabular-nums text-amber-700">{{ metrik.belumCheckin }}</span>
                    </div>
                </div>

                <div class="card flex items-center gap-3.5 !p-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <ShieldCheck class="h-5 w-5" />
                    </div>
                    <div>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pasien BPJS</span>
                        <span class="text-2xl font-black tabular-nums text-emerald-700">{{ metrik.bpjs }}</span>
                    </div>
                </div>

                <div class="card flex items-center gap-3.5 !p-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <CheckCircle2 class="h-5 w-5" />
                    </div>
                    <div>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Selesai Dilayani</span>
                        <span class="text-2xl font-black tabular-nums text-blue-700">{{ metrik.selesai }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Check-in Bar -->
            <form @submit.prevent="kirimCheckinKode" class="card border-brand-200/90 bg-gradient-to-r from-brand-50/80 via-white to-emerald-50/60 !p-4 shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-600 to-emerald-600 text-white shadow-sm shadow-brand-600/25">
                            <QrCode class="h-5 w-5" />
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Verifikasi Kedatangan Pasien Online (Check-in)</h2>
                            <p class="text-xs text-slate-500">Pindai QR tiket atau ketik kode antrean (mis. A002) / NIK untuk menandai pasien sudah hadir.</p>
                        </div>
                    </div>
                    <div class="flex flex-1 gap-2 sm:max-w-md">
                        <input
                            v-model="checkinForm.q"
                            class="input bg-white text-xs"
                            placeholder="Kode (A002) / NIK / Scan QR URL..."
                        />
                        <button type="submit" class="btn-primary shrink-0 !px-4 !py-2 text-xs font-bold" :disabled="checkinForm.processing">
                            <UserCheck class="h-4 w-4" />
                            <span>Check-in</span>
                        </button>
                    </div>
                </div>
            </form>

            <div class="grid items-start gap-6 lg:grid-cols-12">
                <!-- Form Pendaftaran Walk-in -->
                <form class="card space-y-4 lg:col-span-4" @submit.prevent="simpan">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900">Daftarkan Pasien Baru</h2>
                        <p class="text-xs text-slate-500">Pasien walk-in di loket otomatis berstatus sudah check-in.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <label
                            class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border p-2.5 text-xs font-bold transition"
                            :class="form.jenis_pasien === 'bpjs'
                                ? 'border-brand-600 bg-brand-50 text-brand-800 ring-1 ring-brand-500/20'
                                : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        >
                            <input type="radio" value="bpjs" v-model="form.jenis_pasien" class="sr-only" />
                            <span>BPJS / KIS</span>
                        </label>
                        <label
                            class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border p-2.5 text-xs font-bold transition"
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

                    <div v-if="form.jenis_pasien === 'bpjs'">
                        <label class="label" for="l-bpjs">No. Kartu BPJS (opsional)</label>
                        <input id="l-bpjs" v-model="form.no_bpjs" class="input tabular-nums" placeholder="0001234567890" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="label" for="l-nik">NIK KTP</label>
                            <input id="l-nik" v-model="form.nik" maxlength="16" inputmode="numeric" class="input tabular-nums" placeholder="16 digit" />
                            <p v-if="form.errors.nik" class="err">{{ form.errors.nik }}</p>
                        </div>
                        <div>
                            <label class="label" for="l-hp">No. HP</label>
                            <input id="l-hp" v-model="form.no_hp" inputmode="tel" class="input tabular-nums" placeholder="08..." />
                            <p v-if="form.errors.no_hp" class="err">{{ form.errors.no_hp }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="label">Poliklinik *</label>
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
                        <Plus class="h-4 w-4" />
                        <span>{{ form.processing ? 'Menerbitkan...' : 'Terbitkan Tiket Antrean' }}</span>
                    </button>
                </form>

                <!-- Tabel Antrean Hari Ini -->
                <section class="card lg:col-span-8">
                    <div class="mb-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Daftar Antrean Hari Ini</h2>
                                <p class="text-xs text-slate-500">Menampilkan {{ antreanTerfilter.length }} antrean tercatat.</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <div class="relative">
                                    <input
                                        v-model="cari"
                                        placeholder="Cari nama / kode..."
                                        class="rounded-xl border border-slate-200 py-2 pl-8 pr-3 text-xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                                    />
                                    <Search class="absolute left-2.5 top-2.5 h-3.5 w-3.5 text-slate-400" />
                                </div>

                                <select
                                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                                    :value="filterPoli ?? ''"
                                    @change="filter"
                                >
                                    <option value="">Semua Poli</option>
                                    <option v-for="p in polis" :key="p.id" :value="p.id">{{ p.nama }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tab Filter Status / Check-in -->
                        <div class="flex flex-wrap gap-1.5 border-b border-slate-100 pb-3 text-xs">
                            <button
                                v-for="tab in [
                                    { key: 'semua', label: 'Semua' },
                                    { key: 'belum_checkin', label: `Belum Check-in (${metrik.belumCheckin})` },
                                    { key: 'siap', label: 'Siap Dipanggil' },
                                    { key: 'selesai', label: 'Selesai' },
                                ]"
                                :key="tab.key"
                                type="button"
                                @click="statusTab = tab.key"
                                class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition"
                                :class="statusTab === tab.key
                                    ? 'bg-brand-600 text-white shadow-2xs'
                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                            >
                                {{ tab.label }}
                            </button>
                        </div>
                    </div>

                    <!-- Mobile Card List -->
                    <div class="divide-y divide-slate-100 rounded-xl border border-slate-100 sm:hidden">
                        <div v-for="a in antreanTerfilter" :key="`m-${a.id}`" class="space-y-3 p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-sm font-black tabular-nums text-brand-800">
                                        {{ a.kode }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ a.nama_pasien }}</p>
                                        <p class="text-xs text-slate-500">{{ a.poli }} &middot; {{ a.jam }} WIB</p>
                                    </div>
                                </div>
                                <StatusBadge :status="a.status" />
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 text-[10px]">
                                <span
                                    class="rounded px-1.5 py-0.5 font-bold"
                                    :class="a.jenis_pasien === 'bpjs'
                                        ? 'border border-emerald-200 bg-emerald-50 text-emerald-800'
                                        : 'bg-slate-100 text-slate-700'"
                                >
                                    {{ a.jenis_pasien === 'bpjs' ? 'BPJS' : 'UMUM' }}
                                </span>
                                <span
                                    v-if="a.kategori_usia === 'lansia'"
                                    class="rounded border border-amber-200 bg-amber-50 px-1.5 py-0.5 font-bold text-amber-800"
                                >
                                    Prioritas Lansia
                                </span>
                                <span v-if="a.status === 'menunggu' && !a.sudah_checkin" class="rounded bg-amber-100 px-1.5 py-0.5 font-bold text-amber-800">
                                    Belum Check-in
                                </span>
                                <span v-else-if="a.sudah_checkin" class="font-semibold text-emerald-700">
                                    Hadir {{ a.jam_checkin }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-2.5 text-xs">
                                <button
                                    v-if="a.status === 'menunggu' && !a.sudah_checkin"
                                    type="button"
                                    @click="checkinLangsung(a)"
                                    class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1.5 text-[11px] font-bold text-white"
                                >
                                    <UserCheck class="h-3.5 w-3.5" /> Check-in
                                </button>
                                <button
                                    v-if="a.bisa_edit"
                                    type="button"
                                    @click="bukaEditModal(a)"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-700"
                                >
                                    <Pencil class="h-3 w-3" /> Edit / Pindah
                                </button>
                                <Link
                                    :href="`/tiket/${a.token}`"
                                    target="_blank"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-brand-700"
                                >
                                    <Eye class="h-3 w-3" /> Tiket
                                </Link>
                                <button
                                    v-if="['menunggu', 'dilewati'].includes(a.status)"
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-rose-600"
                                    @click="konfirmasiBatal(a)"
                                >
                                    Batal
                                </button>
                            </div>
                        </div>
                        <p v-if="!antreanTerfilter.length" class="py-10 text-center text-xs text-slate-400">
                            Belum ada antrean yang sesuai.
                        </p>
                    </div>

                    <!-- Desktop Table -->
                    <div class="hidden overflow-x-auto rounded-xl border border-slate-100 sm:block">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-slate-100 bg-slate-50 font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Kode</th>
                                    <th class="px-2 py-3">Nama Pasien</th>
                                    <th class="px-2 py-3">Poli</th>
                                    <th class="px-2 py-3">Status & Kehadiran</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                <tr v-for="a in antreanTerfilter" :key="a.id" class="transition hover:bg-slate-50/80">
                                    <td class="px-4 py-3">
                                        <span class="block text-sm font-black tabular-nums text-brand-700">{{ a.kode }}</span>
                                        <span class="text-[10px] tabular-nums text-slate-400">{{ a.jam }}</span>
                                    </td>
                                    <td class="px-2 py-3">
                                        <span class="font-bold text-slate-800">{{ a.nama_pasien }}</span>
                                        <div class="mt-0.5 flex flex-wrap items-center gap-1">
                                            <span
                                                class="rounded px-1.5 py-0.5 text-[9px] font-bold"
                                                :class="a.jenis_pasien === 'bpjs'
                                                    ? 'border border-emerald-200 bg-emerald-50 text-emerald-800'
                                                    : 'bg-slate-100 text-slate-700'"
                                            >
                                                {{ a.jenis_pasien === 'bpjs' ? 'BPJS' : 'UMUM' }}
                                            </span>
                                            <span
                                                v-if="a.kategori_usia === 'lansia'"
                                                class="rounded border border-amber-200 bg-amber-50 px-1.5 py-0.5 text-[9px] font-bold text-amber-800"
                                            >
                                                Prioritas Lansia
                                            </span>
                                            <span
                                                class="text-[10px] font-semibold"
                                                :class="a.sumber === 'loket' ? 'text-slate-400' : 'text-blue-600'"
                                            >
                                                ({{ a.sumber === 'loket' ? 'Loket' : 'Online' }})
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-2 py-3 text-slate-600">{{ a.poli }}</td>
                                    <td class="px-2 py-3">
                                        <div class="flex flex-col items-start gap-1">
                                            <StatusBadge :status="a.status" />
                                            <span
                                                v-if="a.status === 'menunggu' && !a.sudah_checkin"
                                                class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-1.5 py-0.5 text-[10px] font-bold text-amber-800"
                                            >
                                                Belum Check-in
                                            </span>
                                            <span
                                                v-else-if="a.sudah_checkin"
                                                class="text-[10px] font-semibold text-emerald-700"
                                            >
                                                Hadir {{ a.jam_checkin }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                            <button
                                                v-if="a.status === 'menunggu' && !a.sudah_checkin"
                                                type="button"
                                                @click="checkinLangsung(a)"
                                                class="inline-flex cursor-pointer items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-bold text-white transition hover:bg-emerald-700"
                                            >
                                                <UserCheck class="h-3 w-3" />
                                                <span>Check-in</span>
                                            </button>
                                            <button
                                                v-if="a.bisa_edit"
                                                type="button"
                                                @click="bukaEditModal(a)"
                                                class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-brand-300 hover:text-brand-700"
                                            >
                                                <Pencil class="h-3 w-3" />
                                                <span>Edit / Pindah</span>
                                            </button>
                                            <Link
                                                :href="`/tiket/${a.token}`"
                                                target="_blank"
                                                class="inline-flex items-center gap-1 font-bold text-brand-700 hover:text-brand-800 hover:underline"
                                            >
                                                <Eye class="h-3.5 w-3.5" />
                                                <span>Tiket</span>
                                            </Link>
                                            <button
                                                v-if="['menunggu', 'dilewati'].includes(a.status)"
                                                type="button"
                                                class="cursor-pointer font-semibold text-rose-600 hover:text-rose-800 hover:underline"
                                                @click="konfirmasiBatal(a)"
                                            >
                                                Batal
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!antreanTerfilter.length">
                                    <td colspan="5" class="py-10 text-center text-slate-400">
                                        Belum ada antrean yang sesuai.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>

        <!-- Modal Edit Data & Pindah Poli -->
        <Modal
            :show="!!editModal"
            max-width="lg"
            title="Edit Data & Pindah Poliklinik"
            :subtitle="editModal ? `Antrean saat ini: ${editModal.kode} (${editModal.poli})` : ''"
            @close="editModal = null"
        >
            <form @submit.prevent="simpanEdit" class="mt-4 space-y-4">
                <div class="grid grid-cols-2 gap-2">
                    <label
                        class="flex cursor-pointer items-center justify-center rounded-xl border p-2.5 text-xs font-bold transition"
                        :class="editForm.jenis_pasien === 'bpjs'
                            ? 'border-brand-600 bg-brand-50 text-brand-800'
                            : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                    >
                        <input type="radio" value="bpjs" v-model="editForm.jenis_pasien" class="sr-only" />
                        <span>BPJS / KIS</span>
                    </label>
                    <label
                        class="flex cursor-pointer items-center justify-center rounded-xl border p-2.5 text-xs font-bold transition"
                        :class="editForm.jenis_pasien === 'umum'
                            ? 'border-brand-600 bg-brand-50 text-brand-800'
                            : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                    >
                        <input type="radio" value="umum" v-model="editForm.jenis_pasien" class="sr-only" />
                        <span>Pasien UMUM</span>
                    </label>
                </div>

                <div>
                    <label class="label">Nama Lengkap Pasien *</label>
                    <input v-model="editForm.nama_pasien" class="input font-semibold" />
                    <p v-if="editForm.errors.nama_pasien" class="err">{{ editForm.errors.nama_pasien }}</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="label">Poliklinik Tujuan *</label>
                        <select v-model="editForm.poli_id" class="input font-semibold">
                            <option v-for="p in polis" :key="p.id" :value="p.id">
                                {{ p.kode }} – {{ p.nama }}
                            </option>
                        </select>
                        <p v-if="editForm.errors.poli_id" class="err">{{ editForm.errors.poli_id }}</p>
                    </div>
                    <div>
                        <label class="label">Kategori Usia</label>
                        <select v-model="editForm.kategori_usia" class="input">
                            <option value="dewasa">Dewasa</option>
                            <option value="anak">Anak-anak</option>
                            <option value="lansia">Lansia / Prioritas</option>
                        </select>
                    </div>
                </div>

                <div
                    v-if="editModal && Number(editForm.poli_id) !== editModal.poli_id"
                    class="flex items-start gap-2 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900"
                >
                    <ArrowRightLeft class="mt-0.5 h-4 w-4 shrink-0 text-amber-700" />
                    <span>
                        Mengubah poliklinik akan menerbitkan <strong>nomor antrean baru</strong> di poli tujuan dan memverifikasi kehadiran pasien.
                    </span>
                </div>

                <div v-if="editForm.jenis_pasien === 'bpjs'">
                    <label class="label">No. Kartu BPJS</label>
                    <input v-model="editForm.no_bpjs" class="input tabular-nums" placeholder="0001234567890" />
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="label">NIK KTP (16 Digit)</label>
                        <input v-model="editForm.nik" maxlength="16" inputmode="numeric" class="input tabular-nums" />
                        <p v-if="editForm.errors.nik" class="err">{{ editForm.errors.nik }}</p>
                    </div>
                    <div>
                        <label class="label">No. HP / WhatsApp</label>
                        <input v-model="editForm.no_hp" inputmode="tel" class="input tabular-nums" />
                        <p v-if="editForm.errors.no_hp" class="err">{{ editForm.errors.no_hp }}</p>
                    </div>
                </div>

                <div>
                    <label class="label">Keluhan Singkat</label>
                    <input v-model="editForm.keluhan" class="input" />
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" class="btn-outline" @click="editModal = null">Batal</button>
                    <button type="submit" class="btn-primary" :disabled="editForm.processing">
                        {{ editForm.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </form>
        </Modal>

        <!-- Modal Konfirmasi Batal -->
        <Modal :show="!!batalModal" max-width="sm" @close="batalModal = null">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                    <AlertTriangle class="h-6 w-6" />
                </div>
                <h3 class="mt-3 text-base font-bold text-slate-900">Batalkan Antrean?</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Antrean nomor <strong>{{ batalModal?.kode }}</strong> atas nama <strong>{{ batalModal?.nama_pasien }}</strong> akan dibatalkan secara permanen.
                </p>
            </div>
            <div class="mt-5 flex gap-2">
                <button type="button" class="btn-outline flex-1" @click="batalModal = null">Tutup</button>
                <button type="button" class="btn-danger flex-1" @click="prosesBatal">Ya, Batalkan</button>
            </div>
        </Modal>
    </div>
</template>
