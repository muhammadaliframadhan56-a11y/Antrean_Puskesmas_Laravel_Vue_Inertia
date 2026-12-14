<script setup>
import { computed, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Building2, Clock, MapPin, Pencil, Plus, Search, Trash2, X } from 'lucide-vue-next';
import Modal from '../../Components/Modal.vue';

const props = defineProps({ polis: Array });

const editId = ref(null);
const formTerbuka = ref(false);
const hapusModal = ref(null);
const cari = ref('');
const statusFilter = ref('semua'); // 'semua' | 'aktif' | 'nonaktif'

const form = useForm({
    kode: '',
    nama: '',
    ruangan: '',
    rata_rata_menit: 10,
    aktif: true,
});

const reset = () => {
    editId.value = null;
    formTerbuka.value = false;
    form.reset();
    form.clearErrors();
};

const bukaTambah = () => {
    editId.value = null;
    form.reset();
    form.clearErrors();
    formTerbuka.value = true;
};

const edit = (p) => {
    editId.value = p.id;
    form.kode = p.kode;
    form.nama = p.nama;
    form.ruangan = p.ruangan ?? '';
    form.rata_rata_menit = p.rata_rata_menit;
    form.aktif = !!p.aktif;
    formTerbuka.value = true;
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const simpan = () => {
    const opt = { preserveScroll: true, onSuccess: reset };
    editId.value ? form.put(`/admin/poli/${editId.value}`, opt) : form.post('/admin/poli', opt);
};

const konfirmasiHapus = (p) => {
    hapusModal.value = p;
};

const prosesHapus = () => {
    if (!hapusModal.value) return;
    router.delete(`/admin/poli/${hapusModal.value.id}`, {
        preserveScroll: true,
        onFinish: () => { hapusModal.value = null; },
    });
};

const polisTerfilter = computed(() => {
    let list = props.polis || [];
    if (statusFilter.value === 'aktif') {
        list = list.filter((p) => p.aktif);
    } else if (statusFilter.value === 'nonaktif') {
        list = list.filter((p) => !p.aktif);
    }
    if (!cari.value.trim()) return list;
    const q = cari.value.toLowerCase();
    return list.filter((p) =>
        p.kode.toLowerCase().includes(q) ||
        p.nama.toLowerCase().includes(q) ||
        (p.ruangan && p.ruangan.toLowerCase().includes(q)),
    );
});
</script>

<template>
    <div>
        <Head title="Kelola Poliklinik" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Kelola Poliklinik</h1>
                    <p class="mt-0.5 text-sm text-slate-500">Atur daftar poli, ruangan periksa, dan estimasi waktu pelayanan per pasien.</p>
                </div>
                <button
                    type="button"
                    @click="formTerbuka && !editId ? reset() : bukaTambah()"
                    class="btn-primary text-xs font-bold"
                >
                    <X v-if="formTerbuka && !editId" class="h-4 w-4" />
                    <Plus v-else class="h-4 w-4" />
                    <span>{{ formTerbuka && !editId ? 'Tutup Form' : 'Tambah Poliklinik' }}</span>
                </button>
            </div>

            <!-- Form Tambah / Edit Poli -->
            <form v-if="formTerbuka || form.hasErrors" class="card space-y-4 border-brand-200/80" @submit.prevent="simpan">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-brand-100 text-brand-700">
                            <Building2 class="h-4 w-4" />
                        </div>
                        <h2 class="text-base font-bold text-slate-900">
                            {{ editId ? 'Edit Data Poliklinik' : 'Tambah Poliklinik Baru' }}
                        </h2>
                    </div>
                    <span v-if="editId" class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">Mode Edit</span>
                </div>

                <div class="grid gap-4 sm:grid-cols-6">
                    <div class="sm:col-span-1">
                        <label class="label">Kode *</label>
                        <input v-model="form.kode" maxlength="3" class="input font-bold uppercase" placeholder="A" />
                        <p v-if="form.errors.kode" class="err">{{ form.errors.kode }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="label">Nama Poliklinik *</label>
                        <input v-model="form.nama" class="input font-semibold" placeholder="Contoh: Poli Umum" />
                        <p v-if="form.errors.nama" class="err">{{ form.errors.nama }}</p>
                    </div>

                    <div class="sm:col-span-1">
                        <label class="label">Ruangan</label>
                        <input v-model="form.ruangan" class="input" placeholder="Ruang 1" />
                    </div>

                    <div class="sm:col-span-1">
                        <label class="label">Menit/Pasien *</label>
                        <input v-model="form.rata_rata_menit" type="number" min="1" class="input tabular-nums" />
                        <p v-if="form.errors.rata_rata_menit" class="err">{{ form.errors.rata_rata_menit }}</p>
                    </div>

                    <div class="flex items-end sm:col-span-1">
                        <label class="mb-2.5 flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-700">
                            <input v-model="form.aktif" type="checkbox" class="h-4 w-4 rounded accent-brand-600" />
                            <span>Poli Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center gap-2 border-t border-slate-100 pt-3">
                    <button class="btn-primary !py-2.5 text-xs font-bold" :disabled="form.processing">
                        {{ editId ? 'Simpan Perubahan Poli' : 'Tambahkan Poliklinik' }}
                    </button>
                    <button type="button" class="btn-outline !py-2.5 text-xs" @click="reset">
                        Batal
                    </button>
                </div>
            </form>

            <!-- Filter & Search Bar + Daftar -->
            <div class="card !p-0 overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/50 px-5 py-4">
                    <div class="flex flex-wrap gap-1.5 text-xs">
                        <button
                            v-for="tab in [
                                { key: 'semua', label: `Semua (${polis.length})` },
                                { key: 'aktif', label: 'Aktif' },
                                { key: 'nonaktif', label: 'Nonaktif' },
                            ]"
                            :key="tab.key"
                            type="button"
                            @click="statusFilter = tab.key"
                            class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition"
                            :class="statusFilter === tab.key
                                ? 'bg-brand-600 text-white shadow-2xs'
                                : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100'"
                        >
                            {{ tab.label }}
                        </button>
                    </div>

                    <div class="relative w-full sm:w-64">
                        <input
                            v-model="cari"
                            placeholder="Cari kode, nama poli, ruang..."
                            class="w-full rounded-xl border border-slate-200 bg-white py-2 pl-8 pr-3 text-xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                        <Search class="absolute left-2.5 top-2.5 h-3.5 w-3.5 text-slate-400" />
                    </div>
                </div>

                <!-- Mobile Card List -->
                <div class="divide-y divide-slate-100 sm:hidden">
                    <div v-for="p in polisTerfilter" :key="`m-${p.id}`" class="space-y-3 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-sm font-black text-brand-800">
                                    {{ p.kode }}
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">{{ p.nama }}</h3>
                                    <p class="text-xs text-slate-500">{{ p.ruangan ?? 'Tanpa ruangan' }} &middot; ± {{ p.rata_rata_menit }} menit</p>
                                </div>
                            </div>
                            <span
                                class="rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                :class="p.aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'"
                            >
                                {{ p.aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between pt-1 text-xs">
                            <span class="font-semibold tabular-nums text-slate-500">{{ p.antreans_count ?? 0 }} tiket tercatat</span>
                            <div class="flex items-center gap-2">
                                <button type="button" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 font-semibold text-slate-700" @click="edit(p)">
                                    <Pencil class="h-3 w-3" /> Edit
                                </button>
                                <button type="button" class="inline-flex items-center gap-1 rounded-lg border border-rose-200 px-2.5 py-1 font-semibold text-rose-600" @click="konfirmasiHapus(p)">
                                    <Trash2 class="h-3 w-3" /> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    <p v-if="!polisTerfilter.length" class="py-10 text-center text-xs text-slate-400">Tidak ada poliklinik yang sesuai.</p>
                </div>

                <!-- Desktop Table -->
                <div class="hidden overflow-x-auto sm:block">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-slate-100 bg-slate-50/70 font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Kode & Nama Poli</th>
                                <th class="px-2 py-3.5">Ruangan</th>
                                <th class="px-2 py-3.5">Durasi Rata²</th>
                                <th class="px-2 py-3.5">Total Tiket</th>
                                <th class="px-2 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="p in polisTerfilter" :key="p.id" class="transition hover:bg-slate-50/80">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-xs font-black text-brand-800">
                                            {{ p.kode }}
                                        </span>
                                        <span class="text-sm font-bold text-slate-900">{{ p.nama }}</span>
                                    </div>
                                </td>
                                <td class="px-2 py-3.5 text-slate-600">
                                    <span class="inline-flex items-center gap-1">
                                        <MapPin class="h-3.5 w-3.5 text-slate-400" />
                                        {{ p.ruangan ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-2 py-3.5 tabular-nums text-slate-600">
                                    <span class="inline-flex items-center gap-1">
                                        <Clock class="h-3.5 w-3.5 text-slate-400" />
                                        ± {{ p.rata_rata_menit }} menit
                                    </span>
                                </td>
                                <td class="px-2 py-3.5 font-bold tabular-nums text-slate-700">{{ p.antreans_count ?? 0 }} tiket</td>
                                <td class="px-2 py-3.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                        :class="p.aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full" :class="p.aktif ? 'bg-emerald-600' : 'bg-slate-500'"></span>
                                        {{ p.aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-brand-300 hover:text-brand-700"
                                            @click="edit(p)"
                                        >
                                            <Pencil class="h-3 w-3" />
                                            <span>Edit</span>
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-rose-600 transition hover:bg-rose-50"
                                            @click="konfirmasiHapus(p)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!polisTerfilter.length">
                                <td colspan="6" class="py-10 text-center text-slate-400">Tidak ada poliklinik yang sesuai.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <Modal :show="!!hapusModal" max-width="sm" @close="hapusModal = null">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                    <Trash2 class="h-6 w-6" />
                </div>
                <h3 class="mt-3 text-base font-bold text-slate-900">Hapus Poliklinik?</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Poli <strong>{{ hapusModal?.nama }} ({{ hapusModal?.kode }})</strong> akan dihapus dari daftar poliklinik.
                </p>
            </div>
            <div class="mt-5 flex gap-2">
                <button type="button" class="btn-outline flex-1" @click="hapusModal = null">Batal</button>
                <button type="button" class="btn-danger flex-1" @click="prosesHapus">Ya, Hapus</button>
            </div>
        </Modal>
    </div>
</template>
