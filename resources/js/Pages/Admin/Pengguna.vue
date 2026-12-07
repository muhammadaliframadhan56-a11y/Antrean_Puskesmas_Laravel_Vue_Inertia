<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Trash2 } from 'lucide-vue-next';
import Modal from '../../Components/Modal.vue';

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
    <div>
        <Head title="Kelola Pengguna Sistem" />

        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Pengguna & Hak Akses</h1>
                <p class="mt-0.5 text-sm text-slate-500">Kelola akun administrator, petugas loket pendaftaran, dan dokter poliklinik.</p>
            </div>

            <!-- Form Tambah / Edit Pengguna -->
            <form class="card space-y-4" @submit.prevent="simpan">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-slate-900">
                        {{ editId ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' }}
                    </h2>
                    <span v-if="editId" class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">Mode Edit</span>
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
                        <label class="label">Kata Sandi {{ editId ? '(opsional)' : '*' }}</label>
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

                <div class="flex items-center gap-2 border-t border-slate-100 pt-3">
                    <button class="btn-primary !py-2.5 font-bold" :disabled="form.processing">
                        {{ editId ? 'Simpan Perubahan Pengguna' : 'Tambahkan Pengguna Baru' }}
                    </button>
                    <button v-if="editId" type="button" class="btn-outline !py-2.5" @click="reset">
                        Batal Edit
                    </button>
                </div>
            </form>

            <!-- Tabel Daftar Pengguna -->
            <div class="card overflow-x-auto !p-0">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-100 bg-slate-50 font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Nama Pengguna</th>
                            <th class="px-2 py-3.5">Email</th>
                            <th class="px-2 py-3.5">Peran Akses</th>
                            <th class="px-2 py-3.5">Poliklinik Tugas</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        <tr v-for="u in users" :key="u.id" class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-3.5 font-bold text-slate-900">{{ u.name }}</td>
                            <td class="px-2 py-3.5 text-slate-600">{{ u.email }}</td>
                            <td class="px-2 py-3.5">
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
                            <td class="px-2 py-3.5 font-semibold text-slate-600">{{ u.poli ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3">
                                <button type="button" class="cursor-pointer font-bold text-brand-700 hover:underline" @click="edit(u)">Edit</button>
                                <button type="button" class="cursor-pointer font-bold text-rose-600 hover:underline" @click="konfirmasiHapus(u)">Hapus</button>
                            </td>
                        </tr>
                        <tr v-if="!users.length">
                            <td colspan="5" class="py-10 text-center text-slate-400">Belum ada pengguna terdaftar.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <Modal :show="!!hapusModal" max-width="sm" @close="hapusModal = null">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                    <Trash2 class="h-6 w-6" />
                </div>
                <h3 class="mt-3 text-base font-bold text-slate-900">Hapus Pengguna?</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Akun pengguna <strong>{{ hapusModal?.name }}</strong> ({{ hapusModal?.email }}) akan dihapus dari sistem.
                </p>
            </div>
            <div class="mt-5 flex gap-2">
                <button type="button" class="btn-outline flex-1" @click="hapusModal = null">Batal</button>
                <button type="button" class="btn-danger flex-1" @click="prosesHapus">Ya, Hapus</button>
            </div>
        </Modal>
    </div>
</template>
