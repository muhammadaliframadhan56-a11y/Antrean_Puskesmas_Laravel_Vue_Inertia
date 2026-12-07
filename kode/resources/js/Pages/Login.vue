<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({ email: '', password: '', remember: false });
const showPassword = ref(false);

const masuk = () => form.post('/login', { onFinish: () => form.reset('password') });

const isiAkunDemo = (email) => {
    form.email = email;
    form.password = 'password';
};
</script>

<template>
    <Head title="Masuk Portal Petugas" />

    <div class="mx-auto max-w-md py-6">
        <div class="card shadow-lg border border-slate-200/90">
            <!-- Header Brand -->
            <div class="text-center">
                <Link href="/" class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-600 to-emerald-600 text-3xl font-black text-white shadow-lg shadow-brand-600/30 hover:scale-105 transition-transform">
                    +
                </Link>
                <h1 class="mt-4 text-2xl font-black tracking-tight text-slate-900">Portal Petugas & Nakes</h1>
                <p class="mt-1 text-xs text-slate-500">Puskesmas Bandar Jaya Barat</p>
            </div>

            <!-- Demo Quick-Fill Buttons -->
            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50/80 p-3.5">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2 text-center">
                    Klik untuk uji coba akun demo (Otomatis Terisi):
                </span>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button
                        type="button"
                        @click="isiAkunDemo('admin@puskesmas.test')"
                        class="rounded-xl border border-slate-200 bg-white p-2 font-bold text-slate-700 hover:border-brand-500 hover:bg-brand-50 hover:text-brand-800 transition"
                    >
                        👑 Administrator
                    </button>
                    <button
                        type="button"
                        @click="isiAkunDemo('loket@puskesmas.test')"
                        class="rounded-xl border border-slate-200 bg-white p-2 font-bold text-slate-700 hover:border-brand-500 hover:bg-brand-50 hover:text-brand-800 transition"
                    >
                        🎫 Petugas Loket
                    </button>
                    <button
                        type="button"
                        @click="isiAkunDemo('dokter.umum@puskesmas.test')"
                        class="rounded-xl border border-slate-200 bg-white p-2 font-bold text-slate-700 hover:border-brand-500 hover:bg-brand-50 hover:text-brand-800 transition"
                    >
                        🩺 Dokter Poli Umum
                    </button>
                    <button
                        type="button"
                        @click="isiAkunDemo('dokter.gigi@puskesmas.test')"
                        class="rounded-xl border border-slate-200 bg-white p-2 font-bold text-slate-700 hover:border-brand-500 hover:bg-brand-50 hover:text-brand-800 transition"
                    >
                        🦷 Dokter Poli Gigi
                    </button>
                </div>
            </div>

            <!-- Login Form -->
            <form class="mt-6 space-y-4" @submit.prevent="masuk">
                <div>
                    <label class="label" for="email">Alamat Email</label>
                    <div class="relative">
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="input pl-10"
                            placeholder="nama@puskesmas.test"
                            autocomplete="username"
                        />
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                    </div>
                    <p v-if="form.errors.email" class="err">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="label" for="pw">Kata Sandi</label>
                    <div class="relative">
                        <input
                            id="pw"
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            class="input pl-10 pr-10"
                            placeholder="••••••••"
                            autocomplete="current-password"
                        />
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600"
                        >
                            <svg v-if="!showPassword" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg v-else class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    <p v-if="form.errors.password" class="err">{{ form.errors.password }}</p>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 font-medium text-slate-600 cursor-pointer">
                        <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded accent-brand-600" />
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="btn-primary w-full !py-3 font-bold"
                    :disabled="form.processing"
                >
                    <span v-if="form.processing">Memeriksa Kredensial...</span>
                    <span v-else>Masuk ke Sistem</span>
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-4 text-center">
                <Link href="/" class="text-xs font-semibold text-brand-700 hover:underline">
                    &larr; Kembali ke Beranda Publik
                </Link>
            </div>
        </div>
    </div>
</template>
