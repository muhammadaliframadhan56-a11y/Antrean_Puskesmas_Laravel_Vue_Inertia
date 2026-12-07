<script setup>
import { computed, onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ polis: Array });

const form = useForm({
    nama_pasien: '',
    nik: '',
    no_hp: '',
    poli_id: '',
    keluhan: '',
    jenis_pasien: 'bpjs', // 'bpjs' | 'umum'
    no_bpjs: '',
    kategori_usia: 'dewasa', // 'dewasa' | 'anak' | 'lansia'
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

// Estimasi jam periksa live preview
const estimasiPreview = computed(() => {
    if (!poliTerpilih.value) return '—';
    const menunggu = poliTerpilih.value.menunggu ?? 0;
    const menit = (menunggu + 1) * 10;
    const waktu = new Date(Date.now() + menit * 60000);
    return waktu.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
});
</script>

<template>
    <Head title="Pendaftaran Antrean Mandiri" />

    <div class="mx-auto max-w-6xl space-y-6">
        <!-- Breadcrumb & Title -->
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                <Link href="/" class="hover:text-brand-700">Beranda</Link>
                <span>/</span>
                <span class="text-slate-800 font-semibold">Pendaftaran Antrean</span>
            </nav>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Pendaftaran Antrean Pasien Mandiri</h1>
            <p class="text-sm text-slate-500">Daftarkan kunjungan poliklinik Anda untuk mendapatkan nomor antrean dan estimasi jam periksa dokter.</p>
        </div>

        <div class="grid gap-8 lg:grid-cols-12 items-start">
            <!-- Form Section -->
            <form class="card space-y-6 lg:col-span-7 shadow-sm" @submit.prevent="kirim">
                <!-- Bagian 1: Pilih Poliklinik -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <label class="label !mb-0 text-slate-800">1. Pilih Poliklinik Tujuan *</label>
                        <span class="text-xs text-slate-400">Pilih salah satu poliklinik aktif</span>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div
                            v-for="p in polis"
                            :key="p.id"
                            @click="form.poli_id = p.id"
                            class="group relative flex cursor-pointer flex-col justify-between rounded-2xl border p-4 transition-all"
                            :class="form.poli_id === p.id
                                ? 'border-brand-600 bg-brand-50/60 shadow-sm ring-2 ring-brand-500/20'
                                : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/50'"
                        >
                            <div class="flex items-center justify-between">
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-xl font-black text-sm"
                                    :class="form.poli_id === p.id ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700'"
                                >
                                    {{ p.kode }}
                                </span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-600">
                                    {{ p.ruangan ?? 'Lt. 1' }}
                                </span>
                            </div>

                            <div class="mt-3">
                                <h4 class="font-bold text-slate-900 text-sm group-hover:text-brand-700 transition">{{ p.nama }}</h4>
                                <div class="mt-2 flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Antrean menunggu:</span>
                                    <span class="font-bold" :class="p.menunggu > 3 ? 'text-amber-600' : 'text-emerald-700'">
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
                <div class="border-t border-slate-100 pt-6 space-y-4">
                    <label class="label !mb-0 text-slate-800">2. Jenis Pasien & Kategori</label>

                    <div class="grid grid-cols-2 gap-3">
                        <label
                            class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border p-3 text-xs font-bold transition"
                            :class="form.jenis_pasien === 'bpjs'
                                ? 'border-brand-600 bg-brand-50 text-brand-800 ring-2 ring-brand-500/20'
                                : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        >
                            <input type="radio" value="bpjs" v-model="form.jenis_pasien" class="sr-only" />
                            <span>🏥 Pasien BPJS / KIS</span>
                        </label>
                        <label
                            class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border p-3 text-xs font-bold transition"
                            :class="form.jenis_pasien === 'umum'
                                ? 'border-brand-600 bg-brand-50 text-brand-800 ring-2 ring-brand-500/20'
                                : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        >
                            <input type="radio" value="umum" v-model="form.jenis_pasien" class="sr-only" />
                            <span>💳 Pasien Umum / Mandiri</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <label
                            class="flex cursor-pointer items-center justify-center rounded-xl border p-2.5 text-xs font-semibold transition"
                            :class="form.kategori_usia === 'dewasa'
                                ? 'border-brand-600 bg-brand-50 text-brand-800 ring-1 ring-brand-500/30'
                                : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        >
                            <input type="radio" value="dewasa" v-model="form.kategori_usia" class="sr-only" />
                            <span>Dewasa</span>
                        </label>
                        <label
                            class="flex cursor-pointer items-center justify-center rounded-xl border p-2.5 text-xs font-semibold transition"
                            :class="form.kategori_usia === 'anak'
                                ? 'border-brand-600 bg-brand-50 text-brand-800 ring-1 ring-brand-500/30'
                                : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        >
                            <input type="radio" value="anak" v-model="form.kategori_usia" class="sr-only" />
                            <span>Anak-anak</span>
                        </label>
                        <label
                            class="flex cursor-pointer items-center justify-center rounded-xl border p-2.5 text-xs font-semibold transition"
                            :class="form.kategori_usia === 'lansia'
                                ? 'border-brand-600 bg-brand-50 text-brand-800 ring-1 ring-brand-500/30'
                                : 'border-slate-200 text-slate-600 hover:bg-slate-50'"
                        >
                            <input type="radio" value="lansia" v-model="form.kategori_usia" class="sr-only" />
                            <span>Lansia / Prioritas</span>
                        </label>
                    </div>
                </div>

                <!-- Bagian 3: Data Pasien -->
                <div class="border-t border-slate-100 pt-6 space-y-4">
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

                    <div v-if="form.jenis_pasien === 'bpjs'">
                        <label class="label" for="bpjs">Nomor Kartu BPJS / KIS (opsional)</label>
                        <input
                            id="bpjs"
                            v-model="form.no_bpjs"
                            class="input"
                            placeholder="Contoh: 0001234567890"
                        />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="nik">NIK KTP (16 Digit)</label>
                            <input
                                id="nik"
                                v-model="form.nik"
                                inputmode="numeric"
                                maxlength="16"
                                class="input"
                                placeholder="Contoh: 1802xxxxxxxxxxxx"
                            />
                            <p class="mt-1 text-[11px] text-slate-400">Opsional, memudahkan pencarian rekam medis.</p>
                            <p v-if="form.errors.nik" class="err">{{ form.errors.nik }}</p>
                        </div>
                        <div>
                            <label class="label" for="hp">Nomor HP / WhatsApp</label>
                            <input
                                id="hp"
                                v-model="form.no_hp"
                                inputmode="tel"
                                class="input"
                                placeholder="Contoh: 081234567890"
                            />
                            <p class="mt-1 text-[11px] text-slate-400">Untuk menerima notifikasi antrean.</p>
                            <p v-if="form.errors.no_hp" class="err">{{ form.errors.no_hp }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="label" for="keluhan">Keluhan Utama / Gejala Singkat (opsional)</label>
                        <textarea
                            id="keluhan"
                            v-model="form.keluhan"
                            rows="2"
                            class="input resize-none"
                            placeholder="Contoh: Demam, flu, batuk sejak 2 hari yang lalu"
                        ></textarea>
                        <p v-if="form.errors.keluhan" class="err">{{ form.errors.keluhan }}</p>
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="btn-primary w-full !py-3.5 text-base font-bold shadow-md hover:shadow-lg transition"
                        :disabled="form.processing || !form.poli_id"
                    >
                        <svg v-if="!form.processing" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                        <span v-if="form.processing">Sedang Memproses Tiket...</span>
                        <span v-else>Dapatkan Nomor Antrean Sekarang</span>
                    </button>
                    <p class="mt-2 text-center text-xs text-slate-400">
                        Dengan menekan tombol ini, data Anda akan diverifikasi dalam sistem antrean hari ini.
                    </p>
                </div>
            </form>

            <!-- Sidebar & Live Preview -->
            <div class="space-y-6 lg:col-span-5">
                <!-- Live Preview Ticket Card -->
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-md">
                    <div class="bg-gradient-to-r from-brand-700 to-emerald-800 p-5 text-white">
                        <div class="flex items-center justify-between text-xs text-emerald-200">
                            <span>PREVIEW TIKET ANDA</span>
                            <span class="rounded bg-white/20 px-2 py-0.5 text-[10px] font-bold">HARI INI</span>
                        </div>
                        <h3 class="mt-2 text-lg font-black">{{ poliTerpilih?.nama ?? 'Pilih Poliklinik' }}</h3>
                        <p class="text-xs text-emerald-100">{{ poliTerpilih?.ruangan ?? 'Ruang Pelayanan' }}</p>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 p-4 text-center">
                            <span class="text-xs uppercase font-bold tracking-wider text-slate-400">Nomor Antrean Anda</span>
                            <p class="my-1 text-5xl font-black text-brand-700 tracking-wider">
                                {{ poliTerpilih ? poliTerpilih.kode + '...' : '—' }}
                            </p>
                            <div class="flex items-center justify-center gap-1.5 mt-2">
                                <span class="inline-block rounded-full bg-amber-100 px-3 py-0.5 text-xs font-bold text-amber-800">
                                    Status: Menunggu
                                </span>
                                <span class="inline-block rounded-full bg-slate-200 px-2.5 py-0.5 text-[11px] font-bold uppercase text-slate-700">
                                    {{ form.jenis_pasien }}
                                </span>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs text-slate-600">
                            <div class="flex justify-between border-b border-slate-100 py-1.5">
                                <span>Pasien:</span>
                                <strong class="text-slate-800">{{ form.nama_pasien.trim() || '—' }}</strong>
                            </div>
                            <div class="flex justify-between border-b border-slate-100 py-1.5">
                                <span>Kategori:</span>
                                <strong class="text-slate-800 capitalize">{{ form.kategori_usia }}</strong>
                            </div>
                            <div class="flex justify-between border-b border-slate-100 py-1.5">
                                <span>Pasien Menunggu di Depan:</span>
                                <strong class="text-slate-800">{{ poliTerpilih?.menunggu ?? 0 }} orang</strong>
                            </div>
                            <div class="flex justify-between border-b border-slate-100 py-1.5">
                                <span>Perkiraan Jam Panggilan:</span>
                                <strong class="text-brand-700">{{ estimasiPreview }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Guidelines Card -->
                <div class="card space-y-3 bg-gradient-to-br from-brand-50 to-teal-50/50 border-brand-200">
                    <div class="flex items-center gap-2 text-brand-900 font-bold text-sm">
                        <svg class="h-4 w-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4m0-4h.01"/></svg>
                        Informasi & Ketentuan Pelayanan
                    </div>
                    <ul class="space-y-2 text-xs text-slate-700 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <span class="text-brand-600 font-bold">•</span>
                            <span>Tiket berlaku khusus kunjungan pada hari pendaftaran diterbitkan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-brand-600 font-bold">•</span>
                            <span>Mohon hadir di ruang tunggu poliklinik <strong>10–15 menit</strong> sebelum estimasi jam panggilan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-brand-600 font-bold">•</span>
                            <span>Bagi peserta BPJS Kesehatan, harap membawa KTP/KK dan kartu BPJS aktif.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-brand-600 font-bold">•</span>
                            <span>Jika nomor terlewat, jangan khawatir. Petugas dapat memanggil ulang melalui sistem.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>
