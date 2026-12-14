<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, usePage, usePoll } from '@inertiajs/vue3';
import {
    Activity,
    ArrowRight,
    ChevronDown,
    ClipboardEdit,
    Clock,
    HelpCircle,
    MapPin,
    Plus,
    Search,
    ShieldCheck,
    Stethoscope,
    Ticket,
    Volume2,
} from 'lucide-vue-next';

const props = defineProps({ papan: Array });
usePoll(5000, { only: ['papan'] });

const page = usePage();
const pengaturan = computed(() => page.props.pengaturan || {});

const cariInput = ref('');
const faqAktif = ref(0);

const cari = () => {
    if (!cariInput.value.trim()) return;
    router.get('/cek-tiket', { q: cariInput.value.trim() });
};

const ringkasHariIni = computed(() => {
    const list = props.papan || [];
    return {
        poli: list.length,
        menunggu: list.reduce((acc, p) => acc + (p.menunggu || 0), 0),
        selesai: list.reduce((acc, p) => acc + (p.selesai || 0), 0),
    };
});

const jamPelayanan = computed(() => {
    const buka = pengaturan.value.jam_buka || '07:30';
    const tutup = pengaturan.value.jam_tutup || '14:00';
    return `${buka} – ${tutup} WIB`;
});

const inisialNakes = (nama) => {
    if (!nama) return 'TM';
    const bersih = nama.replace(/^(drg\.|dr\.|bd\.|ns\.)\s*/i, '').trim();
    return bersih
        .split(' ')
        .slice(0, 2)
        .map((w) => w[0]?.toUpperCase())
        .join('') || 'TM';
};

const langkah = [
    {
        no: '01',
        judul: 'Pilih Poliklinik & Isi Data',
        deskripsi: 'Daftar mandiri dari HP Anda atau minta bantuan petugas di meja resepsionis loket.',
        tag: 'Mudah & Cepat',
        icon: ClipboardEdit,
    },
    {
        no: '02',
        judul: 'Check-in & Terima Estimasi',
        deskripsi: 'Tiba di Puskesmas, verifikasi kedatangan di loket, lalu pantau estimasi jam periksa.',
        tag: 'Teratur',
        icon: Ticket,
    },
    {
        no: '03',
        judul: 'Pantau Antrean Real-Time',
        deskripsi: 'Nomor antrean diperbarui otomatis di layar HP Anda tanpa perlu refresh halaman.',
        tag: 'Live Update',
        icon: Activity,
    },
    {
        no: '04',
        judul: 'Panggilan Suara Otomatis',
        deskripsi: 'Layar ruang tunggu memanggil nomor dan mengarahkan Anda ke ruangan poliklinik.',
        tag: 'Audio Suara',
        icon: Volume2,
    },
];

const faqs = [
    {
        q: 'Apakah saya bisa mendaftar antrean untuk hari besok?',
        a: 'Untuk menjaga akurasi antrean harian dan kepastian kehadiran, nomor antrean dibuka dan berlaku khusus pada hari pelayanan bersangkutan.',
    },
    {
        q: 'Apa yang harus dilakukan setibanya di Puskesmas setelah daftar online?',
        a: 'Silakan tunjukkan QR Code atau kode tiket Anda ke Petugas Loket untuk verifikasi kedatangan (Check-in) agar nomor Anda masuk ke daftar panggilan dokter.',
    },
    {
        q: 'Apa yang harus dilakukan jika nomor antrean saya terlewat?',
        a: 'Jika nomor Anda sempat terlewat saat dipanggil, nomor Anda masuk ke daftar "Terlewat" dan dokter/nakes dapat memanggil Anda kembali setelah melapor ke petugas.',
    },
    {
        q: 'Apakah pasien BPJS Kesehatan tetap harus membawa berkas?',
        a: 'Pasien BPJS diimbau membawa KTP/KK asli dan kartu BPJS aktif (atau aplikasi Mobile JKN) untuk verifikasi kepesertaan saat pemeriksaan.',
    },
];
</script>

