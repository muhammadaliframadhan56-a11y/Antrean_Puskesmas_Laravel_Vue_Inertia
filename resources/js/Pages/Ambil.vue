<script setup>
import { computed, onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Check,
    CheckCircle2,
    ChevronRight,
    CreditCard,
    Info,
    MapPin,
    ShieldCheck,
} from 'lucide-vue-next';

const props = defineProps({ polis: Array });

const form = useForm({
    nama_pasien: '',
    nik: '',
    no_hp: '',
    poli_id: '',
    jenis_pasien: 'bpjs',
    kategori_usia: 'dewasa',
});

onMounted(() => {
    const urlParams = new URLSearchParams(window.location.search);
    const poliParam = urlParams.get('poli');
    if (poliParam && props.polis.some((p) => p.id == poliParam)) {
        form.poli_id = parseInt(poliParam, 10);
    } else if (props.polis.length > 0) {
        form.poli_id = props.polis[0].id;
    }
});

const kirim = () => form.post('/ambil-antrean');

const poliTerpilih = computed(() => props.polis.find((p) => p.id === form.poli_id));

const estimasiPreview = computed(() => {
    if (!poliTerpilih.value) return '—';
    const menunggu = poliTerpilih.value.menunggu ?? 0;
    const perPasien = Math.max(1, poliTerpilih.value.rata_rata_menit ?? 10);
    const menit = (menunggu + 1) * perPasien;
    const waktu = new Date(Date.now() + menit * 60000);
    return waktu.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
});
</script>

