<script setup>
import { computed, ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Search, Trash2, Users, X } from 'lucide-vue-next';
import Modal from '../../Components/Modal.vue';

const props = defineProps({ users: Array, polis: Array });

const labelRole = {
    admin: 'Administrator',
    petugas: 'Petugas Loket',
    nakes: 'Dokter / Nakes',
};

const editId = ref(null);
const formTerbuka = ref(false);
const hapusModal = ref(null);
const cari = ref('');
const roleFilter = ref('semua');

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'petugas',
    poli_id: '',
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

const edit = (u) => {
    editId.value = u.id;
    form.name = u.name;
    form.email = u.email;
    form.password = '';
    form.role = u.role;
    form.poli_id = u.poli_id ?? '';
    formTerbuka.value = true;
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

const inisial = (nama) => {
    const bersih = (nama || 'U').replace(/^(drg\.|dr\.|bd\.|ns\.)\s*/i, '').trim();
    return bersih
        .split(' ')
        .slice(0, 2)
        .map((w) => w[0]?.toUpperCase())
        .join('') || 'U';
};

const usersTerfilter = computed(() => {
    let list = props.users || [];
    if (roleFilter.value !== 'semua') {
        list = list.filter((u) => u.role === roleFilter.value);
    }
    if (!cari.value.trim()) return list;
    const q = cari.value.toLowerCase();
    return list.filter((u) =>
        u.name.toLowerCase().includes(q) ||
        u.email.toLowerCase().includes(q) ||
        (u.poli && u.poli.toLowerCase().includes(q)),
    );
});
</script>

<template>
    <div>
        <Head title="Kelola Pengguna Sistem" />

        <div class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Pengguna & Hak Akses</h1>
                    <p class="mt-0.5 text-sm text-slate-500">Kelola akun administrator, petugas loket pendaftaran, dan dokter poliklinik.</p>
                </div>
                <button
                    type="button"
                    @click="formTerbuka && !editId ? reset() : bukaTambah()"
                    class="btn-primary text-xs font-bold"
                >
                    <X v-if="formTerbuka && !editId" class="h-4 w-4" />
                    <Plus v-else class="h-4 w-4" />
                    <span>{{ formTerbuka && !editId ? 'Tutup Form' : 'Tambah Pengguna' }}</span>
                </button>
            </div>

            <!-- Form Tambah / Edit Pengguna -->
            <form v-if="formTerbuka || form.hasErrors" class="card space-y-4 border-brand-200/80" @submit.prevent="simpan">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-brand-100 text-brand-700">
                            <Users class="h-4 w-4" />
                        </div>
                        <h2 class="text-base font-bold text-slate-900">
                            {{ editId ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' }}
                        </h2>
                    </div>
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
                    <button class="btn-primary !py-2.5 text-xs font-bold" :disabled="form.processing">
                        {{ editId ? 'Simpan Perubahan Pengguna' : 'Tambahkan Pengguna Baru' }}
                    </button>
                    <button type="button" class="btn-outline !py-2.5 text-xs" @click="reset">
                        Batal
                    </button>
                </div>
            </form>

            <!-- Daftar Pengguna -->
            <div class="card !p-0 overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/50 px-5 py-4">
                    <div class="flex flex-wrap gap-1.5 text-xs">
                        <button
                            v-for="tab in [
                                { key: 'semua', label: `Semua (${users.length})` },
                                { key: 'admin', label: 'Administrator' },
                                { key: 'petugas', label: 'Petugas Loket' },
                                { key: 'nakes', label: 'Dokter / Nakes' },
                            ]"
                            :key="tab.key"
                            type="button"
                            @click="roleFilter = tab.key"
                            class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition"
                            :class="roleFilter === tab.key
                                ? 'bg-brand-600 text-white shadow-2xs'
                                : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100'"
                        >
                            {{ tab.label }}
                        </button>
                    </div>

                    <div class="relative w-full sm:w-64">
                        <input
                            v-model="cari"
                            placeholder="Cari nama, email, poli..."
                            class="w-full rounded-xl border border-slate-200 bg-white py-2 pl-8 pr-3 text-xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                        <Search class="absolute left-2.5 top-2.5 h-3.5 w-3.5 text-slate-400" />
                    </div>
                </div>

                <!-- Mobile Card List -->
                <div class="divide-y divide-slate-100 sm:hidden">
                    <div v-for="u in usersTerfilter" :key="`m-${u.id}`" class="space-y-3 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-xs font-black text-brand-800">
                                    {{ inisial(u.name) }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-bold text-slate-900">{{ u.name }}</h3>
                                    <p class="truncate text-xs text-slate-500">{{ u.email }}</p>
                                </div>
                            </div>
                            <span
                                class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                :class="{
                                    'bg-purple-100 text-purple-800': u.role === 'admin',
                                    'bg-blue-100 text-blue-800': u.role === 'petugas',
                                    'bg-emerald-100 text-emerald-800': u.role === 'nakes',
                                }"
                            >
                                {{ labelRole[u.role] ?? u.role }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between pt-1 text-xs">
                            <span class="font-semibold text-slate-500">{{ u.poli ?? 'Semua unit' }}</span>
                            <div class="flex items-center gap-2">
                                <button type="button" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 font-semibold text-slate-700" @click="edit(u)">
                                    <Pencil class="h-3 w-3" /> Edit
                                </button>
                                <button type="button" class="inline-flex items-center gap-1 rounded-lg border border-rose-200 px-2.5 py-1 font-semibold text-rose-600" @click="konfirmasiHapus(u)">
                                    <Trash2 class="h-3 w-3" /> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    <p v-if="!usersTerfilter.length" class="py-10 text-center text-xs text-slate-400">Tidak ada pengguna yang sesuai.</p>
                </div>

                <!-- Desktop Table -->
                <div class="hidden overflow-x-auto sm:block">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-slate-100 bg-slate-50/70 font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Pengguna</th>
                                <th class="px-2 py-3.5">Email</th>
                                <th class="px-2 py-3.5">Peran Akses</th>
                                <th class="px-2 py-3.5">Poliklinik Tugas</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr v-for="u in usersTerfilter" :key="u.id" class="transition hover:bg-slate-50/80">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-[11px] font-black text-brand-800">
                                            {{ inisial(u.name) }}
                                        </span>
                                        <span class="font-bold text-slate-900">{{ u.name }}</span>
                                    </div>
                                </td>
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
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-brand-300 hover:text-brand-700"
                                            @click="edit(u)"
                                        >
                                            <Pencil class="h-3 w-3" />
                                            <span>Edit</span>
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-rose-600 transition hover:bg-rose-50"
                                            @click="konfirmasiHapus(u)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!usersTerfilter.length">
                                <td colspan="5" class="py-10 text-center text-slate-400">Tidak ada pengguna yang sesuai.</td>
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
