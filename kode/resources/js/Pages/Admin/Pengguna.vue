<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';

defineProps({ users: Array, polis: Array });

const labelRole = {
    admin: 'Administrator',
    petugas: 'Petugas Loket',
    nakes: 'Dokter / Nakes',
};

const editId = ref(null);
const hapusModal = ref(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'petugas',
    poli_id: '',
});

const reset = () => {
    editId.value = null;
    form.reset();
    form.clearErrors();
};

const edit = (u) => {
    editId.value = u.id;
    form.name = u.name;
    form.email = u.email;
    form.password = '';
    form.role = u.role;
    form.poli_id = u.poli_id ?? '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const simpan = () => {
    const opt = { preserveScroll: true, onSuccess: reset };
    editId.value ? form.put(`/admin/pengguna/${editId.value}`, opt) : form.post('/admin/pengguna', opt);
};

const konfirmasiHapus = (u) => {
    hapusModal.value = u;
};

const prosesHapus = () => {
    if (!hapusModal.value) return;
    router.delete(`/admin/pengguna/${hapusModal.value.id}`, {
        preserveScroll: true,
        onFinish: () => { hapusModal.value = null; },
    });
};
</script>

<template>
    <Head title="Kelola Pengguna Sistem" />

    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Pengguna & Hak Akses</h1>
            <p class="text-sm text-slate-500">Kelola akun administrator, petugas loket pendaftaran, dan dokter poliklinik.</p>
        </div>

        <!-- Form Tambah / Edit Pengguna -->
        <form class="card space-y-4 shadow-sm border border-slate-200" @submit.prevent="simpan">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900">
                    {{ editId ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' }}
                </h2>
                <span v-if="editId" class="rounded bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-800">Mode Edit</span>
            </div>

            <div class="grid gap-4 sm:grid-cols-6">
                <div class="sm:col-span-2">
                    <label class="label">Nama Lengkap & Gelar *</label>
                    <input v-model="form.name" class="input" placeholder="Contoh: dr. Ratna Wulandari" />
                    <p v-if="form.errors.name" class="err">{{ form.errors.name }}</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="label">Alamat Email *</label>
                    <input v-model="form.email" type="email" class="input" placeholder="nama@puskesmas.test" autocomplete="username" />
                    <p v-if="form.errors.email" class="err">{{ form.errors.email }}</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="label">Kata Sandi {{ editId ? '(kosongkan bila tidak diubah)' : '*' }}</label>
                    <input v-model="form.password" type="password" class="input" placeholder="••••••••" autocomplete="new-password" />
                    <p v-if="form.errors.password" class="err">{{ form.errors.password }}</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="label">Peran / Hak Akses *</label>
                    <select v-model="form.role" class="input font-semibold">
                        <option v-for="(l, k) in labelRole" :key="k" :value="k">{{ l }}</option>
                    </select>
                    <p v-if="form.errors.role" class="err">{{ form.errors.role }}</p>
                </div>

                <div v-if="form.role === 'nakes'" class="sm:col-span-4">
                    <label class="label">Ditempatkan di Poliklinik *</label>
                    <select v-model="form.poli_id" class="input">
                        <option value="" disabled>Pilih poliklinik tugas dokter…</option>
                        <option v-for="p in polis" :key="p.id" :value="p.id">{{ p.kode }} – {{ p.nama }} ({{ p.ruangan }})</option>
                    </select>
                    <p v-if="form.errors.poli_id" class="err">{{ form.errors.poli_id }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                <button class="btn-primary !py-2.5 font-bold" :disabled="form.processing">
                    {{ editId ? 'Simpan Perubahan Pengguna' : 'Tambahkan Pengguna Baru' }}
                </button>
                <button v-if="editId" type="button" class="btn-outline !py-2.5" @click="reset">
                    Batal Edit
                </button>
            </div>
        </form>

        <!-- Tabel Daftar Pengguna -->
        <div class="card overflow-x-auto !p-0 shadow-sm border border-slate-200">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 uppercase tracking-wider text-slate-500 font-bold border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Nama Pengguna</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Peran Akses</th>
                        <th class="py-3">Poliklinik Tugas</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr v-for="u in users" :key="u.id" class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-3.5 font-bold text-slate-900">{{ u.name }}</td>
                        <td class="py-3.5 text-slate-600">{{ u.email }}</td>
                        <td class="py-3.5">
                            <span
                                class="rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                :class="{
                                    'bg-purple-100 text-purple-800': u.role === 'admin',
                                    'bg-blue-100 text-blue-800': u.role === 'petugas',
                                    'bg-emerald-100 text-emerald-800': u.role === 'nakes',
                                }"
                            >
                                {{ labelRole[u.role] ?? u.role }}
                            </span>
                        </td>
                        <td class="py-3.5 text-slate-600 font-semibold">{{ u.poli ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
                            <button class="font-bold text-brand-700 hover:underline" @click="edit(u)">Edit</button>
                            <button class="font-bold text-rose-600 hover:underline" @click="konfirmasiHapus(u)">Hapus</button>
                        </td>
                    </tr>
                    <tr v-if="!users.length">
                        <td colspan="5" class="py-10 text-center text-slate-400">Belum ada pengguna terdaftar.</td>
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
                    <h3 class="mt-3 text-base font-bold text-slate-900">Hapus Pengguna?</h3>
                    <p class="mt-2 text-xs text-slate-500">
                        Akun pengguna <strong>{{ hapusModal.name }}</strong> ({{ hapusModal.email }}) akan dihapus dari sistem.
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
