<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, useForm, usePoll } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Building2,
    CheckCircle2,
    ClipboardList,
    Eye,
    Plus,
    Search,
    ShieldCheck,
    Tv,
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
        (a.poli && a.poli.toLowerCase().includes(q)),
    );
});

const metrik = computed(() => {
    const list = props.daftar || [];
    return {
        total: list.length,
        loket: list.filter((a) => a.sumber === 'loket').length,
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
                    <p class="mt-0.5 text-sm text-slate-500">Pendaftaran pasien langsung di tempat (walk-in) dan pemantauan tiket harian.</p>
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

                <div class="card flex items-center gap-3.5 !p-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                        <Building2 class="h-5 w-5" />
                    </div>
                    <div>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Walk-in Loket</span>
                        <span class="text-2xl font-black tabular-nums text-brand-700">{{ metrik.loket }}</span>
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

            <div class="grid items-start gap-6 lg:grid-cols-12">
                <!-- Form Pendaftaran Walk-in -->
                <form class="card space-y-4 lg:col-span-4" @submit.prevent="simpan">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900">Daftarkan Pasien Baru</h2>
                        <p class="text-xs text-slate-500">Terbitkan nomor antrean langsung untuk pasien di loket.</p>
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
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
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

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-slate-100 bg-slate-50 font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Kode</th>
                                    <th class="px-2 py-3">Nama Pasien</th>
                                    <th class="px-2 py-3">Poli</th>
                                    <th class="px-2 py-3">Status</th>
                                    <th class="px-2 py-3">Jam</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                <tr v-for="a in antreanTerfilter" :key="a.id" class="transition hover:bg-slate-50/80">
                                    <td class="px-4 py-3 font-black tabular-nums text-brand-700 text-sm">{{ a.kode }}</td>
                                    <td class="px-2 py-3">
                                        <span class="font-bold text-slate-800">{{ a.nama_pasien }}</span>
                                        <div class="mt-0.5 flex items-center gap-1.5">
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
                                    <td class="px-2 py-3"><StatusBadge :status="a.status" /></td>
                                    <td class="px-2 py-3 tabular-nums text-slate-500">{{ a.jam }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right space-x-3">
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
        </div>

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