<template>
    <div>
        <Head title="Beranda Antrean Puskesmas" />

        <div class="space-y-12">
            <!-- Hero Section -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-950 via-brand-800 to-emerald-700 px-6 py-10 text-white shadow-2xl shadow-brand-950/15 sm:px-12 sm:py-14">
                <div class="bg-grid-pattern pointer-events-none absolute inset-0 opacity-40"></div>
                <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-teal-300/15 blur-3xl"></div>

                <div class="relative z-10 grid gap-8 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/30 bg-emerald-950/45 px-3.5 py-1.5 text-xs font-semibold text-emerald-100 backdrop-blur-md">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                            </span>
                            <span>{{ pengaturan.subjudul || 'Pelayanan Antrean Cerdas & Terintegrasi' }}</span>
                        </div>

                        <h1 class="mt-5 text-3xl font-extrabold leading-[1.15] tracking-tight sm:text-5xl">
                            Antre dari mana saja,
                            <span class="mt-1 block bg-gradient-to-r from-emerald-200 via-teal-100 to-white bg-clip-text text-transparent">
                                dipanggil tepat waktu.
                            </span>
                        </h1>

                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-emerald-100/90 sm:text-base">
                            Ambil tiket antrean {{ pengaturan.nama_puskesmas || 'Puskesmas Bandar Jaya Barat' }} langsung dari HP Anda, pantau nomor yang sedang dipanggil secara real-time, dan hemat waktu tunggu Anda.
                        </p>

                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            <Link
                                href="/ambil-antrean"
                                class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3.5 text-sm font-bold text-brand-900 shadow-lg transition hover:bg-emerald-50 active:scale-[0.98]"
                            >
                                <Plus class="h-4 w-4 text-brand-600" />
                                <span>Ambil Nomor Antrean</span>
                            </Link>
                            <a
                                href="#papan-antrean"
                                class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3.5 text-sm font-semibold text-white backdrop-blur-md transition hover:bg-white/20"
                            >
                                <Activity class="h-4 w-4 text-emerald-300" />
                                <span>Lihat Papan Antrean</span>
                            </a>
                        </div>

                        <!-- Glass Summary Pills -->
                        <div class="mt-8 grid max-w-lg grid-cols-3 gap-3">
                            <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur-sm">
                                <span class="block text-[11px] font-medium text-emerald-200/85">Poli Aktif</span>
                                <span class="mt-0.5 block text-2xl font-black tabular-nums text-white">{{ ringkasHariIni.poli }}</span>
                            </div>
                            <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur-sm">
                                <span class="block text-[11px] font-medium text-emerald-200/85">Menunggu</span>
                                <span class="mt-0.5 block text-2xl font-black tabular-nums text-amber-300">{{ ringkasHariIni.menunggu }}</span>
                            </div>
                            <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur-sm">
                                <span class="block text-[11px] font-medium text-emerald-200/85">Selesai</span>
                                <span class="mt-0.5 block text-2xl font-black tabular-nums text-emerald-200">{{ ringkasHariIni.selesai }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Check Ticket Box -->
                    <div class="lg:col-span-5">
                        <div class="rounded-3xl border border-white/20 bg-white/12 p-6 shadow-2xl ring-1 ring-white/10 backdrop-blur-xl">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-400/20 text-emerald-200 ring-1 ring-emerald-300/30">
                                    <Search class="h-5 w-5" />
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-white">Sudah Punya Tiket?</h2>
                                    <p class="text-xs text-emerald-100/85">Cek posisi & status antrean Anda hari ini</p>
                                </div>
                            </div>

                            <form @submit.prevent="cari" class="mt-5 space-y-3">
                                <input
                                    v-model="cariInput"
                                    type="text"
                                    placeholder="Masukkan NIK (16 digit) / No. HP / Token"
                                    class="w-full rounded-xl border border-white/25 bg-white/15 px-4 py-3 text-sm text-white placeholder-emerald-100/65 transition focus:border-white focus:bg-white/25 focus:outline-none focus:ring-2 focus:ring-white/30"
                                />
                                <button
                                    type="submit"
                                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-400 to-teal-400 py-3 text-sm font-extrabold text-brand-950 shadow-md transition hover:from-emerald-300 hover:to-teal-300 active:scale-[0.98]"
                                >
                                    <Search class="h-4 w-4" />
                                    <span>Cari Status Tiket</span>
                                </button>
                            </form>

                            <div class="mt-4 flex items-center justify-between border-t border-white/15 pt-3.5 text-[11px] text-emerald-100/85">
                                <span class="inline-flex items-center gap-1.5">
                                    <ShieldCheck class="h-3.5 w-3.5 text-emerald-300" />
                                    Privasi data terjaga
                                </span>
                                <span>Pasien BPJS & Umum</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Live Papan Antrean Section -->
            <section id="papan-antrean" class="scroll-mt-24 space-y-6">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h2 class="text-2xl font-black tracking-tight text-slate-900">Papan Antrean Poliklinik</h2>
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">Hari Ini</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">Pantau nomor yang sedang dipanggil di masing-masing ruang pelayanan secara langsung.</p>
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-slate-200/90 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-600 shadow-2xs">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                        <span>Pembaruan otomatis tiap 5 detik</span>
                    </div>
                </div>

                <div v-if="!papan.length" class="card py-12 text-center text-slate-400">
                    <p class="font-semibold">Belum ada poliklinik aktif untuk hari ini.</p>
                </div>

                <div v-else class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="p in papan"
                        :key="p.id"
                        class="card card-hover relative flex flex-col justify-between overflow-hidden !pt-0"
                        :class="p.sekarang ? 'border-brand-400/80 bg-gradient-to-b from-white via-white to-emerald-50/40 ring-3 ring-brand-500/10' : ''"
                    >
                        <!-- Top Accent Strip -->
                        <div
                            class="-mx-6 mb-5 h-1.5"
                            :class="p.sekarang ? 'bg-gradient-to-r from-brand-500 via-emerald-400 to-teal-500' : 'bg-slate-200/80'"
                        ></div>

                        <div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-sm font-black"
                                    :class="p.sekarang ? 'bg-brand-600 text-white shadow-sm shadow-brand-600/25' : 'bg-brand-50 text-brand-700 ring-1 ring-brand-200/70'"
                                >
                                    {{ p.kode }}
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                                    <MapPin class="h-3 w-3 text-slate-400" />
                                    {{ p.ruangan ?? 'Lantai 1' }}
                                </span>
                            </div>

                            <h3 class="mt-3.5 text-lg font-extrabold text-slate-900">{{ p.nama }}</h3>

                            <div
                                class="mt-4 rounded-2xl border p-4 text-center transition"
                                :class="p.sekarang ? 'border-brand-200 bg-brand-50/75 shadow-inner' : 'border-slate-100 bg-slate-50/80'"
                            >
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Sedang Dipanggil</span>
                                <div class="mt-1 flex items-center justify-center">
                                    <span
                                        class="text-4xl font-black tracking-tight tabular-nums"
                                        :class="p.sekarang ? 'text-brand-700' : 'text-slate-300'"
                                    >
                                        {{ p.sekarang ?? '—' }}
                                    </span>
                                </div>
                                <span v-if="p.sekarang" class="mt-1.5 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[11px] font-bold text-brand-700 shadow-2xs">
                                    <span class="h-1.5 w-1.5 animate-ping rounded-full bg-brand-500"></span>
                                    Menuju Ruang Periksa
                                </span>
                                <span v-else class="mt-1 inline-block text-[11px] text-slate-400">Belum ada panggilan</span>
                            </div>
                        </div>

                        <div class="mt-5 border-t border-slate-100 pt-3.5">
                            <div class="grid grid-cols-2 gap-2 text-center text-xs">
                                <div class="rounded-xl border border-amber-100 bg-amber-50/80 p-2 text-amber-900">
                                    <span class="block text-[10px] font-semibold uppercase text-amber-700">Menunggu</span>
                                    <span class="text-base font-extrabold tabular-nums">{{ p.menunggu }}</span>
                                </div>
                                <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-2 text-slate-800">
                                    <span class="block text-[10px] font-semibold uppercase text-slate-500">Selesai</span>
                                    <span class="text-base font-extrabold tabular-nums">{{ p.selesai }}</span>
                                </div>
                            </div>

                            <Link
                                :href="`/ambil-antrean?poli=${p.id}`"
                                class="mt-3 flex w-full items-center justify-center gap-1.5 rounded-xl bg-brand-50 py-2.5 text-xs font-bold text-brand-700 transition hover:bg-brand-600 hover:text-white"
                            >
                                <span>Daftar di Poli Ini</span>
                                <ArrowRight class="h-3.5 w-3.5" />
                            </Link>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Poliklinik & Tenaga Medis (Dinamis) -->
            <section v-if="papan.length" class="card !rounded-3xl p-6 sm:p-10">
                <div class="mx-auto mb-8 max-w-2xl text-center">
                    <span class="rounded-full bg-brand-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-800">
                        Pelayanan Medis
                    </span>
                    <h2 class="mt-2.5 text-2xl font-black text-slate-900 sm:text-3xl">Poliklinik & Tenaga Medis Bertugas</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Daftar poliklinik aktif beserta dokter dan tenaga medis yang melayani hari ini.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="p in papan"
                        :key="`jadwal-${p.id}`"
                        class="flex flex-col justify-between rounded-2xl border border-slate-200/70 bg-slate-50/70 p-5 transition hover:border-brand-200 hover:bg-white hover:shadow-md"
                    >
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-800">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                    Aktif Melayani
                                </span>
                                <span class="text-xs font-semibold text-slate-400">{{ p.ruangan ?? 'Ruang 1' }}</span>
                            </div>

                            <h3 class="mt-3.5 text-base font-extrabold text-slate-900">{{ p.nama }}</h3>

                            <div class="mt-3 flex items-center gap-2.5 rounded-xl border border-slate-200/70 bg-white p-2.5">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-100 text-[11px] font-black text-brand-800">
                                    {{ inisialNakes(p.nakes?.[0]) }}
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-[10px] font-semibold uppercase text-slate-400">Tenaga Medis</span>
                                    <p class="truncate text-xs font-bold text-slate-800">
                                        {{ p.nakes?.length ? p.nakes.join(', ') : 'Tim Medis Puskesmas' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-200/70 pt-3 text-[11px] text-slate-500">
                            <span class="flex items-center gap-1">
                                <Clock class="h-3.5 w-3.5 text-brand-600" />
                                Jam Layanan
                            </span>
                            <strong class="tabular-nums text-slate-800">{{ jamPelayanan }}</strong>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Alur Pelayanan (4 Langkah) -->
            <section class="card !rounded-3xl p-6 sm:p-10">
                <div class="mx-auto mb-10 max-w-2xl text-center">
                    <span class="rounded-full bg-brand-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-800">
                        Alur Pelayanan
                    </span>
                    <h2 class="mt-2.5 text-2xl font-black text-slate-900 sm:text-3xl">4 Langkah Mudah Berobat</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Alur pelayanan terstruktur untuk kenyamanan pasien dan ketertiban ruang tunggu.</p>
                </div>

                <div class="relative grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="l in langkah"
                        :key="l.no"
                        class="group relative rounded-2xl border border-slate-200/70 bg-slate-50/70 p-5 transition hover:border-brand-200 hover:bg-white hover:shadow-md"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-100 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white group-hover:shadow-sm">
                                <component :is="l.icon" class="h-5 w-5" />
                            </div>
                            <span class="text-2xl font-black tabular-nums text-slate-200 transition group-hover:text-brand-200">{{ l.no }}</span>
                        </div>
                        <span class="mt-4 inline-block rounded-md bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-700">
                            {{ l.tag }}
                        </span>
                        <h3 class="mt-2 text-base font-bold text-slate-900">{{ l.judul }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ l.deskripsi }}</p>
                    </div>
                </div>
            </section>

            <!-- FAQ Accordion Section -->
            <section class="mx-auto max-w-3xl space-y-4">
                <div class="mb-6 text-center">
                    <span class="rounded-full bg-slate-200/80 px-3 py-1 text-xs font-bold uppercase tracking-wider text-slate-700">
                        Bantuan
                    </span>
                    <h2 class="mt-2.5 text-2xl font-black text-slate-900">Pertanyaan Umum (FAQ)</h2>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="(f, i) in faqs"
                        :key="i"
                        class="overflow-hidden rounded-2xl border bg-white shadow-2xs transition"
                        :class="faqAktif === i ? 'border-brand-300 ring-2 ring-brand-500/10' : 'border-slate-200/80'"
                    >
                        <button
                            type="button"
                            @click="faqAktif = faqAktif === i ? null : i"
                            class="flex w-full cursor-pointer items-center justify-between gap-4 p-5 text-left"
                        >
                            <span class="flex items-center gap-3 text-sm font-bold text-slate-900">
                                <span
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl transition"
                                    :class="faqAktif === i ? 'bg-brand-600 text-white' : 'bg-brand-50 text-brand-700'"
                                >
                                    <HelpCircle class="h-4 w-4" />
                                </span>
                                {{ f.q }}
                            </span>
                            <ChevronDown
                                class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200"
                                :class="faqAktif === i ? 'rotate-180 text-brand-600' : ''"
                            />
                        </button>
                        <div v-if="faqAktif === i" class="border-t border-slate-100 bg-slate-50/60 px-5 py-4 pl-16 text-xs leading-relaxed text-slate-600">
                            {{ f.a }}
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
