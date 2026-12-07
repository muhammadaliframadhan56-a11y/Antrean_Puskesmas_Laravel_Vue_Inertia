<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Eye,
    EyeOff,
    HeartPulse,
    Lock,
    Mail,
    Shield,
    Stethoscope,
    Ticket,
} from 'lucide-vue-next';

defineProps({
    canDemoLogin: { type: Boolean, default: false },
});

const page = usePage();
const pengaturan = computed(() => page.props.pengaturan || {});

const form = useForm({ email: '', password: '', remember: false });
const showPassword = ref(false);

const masuk = () => form.post('/login', { onFinish: () => form.reset('password') });

const isiAkunDemo = (email) => {
    form.email = email;
    form.password = 'password';
};

const demoAccounts = [
    { label: 'Administrator', email: 'admin@puskesmas.test', icon: Shield },
    { label: 'Petugas Loket', email: 'loket@puskesmas.test', icon: Ticket },
    { label: 'Dokter Poli Umum', email: 'dokter.umum@puskesmas.test', icon: Stethoscope },
    { label: 'Dokter Poli Gigi', email: 'dokter.gigi@puskesmas.test', icon: Stethoscope },
];
</script>

<template>
    <div class="w-full max-w-md">
        <Head title="Masuk Portal Petugas" />

        <div class="card border-slate-200/90 p-7 shadow-xl sm:p-8">
            <!-- Header Brand -->
            <div class="text-center">
                <Link
                    href="/"
                    class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-600/25 transition-transform hover:scale-105"
                >
                    <HeartPulse class="h-7 w-7" />
                </Link>
                <h1 class="mt-4 text-2xl font-black tracking-tight text-slate-900">Portal Petugas & Nakes</h1>
                <p class="mt-1 text-xs font-medium text-slate-500">
                    {{ pengaturan.nama_puskesmas || 'UPTD Puskesmas Bandar Jaya Barat' }}
                </p>
            </div>

            <!-- Demo Quick-Fill Buttons (Only in Local Environment) -->
            <div v-if="canDemoLogin" class="mt-6 rounded-2xl border border-slate-200/80 bg-slate-50/80 p-3.5">
                <span class="mb-2.5 block text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    Akun Demo (Klik untuk mengisi otomatis)
                </span>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button
                        v-for="acc in demoAccounts"
                        :key="acc.email"
                        type="button"
                        @click="isiAkunDemo(acc.email)"
                        class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-2.5 py-2 font-semibold text-slate-700 transition hover:border-brand-500 hover:bg-brand-50 hover:text-brand-800"
                    >
                        <component :is="acc.icon" class="h-3.5 w-3.5 text-brand-600 shrink-0" />
                        <span class="truncate">{{ acc.label }}</span>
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
                            <Mail class="h-4 w-4" />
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
                            <Lock class="h-4 w-4" />
                        </div>
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-slate-400 hover:text-slate-600"
                            aria-label="Tampilkan kata sandi"
                        >
                            <Eye v-if="!showPassword" class="h-4 w-4" />
                            <EyeOff v-else class="h-4 w-4" />
                        </button>
                    </div>
                    <p v-if="form.errors.password" class="err">{{ form.errors.password }}</p>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex cursor-pointer items-center gap-2 font-medium text-slate-600">
                        <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded accent-brand-600" />
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="btn-primary w-full !py-3 font-bold"
                    :disabled="form.processing"
                >
                    <span>{{ form.processing ? 'Memeriksa Kredensial...' : 'Masuk ke Sistem' }}</span>
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-4 text-center">
                <Link href="/" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-700 hover:underline">
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Kembali ke Beranda Publik</span>
                </Link>
            </div>
        </div>
    </div>
</template>
