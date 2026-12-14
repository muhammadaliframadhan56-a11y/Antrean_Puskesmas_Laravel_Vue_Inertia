<script setup>
import { computed, ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import {
    Building2,
    Check,
    Eye,
    EyeOff,
    KeyRound,
    Lock,
    Mail,
    Shield,
} from 'lucide-vue-next';

const props = defineProps({
    profil: Object,
});

const labelRole = {
    admin: 'Administrator',
    petugas: 'Petugas Loket',
    nakes: 'Dokter / Tenaga Medis',
};

const inisial = computed(() => {
    const bersih = (props.profil.name || 'U').replace(/^(drg\.|dr\.|bd\.|ns\.)\s*/i, '').trim();
    return bersih
        .split(' ')
        .slice(0, 2)
        .map((w) => w[0]?.toUpperCase())
        .join('') || 'U';
});

const profilForm = useForm({
    name: props.profil.name,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const showCurrent = ref(false);
const showNew = ref(false);
const showConfirm = ref(false);

const simpanProfil = () => {
    profilForm.put('/profil', { preserveScroll: true });
};

const simpanPassword = () => {
    passwordForm.put('/profil/password', {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
};
</script>

<template>
    <div>
        <Head title="Profil & Kata Sandi" />

        <div class="mx-auto max-w-4xl space-y-6">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Profil & Keamanan Akun</h1>
                <p class="mt-0.5 text-sm text-slate-500">Perbarui nama tampilan dan ganti kata sandi akun staf Anda secara mandiri.</p>
            </div>

            <div class="grid items-start gap-6 lg:grid-cols-12">
                <!-- Profil Akun -->
                <form class="card overflow-hidden !p-0 lg:col-span-5" @submit.prevent="simpanProfil">
                    <div class="relative h-20 bg-gradient-to-r from-brand-800 via-brand-700 to-emerald-600">
                        <div class="bg-grid-pattern pointer-events-none absolute inset-0 opacity-35"></div>
                    </div>

                    <div class="space-y-4 px-6 pb-6">
                        <div class="-mt-9 flex items-end gap-3">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border-4 border-white bg-gradient-to-br from-brand-600 to-emerald-700 text-lg font-black text-white shadow-md">
                                {{ inisial }}
                            </div>
                            <div class="min-w-0 pb-1">
                                <span class="inline-block rounded-full bg-brand-100 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-800">
                                    {{ labelRole[profil.role] ?? profil.role }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <label class="label" for="profil-nama">Nama Lengkap & Gelar *</label>
                            <input id="profil-nama" v-model="profilForm.name" class="input font-semibold" />
                            <p v-if="profilForm.errors.name" class="err">{{ profilForm.errors.name }}</p>
                        </div>

                        <div>
                            <label class="label">Alamat Email</label>
                            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-600">
                                <Mail class="h-4 w-4 text-slate-400" />
                                <span class="truncate">{{ profil.email }}</span>
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                            <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 text-xs">
                                <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    <Shield class="h-3.5 w-3.5 text-brand-600" /> Peran Akses
                                </span>
                                <p class="mt-1 font-bold text-slate-800">{{ labelRole[profil.role] ?? profil.role }}</p>
                            </div>

                            <div v-if="profil.poli" class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 text-xs">
                                <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    <Building2 class="h-3.5 w-3.5 text-brand-600" /> Poliklinik Tugas
                                </span>
                                <p class="mt-1 font-bold text-slate-800">
                                    {{ profil.poli.kode }} – {{ profil.poli.nama }}
                                    <span v-if="profil.poli.ruangan" class="font-medium text-slate-500">({{ profil.poli.ruangan }})</span>
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary w-full !py-2.5 text-xs font-bold" :disabled="profilForm.processing">
                            <Check class="h-4 w-4" />
                            <span>{{ profilForm.processing ? 'Menyimpan...' : 'Simpan Nama Profil' }}</span>
                        </button>
                    </div>
                </form>

                <!-- Ganti Kata Sandi -->
                <form class="card space-y-4 lg:col-span-7" @submit.prevent="simpanPassword">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3.5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <KeyRound class="h-5 w-5" />
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Ganti Kata Sandi</h2>
                            <p class="text-xs text-slate-500">Gunakan kata sandi minimal 6 karakter yang kuat dan mudah diingat.</p>
                        </div>
                    </div>

                    <div>
                        <label class="label" for="pw-lama">Kata Sandi Saat Ini *</label>
                        <div class="relative">
                            <input
                                id="pw-lama"
                                v-model="passwordForm.current_password"
                                :type="showCurrent ? 'text' : 'password'"
                                class="input pl-10 pr-10"
                                placeholder="Masukkan kata sandi saat ini"
                                autocomplete="current-password"
                            />
                            <Lock class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" />
                            <button
                                type="button"
                                @click="showCurrent = !showCurrent"
                                class="absolute right-3 top-2.5 cursor-pointer p-0.5 text-slate-400 hover:text-slate-600"
                                aria-label="Tampilkan kata sandi saat ini"
                            >
                                <Eye v-if="!showCurrent" class="h-4 w-4" />
                                <EyeOff v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <p v-if="passwordForm.errors.current_password" class="err">{{ passwordForm.errors.current_password }}</p>
                    </div>

                    <div>
                        <label class="label" for="pw-baru">Kata Sandi Baru *</label>
                        <div class="relative">
                            <input
                                id="pw-baru"
                                v-model="passwordForm.password"
                                :type="showNew ? 'text' : 'password'"
                                class="input pl-10 pr-10"
                                placeholder="Minimal 6 karakter"
                                autocomplete="new-password"
                            />
                            <Lock class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" />
                            <button
                                type="button"
                                @click="showNew = !showNew"
                                class="absolute right-3 top-2.5 cursor-pointer p-0.5 text-slate-400 hover:text-slate-600"
                                aria-label="Tampilkan kata sandi baru"
                            >
                                <Eye v-if="!showNew" class="h-4 w-4" />
                                <EyeOff v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <p v-if="passwordForm.errors.password" class="err">{{ passwordForm.errors.password }}</p>
                    </div>

                    <div>
                        <label class="label" for="pw-konfirmasi">Konfirmasi Kata Sandi Baru *</label>
                        <div class="relative">
                            <input
                                id="pw-konfirmasi"
                                v-model="passwordForm.password_confirmation"
                                :type="showConfirm ? 'text' : 'password'"
                                class="input pl-10 pr-10"
                                placeholder="Ulangi kata sandi baru"
                                autocomplete="new-password"
                            />
                            <Lock class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" />
                            <button
                                type="button"
                                @click="showConfirm = !showConfirm"
                                class="absolute right-3 top-2.5 cursor-pointer p-0.5 text-slate-400 hover:text-slate-600"
                                aria-label="Tampilkan konfirmasi kata sandi"
                            >
                                <Eye v-if="!showConfirm" class="h-4 w-4" />
                                <EyeOff v-else class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-3">
                        <button type="submit" class="btn-primary !px-6 !py-2.5 text-xs font-bold" :disabled="passwordForm.processing">
                            <KeyRound class="h-4 w-4" />
                            <span>{{ passwordForm.processing ? 'Memperbarui...' : 'Perbarui Kata Sandi' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
