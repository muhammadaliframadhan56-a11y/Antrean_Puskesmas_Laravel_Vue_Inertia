<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';

defineProps({ polis: Array });

const editId = ref(null);
const hapusModal = ref(null);

const form = useForm({
    kode: '',
    nama: '',
    ruangan: '',
    rata_rata_menit: 10,
    aktif: true,
});

const reset = () => {
    editId.value = null;
    form.reset();
    form.clearErrors();
};

const edit = (p) => {
    editId.value = p.id;
    form.kode = p.kode;
    form.nama = p.nama;
    form.ruangan = p.ruangan ?? '';
    form.rata_rata_menit = p.rata_rata_menit;
    form.aktif = !!p.aktif;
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
</script>

<template>
    <Head title="Kelola Poliklinik" />

    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Kelola Poliklinik</h1>
            <p class="text-sm text-slate-500">Atur daftar poli, ruangan periksa, dan estimasi waktu pelayanan per pasien.</p>
        </div>

        <!-- Form Tambah / Edit Poli -->
        <form class="card space-y-4 shadow-sm border border-slate-200" @submit.prevent="simpan">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">
                    {{ editId ? 'Edit Data Poliklinik' : 'Tambah Poliklinik Baru' }}
                </h2>
                <span v-if="editId" class="rounded bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-800">Mode Edit</span>
            </div>

            <div class="grid gap-4 sm:grid-cols-6">
                <div class="sm:col-span-1">
                    <label class="label">Kode *</label>
                    <input
                        v-model="form.kode"
                        maxlength="3"
                        class="input uppercase font-bold"
                        placeholder="A"
                    />
                    <p v-if="form.errors.kode" class="err">{{ form.errors.kode }}</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="label">Nama Poliklinik *</label>
                    <input
                        v-model="form.nama"
                        class="input font-semibold"
                        placeholder="Contoh: Poli Umum"
                    />
                    <p v-if="form.errors.nama" class="err">{{ form.errors.nama }}</p>
                </div>

                <div class="sm:col-span-1">
                    <label class="label">Ruangan</label>
                    <input
                        v-model="form.ruangan"
                        class="input"
                        placeholder="Ruang 1"
                    />
                </div>

                <div class="sm:col-span-1">
                    <label class="label">Menit/Pasien *</label>
                    <input
                        v-model="form.rata_rata_menit"
                        type="number"
                        min="1"
                        class="input"
                    />
                    <p v-if="form.errors.rata_rata_menit" class="err">{{ form.errors.rata_rata_menit }}</p>
                </div>

                <div class="sm:col-span-1 flex items-end">
                    <label class="mb-2.5 flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                        <input
                            v-model="form.aktif"
                            type="checkbox"
                            class="h-4 w-4 rounded accent-brand-600"
                        />
                        <span>Poli Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                <button class="btn-primary !py-2.5 font-bold" :disabled="form.processing">
                    {{ editId ? 'Simpan Perubahan Poli' : 'Tambahkan Poliklinik' }}
                </button>
                <button v-if="editId" type="button" class="btn-outline !py-2.5" @click="reset">
                    Batal Edit
                </button>
            </div>
        </form>

        <!-- Tabel Daftar Poliklinik -->
        <div class="card overflow-x-auto !p-0 shadow-sm border border-slate-200">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 uppercase tracking-wider text-slate-500 font-bold border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="py-3">Nama Poliklinik</th>
                        <th class="py-3">Ruangan</th>
                        <th class="py-3">Rata-rata Waktu</th>
                        <th class="py-3">Total Tiket Tercatat</th>
                        <th class="py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr v-for="p in polis" :key="p.id" class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-3.5 font-black text-brand-700 text-sm">{{ p.kode }}</td>
                        <td class="py-3.5 font-bold text-slate-800">{{ p.nama }}</td>
                        <td class="py-3.5 text-slate-600">{{ p.ruangan ?? '-' }}</td>
                        <td class="py-3.5 text-slate-600">± {{ p.rata_rata_menit }} menit</td>
                        <td class="py-3.5 text-slate-600 font-bold">{{ p.antreans_count ?? 0 }} tiket</td>
                        <td class="py-3.5">
                            <span
                                class="rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                :class="p.aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'"
                            >
                                {{ p.aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
                            <button class="font-bold text-brand-700 hover:underline" @click="edit(p)">Edit</button>
                            <button class="font-bold text-rose-600 hover:underline" @click="konfirmasiHapus(p)">Hapus</button>
                        </td>
                    </tr>
                    <tr v-if="!polis.length">
                        <td colspan="7" class="py-10 text-center text-slate-400">Belum ada poliklinik terdaftar.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <div v-if="hapusModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
                <div class="text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </div>
                    <h3 class="mt-3 text-base font-bold text-slate-900">Hapus Poliklinik?</h3>
                    <p class="mt-2 text-xs text-slate-500">
                        Poli <strong>{{ hapusModal.nama }} ({{ hapusModal.kode }})</strong> akan dihapus beserta riwayat data terkait.
                    </p>
                </div>
                <div class="mt-5 flex gap-2">
                    <button class="btn-outline flex-1" @click="hapusModal = null">Batal</button>
                    <button class="btn-danger flex-1" @click="prosesHapus">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</template>