<template>
    <div>
        <Head title="Pendaftaran Antrean Mandiri" />

        <div class="mx-auto max-w-6xl space-y-6">
            <!-- Breadcrumb & Title -->
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <nav class="mb-2 flex items-center gap-1.5 text-xs text-slate-500">
                        <Link href="/" class="hover:text-brand-700">Beranda</Link>
                        <ChevronRight class="h-3.5 w-3.5 text-slate-400" />
                        <span class="font-semibold text-slate-800">Pendaftaran Antrean</span>
                    </nav>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Pendaftaran Antrean Pasien Mandiri</h1>
                    <p class="mt-1 text-sm text-slate-500">Daftarkan kunjungan poliklinik Anda untuk mendapatkan nomor antrean dan estimasi jam periksa dokter.</p>
                </div>

                <!-- Step Progress Pills -->
                <div class="hidden items-center gap-2 rounded-2xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold shadow-2xs sm:flex">
                    <span class="inline-flex items-center gap-1.5" :class="form.poli_id ? 'text-brand-700' : 'text-slate-400'">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full text-[10px] font-black" :class="form.poli_id ? 'bg-brand-600 text-white' : 'bg-slate-200 text-slate-600'">1</span>
                        Poli
                    </span>
                    <ChevronRight class="h-3.5 w-3.5 text-slate-300" />
                    <span class="inline-flex items-center gap-1.5 text-brand-700">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-600 text-[10px] font-black text-white">2</span>
                        Kepesertaan
                    </span>
                    <ChevronRight class="h-3.5 w-3.5 text-slate-300" />
                    <span class="inline-flex items-center gap-1.5" :class="form.nama_pasien.trim().length >= 3 ? 'text-brand-700' : 'text-slate-400'">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full text-[10px] font-black" :class="form.nama_pasien.trim().length >= 3 ? 'bg-brand-600 text-white' : 'bg-slate-200 text-slate-600'">3</span>
                        Identitas
                    </span>
                </div>
            </div>

            <div class="grid items-start gap-8 lg:grid-cols-12">
                <!-- Form Section -->
                <form class="card space-y-6 lg:col-span-7" @submit.prevent="kirim">
                    <!-- Bagian 1: Pilih Poliklinik -->
                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <label class="label !mb-0 text-slate-800">1. Pilih Poliklinik Tujuan *</label>
                            <span class="text-xs text-slate-400">Pilih satu poliklinik aktif</span>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div
                                v-for="p in polis"
                                :key="p.id"
                                @click="form.poli_id = p.id"
                                class="group relative flex cursor-pointer flex-col justify-between rounded-2xl border p-4 transition-all"
                                :class="form.poli_id === p.id
                                    ? 'border-brand-600 bg-brand-50/70 shadow-xs ring-2 ring-brand-500/20'
                                    : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60'"
                            >
                                <div class="flex items-center justify-between">
                                    <span
                                        class="flex h-8 w-8 items-center justify-center rounded-xl text-sm font-black transition"
                                        :class="form.poli_id === p.id ? 'bg-brand-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700'"
                                    >
                                        {{ p.kode }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-600">
                                            <MapPin class="h-2.5 w-2.5" />
                                            {{ p.ruangan ?? 'Lt. 1' }}
                                        </span>
                                        <CheckCircle2 v-if="form.poli_id === p.id" class="h-4 w-4 text-brand-600" />
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <h4 class="text-sm font-bold text-slate-900 transition group-hover:text-brand-700">{{ p.nama }}</h4>
                                    <div class="mt-1.5 flex items-center justify-between text-xs">
                                        <span class="text-slate-500">Antrean menunggu:</span>
                                        <span class="font-bold tabular-nums" :class="p.menunggu > 3 ? 'text-amber-600' : 'text-emerald-700'">
                                            {{ p.menunggu }} pasien
                                        </span>
                                    </div>
                                </div>

                                <input type="radio" class="sr-only" :value="p.id" v-model="form.poli_id" />
                            </div>
                        </div>
                        <p v-if="form.errors.poli_id" class="err">{{ form.errors.poli_id }}</p>
                    </div>

                    <!-- Bagian 2: Jenis Kepesertaan & Kategori Usia -->
                    <div class="space-y-4 border-t border-slate-100 pt-6">
                        <label class="label !mb-0 text-slate-800">2. Jenis Pasien & Kategori Usia</label>

                        <div class="grid grid-cols-2 gap-3">
                            <label
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border p-3 text-xs font-bold transition"
                                :class="form.jenis_pasien === 'bpjs'
                                    ? 'border-brand-600 bg-brand-50 text-brand-800 ring-2 ring-brand-500/20'
                                    : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                            >
                                <input type="radio" value="bpjs" v-model="form.jenis_pasien" class="sr-only" />
                                <ShieldCheck class="h-4 w-4 shrink-0" :class="form.jenis_pasien === 'bpjs' ? 'text-brand-600' : 'text-slate-400'" />
                                <span>Pasien BPJS / KIS</span>
                            </label>
                            <label
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border p-3 text-xs font-bold transition"
                                :class="form.jenis_pasien === 'umum'
                                    ? 'border-brand-600 bg-brand-50 text-brand-800 ring-2 ring-brand-500/20'
                                    : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                            >
                                <input type="radio" value="umum" v-model="form.jenis_pasien" class="sr-only" />
                                <CreditCard class="h-4 w-4 shrink-0" :class="form.jenis_pasien === 'umum' ? 'text-brand-600' : 'text-slate-400'" />
                                <span>Pasien Umum / Mandiri</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <label
                                v-for="kat in [
                                    { value: 'dewasa', label: 'Dewasa' },
                                    { value: 'anak', label: 'Anak-anak' },
                                    { value: 'lansia', label: 'Lansia / Prioritas' },
                                ]"
                                :key="kat.value"
                                class="flex cursor-pointer items-center justify-center rounded-xl border p-2.5 text-center text-xs font-semibold transition"
                                :class="form.kategori_usia === kat.value
                                    ? 'border-brand-600 bg-brand-50 text-brand-800 ring-1 ring-brand-500/30'
                                    : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                            >
                                <input type="radio" :value="kat.value" v-model="form.kategori_usia" class="sr-only" />
                                <span>{{ kat.label }}</span>
                            </label>
                        </div>
                    </div>

                    <!-- Bagian 3: Data Pasien -->
                    <div class="space-y-4 border-t border-slate-100 pt-6">
                        <label class="label !mb-0 text-slate-800">3. Identitas Pasien</label>

                        <div>
                            <label class="label" for="nama">Nama Lengkap Pasien *</label>
                            <input
                                id="nama"
                                v-model="form.nama_pasien"
                                class="input font-semibold"
                                placeholder="Sesuai KTP / Kartu BPJS / KK"
                            />
                            <p v-if="form.errors.nama_pasien" class="err">{{ form.errors.nama_pasien }}</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="label" for="hp">Nomor HP / WhatsApp</label>
                                <input
                                    id="hp"
                                    v-model="form.no_hp"
                                    inputmode="tel"
                                    class="input tabular-nums"
                                    placeholder="Contoh: 081234567890"
                                />
                                <p class="mt-1 text-[11px] text-slate-400">Untuk mencari ulang tiket Anda jika tautan hilang.</p>
                                <p v-if="form.errors.no_hp" class="err">{{ form.errors.no_hp }}</p>
                            </div>
                            <div>
                                <label class="label" for="nik">NIK KTP (16 Digit, opsional)</label>
                                <input
                                    id="nik"
                                    v-model="form.nik"
                                    inputmode="numeric"
                                    maxlength="16"
                                    class="input tabular-nums"
                                    placeholder="Contoh: 1802xxxxxxxxxxxx"
                                />
                                <p class="mt-1 text-[11px] text-slate-400">Mencegah pendaftaran ganda di poli yang sama.</p>
                                <p v-if="form.errors.nik" class="err">{{ form.errors.nik }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="btn-primary w-full !py-3.5 text-base font-bold"
                            :disabled="form.processing || !form.poli_id"
                        >
                            <Check v-if="!form.processing" class="h-5 w-5" />
                            <span>{{ form.processing ? 'Sedang Memproses Tiket...' : 'Dapatkan Nomor Antrean Sekarang' }}</span>
                        </button>
                        <p class="mt-2.5 text-center text-xs text-slate-400">
                            Dengan menekan tombol ini, data Anda akan didaftarkan ke sistem antrean hari ini.
                        </p>
                    </div>
                </form>

                <!-- Sticky Sidebar: Boarding Pass Live Preview & Guidelines -->
                <div class="space-y-5 lg:sticky lg:top-24 lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-xl shadow-slate-900/5">
                        <div class="relative bg-gradient-to-br from-brand-700 via-brand-800 to-emerald-900 p-5 text-white">
                            <div class="bg-grid-pattern pointer-events-none absolute inset-0 opacity-30"></div>
                            <div class="relative z-10">
                                <div class="flex items-center justify-between text-xs text-emerald-200">
                                    <span class="font-bold uppercase tracking-wider">Preview Tiket Anda</span>
                                    <span class="rounded-md bg-white/20 px-2 py-0.5 text-[10px] font-bold text-white">HARI INI</span>
                                </div>
                                <h3 class="mt-2 text-lg font-black">{{ poliTerpilih?.nama ?? 'Pilih Poliklinik' }}</h3>
                                <p class="text-xs text-emerald-100">{{ poliTerpilih?.ruangan ?? 'Ruang Pelayanan' }}</p>
                            </div>
                        </div>

                        <!-- Perforated Divider -->
                        <div class="relative flex items-center justify-center border-t border-dashed border-slate-300 bg-white py-1">
                            <div class="absolute -left-3 h-6 w-6 rounded-full border-r border-slate-200 bg-slate-50 shadow-inner"></div>
                            <div class="absolute -right-3 h-6 w-6 rounded-full border-l border-slate-200 bg-slate-50 shadow-inner"></div>
                        </div>

                        <div class="space-y-4 p-6">
                            <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/80 p-4 text-center">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor Antrean Anda</span>
                                <p class="my-1 text-5xl font-black tracking-wider tabular-nums text-brand-700">
                                    {{ poliTerpilih ? poliTerpilih.kode + '...' : '—' }}
                                </p>
                                <div class="mt-2 flex items-center justify-center gap-1.5">
                                    <span class="rounded-full bg-amber-100 px-3 py-0.5 text-xs font-bold text-amber-800">
                                        Perlu Check-in di Loket
                                    </span>
                                    <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-[11px] font-bold uppercase text-slate-700">
                                        {{ form.jenis_pasien }}
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-2 text-xs text-slate-600">
                                <div class="flex justify-between border-b border-slate-100 py-1.5">
                                    <span>Pasien</span>
                                    <strong class="max-w-[60%] truncate text-slate-800">{{ form.nama_pasien.trim() || '—' }}</strong>
                                </div>
                                <div class="flex justify-between border-b border-slate-100 py-1.5">
                                    <span>Kategori</span>
                                    <strong class="capitalize text-slate-800">{{ form.kategori_usia }}</strong>
                                </div>
                                <div class="flex justify-between border-b border-slate-100 py-1.5">
                                    <span>Antrean di Depan</span>
                                    <strong class="tabular-nums text-slate-800">{{ poliTerpilih?.menunggu ?? 0 }} orang</strong>
                                </div>
                                <div class="flex justify-between py-1.5">
                                    <span>Perkiraan Panggilan</span>
                                    <strong class="tabular-nums text-brand-700">{{ estimasiPreview }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card space-y-3 border-brand-200/80 bg-gradient-to-br from-brand-50/90 to-teal-50/40">
                        <div class="flex items-center gap-2 text-sm font-bold text-brand-900">
                            <Info class="h-4 w-4 text-brand-600" />
                            <span>Informasi & Ketentuan Pelayanan</span>
                        </div>
                        <ul class="space-y-2 text-xs leading-relaxed text-slate-700">
                            <li class="flex items-start gap-2">
                                <span class="font-bold text-brand-600">&bull;</span>
                                <span>Tiket berlaku khusus kunjungan pada hari pendaftaran diterbitkan.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="font-bold text-brand-600">&bull;</span>
                                <span>Setibanya di Puskesmas, lakukan <strong>Check-in</strong> di Loket agar nomor masuk daftar panggil dokter.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="font-bold text-brand-600">&bull;</span>
                                <span>Peserta BPJS Kesehatan harap membawa KTP/KK dan kartu BPJS aktif.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
