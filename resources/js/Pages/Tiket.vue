<script setup>
import { computed, onMounted, ref } from 'vue';
import { Head, Link, router, usePage, usePoll } from '@inertiajs/vue3';
import QRCode from 'qrcode';
import {
    AlertTriangle,
    ArrowLeft,
    Check,
    Copy,
    HeartPulse,
    MessageCircle,
    Printer,
    XCircle,
} from 'lucide-vue-next';
import Modal from '../Components/Modal.vue';
import StatusBadge from '../Components/StatusBadge.vue';

const props = defineProps({ tiket: Object });
usePoll(4000, { only: ['tiket'] });

const page = usePage();
const pengaturan = computed(() => page.props.pengaturan || {});

const copasTersalin = ref(false);
const qrCodeUrl = ref('');
const modalBatal = ref(false);
const sedangBatal = ref(false);

onMounted(async () => {
    try {
        qrCodeUrl.value = await QRCode.toDataURL(window.location.href, {
            width: 180,
            margin: 1,
            color: { dark: '#0f172a', light: '#ffffff' },
        });
    } catch (e) {
        // Fallback jika QR gagal dibuat
    }
});

const cetak = () => window.print();

const salinTautan = async () => {
    try {
        await navigator.clipboard.writeText(window.location.href);
        copasTersalin.value = true;
        setTimeout(() => { copasTersalin.value = false; }, 2500);
    } catch (e) {
        // Fallback clipboard
    }
};

const batalkanAntrean = () => {
    sedangBatal.value = true;
    router.post(`/tiket/${props.tiket.token}/batal`, {}, {
        preserveScroll: true,
        onFinish: () => {
            sedangBatal.value = false;
            modalBatal.value = false;
        },
    });
};

const waUrl = computed(() => {
    const t = props.tiket;
    const pesanWA = `Halo, ini tiket antrean Puskesmas atas nama *${t.nama_pasien}*:\n` +
        `• Nomor Antrean: *${t.kode}*\n` +
        `• Poliklinik: *${t.poli.nama}* (${t.poli.ruangan ?? 'Ruang 1'})\n` +
        `• Tanggal: ${t.tanggal}\n` +
        `• Pantau status antrean secara langsung di link ini:\n${window.location.href}`;
    return `https://api.whatsapp.com/send?text=${encodeURIComponent(pesanWA)}`;
});

const langkah = computed(() => {
    const s = props.tiket.status;
    return [
        { label: 'Terdaftar', done: true, current: false },
        { label: 'Check-in', done: props.tiket.sudah_checkin || ['dipanggil', 'selesai'].includes(s), current: s === 'menunggu' && !props.tiket.sudah_checkin },
        { label: 'Dipanggil', done: s === 'selesai', current: s === 'dipanggil' || (s === 'menunggu' && props.tiket.sudah_checkin) },
        { label: 'Selesai', done: s === 'selesai', current: s === 'selesai' },
    ];
});

const pesan = computed(() => {
    const t = props.tiket;
    switch (t.status) {
        case 'menunggu':
            if (!t.sudah_checkin) {
                return 'Pendaftaran online berhasil! Setibanya di Puskesmas, tunjukkan QR/kode tiket ini kepada Petugas Loket untuk verifikasi kedatangan (Check-in).';
            }
            return t.di_depan === 0
                ? 'Giliran Anda berikutnya! Mohon segera bersiap di depan ' + (t.poli.ruangan ?? t.poli.nama) + '.'
                : `Ada ${t.di_depan} pasien di depan Anda. Anda dapat menunggu dengan nyaman di ruang tunggu.`;
        case 'dipanggil':
            return 'NOMOR ANDA SEDANG DIPANGGIL! Segera masuk ke ruang periksa ' + (t.poli.ruangan ?? t.poli.nama) + '.';
        case 'selesai':
            return 'Pemeriksaan Anda telah selesai. Terima kasih telah tertib menunggu, semoga lekas sehat kembali.';
        case 'dilewati':
            return 'Nomor Anda sempat terlewat karena belum hadir. Segera temui petugas agar dapat dipanggil kembali.';
        default:
            return 'Antrean ini telah dibatalkan.';
    }
});
</script>

<template>
    <div>
        <Head :title="'Tiket Antrean ' + tiket.kode" />

        <div class="mx-auto max-w-lg space-y-5">
            <!-- Floating Navigation Header -->
            <div class="no-print flex items-center justify-between text-xs text-slate-500">
                <Link href="/" class="inline-flex items-center gap-1.5 font-semibold transition hover:text-brand-700">
                    <ArrowLeft class="h-4 w-4" />
                    <span>Kembali ke Beranda</span>
                </Link>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/80 bg-emerald-50 px-3 py-1 font-semibold text-emerald-700">
                    <span class="h-2 w-2 animate-ping rounded-full bg-emerald-500"></span>
                    Live Update Aktif
                </span>
            </div>

            <!-- Medical Boarding Pass Card -->
            <div
                class="print-ticket-container relative overflow-hidden rounded-3xl border bg-white shadow-2xl shadow-slate-900/10 transition-all"
                :class="tiket.status === 'dipanggil' ? 'border-emerald-400 ring-4 ring-emerald-500/20' : 'border-slate-200/90'"
            >
                <!-- Header Ticket -->
                <div
                    class="print-ticket-header relative overflow-hidden p-6 text-center text-white transition-colors"
                    :class="tiket.status === 'dipanggil'
                        ? 'bg-gradient-to-br from-emerald-600 via-brand-700 to-teal-800'
                        : 'bg-gradient-to-br from-brand-800 via-brand-900 to-slate-900'"
                >
                    <div class="bg-grid-pattern pointer-events-none absolute inset-0 opacity-30"></div>
                    <div class="pointer-events-none absolute left-1/2 top-1/2 h-40 w-40 -translate-x-1/2 -translate-y-1/2 rounded-full bg-emerald-400/20 blur-2xl"></div>

                    <div class="relative z-10">
                        <div class="flex items-center justify-center gap-2">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/15">
                                <HeartPulse class="h-3.5 w-3.5 text-emerald-200" />
                            </span>
                            <span class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-200">
                                {{ pengaturan.nama_puskesmas || 'UPTD PUSKESMAS BANDAR JAYA BARAT' }}
                            </span>
                        </div>

                        <h1 class="mt-2.5 text-base font-extrabold text-white">{{ tiket.poli.nama }}</h1>
                        <p class="text-xs text-emerald-200/90">{{ tiket.poli.ruangan ?? 'Ruang Pelayanan' }}</p>

                        <div class="my-4">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-200/80">Nomor Antrean Anda</span>
                            <p class="mt-1 text-6xl font-black tracking-wider tabular-nums text-white drop-shadow-sm sm:text-7xl">
                                {{ tiket.kode }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-center gap-2">
                            <StatusBadge :status="tiket.status" size="lg" />
                            <span
                                class="rounded-full border px-3 py-1 text-xs font-bold text-white"
                                :class="tiket.jenis_pasien === 'bpjs'
                                    ? 'border-emerald-400/40 bg-emerald-500/25'
                                    : 'border-white/20 bg-white/15'"
                            >
                                {{ tiket.jenis_pasien === 'bpjs' ? 'BPJS / KIS' : 'UMUM' }}
                            </span>
                            <span
                                v-if="tiket.kategori_usia === 'lansia'"
                                class="rounded-full border border-amber-300/50 bg-amber-400/25 px-3 py-1 text-xs font-bold text-amber-100"
                            >
                                Prioritas Lansia
                            </span>
                            <span
                                v-if="tiket.status === 'menunggu'"
                                class="rounded-full border px-3 py-1 text-xs font-bold"
                                :class="tiket.sudah_checkin
                                    ? 'border-emerald-300/40 bg-emerald-400/20 text-emerald-100'
                                    : 'border-amber-300/50 bg-amber-400/25 text-amber-100'"
                            >
                                {{ tiket.sudah_checkin ? 'Sudah Check-in' : 'Belum Check-in' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Perforated Divider -->
                <div class="relative flex items-center justify-center border-t border-dashed border-slate-300 bg-white py-1">
                    <div class="absolute -left-3 h-6 w-6 rounded-full border-r border-slate-200 bg-slate-50 shadow-inner"></div>
                    <div class="absolute -right-3 h-6 w-6 rounded-full border-l border-slate-200 bg-slate-50 shadow-inner"></div>
                </div>

                <!-- Ticket Body -->
                <div class="space-y-5 p-6">
                    <!-- Status Message Banner -->
                    <div
                        class="rounded-2xl border p-4 text-center text-xs font-semibold leading-relaxed"
                        :class="tiket.status === 'dipanggil'
                            ? 'border-emerald-300 bg-emerald-50 text-emerald-900 ring-2 ring-emerald-500/15'
                            : tiket.status === 'menunggu' && !tiket.sudah_checkin
                            ? 'border-amber-200 bg-amber-50/80 text-amber-900'
                            : tiket.status === 'dilewati'
                            ? 'border-orange-200 bg-orange-50 text-orange-900'
                            : 'border-slate-200 bg-slate-50 text-slate-700'"
                    >
                        {{ pesan }}
                    </div>

                    <!-- Progress Stepper -->
                    <div class="no-print pt-1">
                        <div class="grid grid-cols-4 gap-2 text-center">
                            <div v-for="(l, i) in langkah" :key="i" class="flex flex-col items-center gap-1.5">
                                <div class="flex w-full items-center gap-1">
                                    <div
                                        class="h-1.5 flex-1 rounded-full transition-all"
                                        :class="l.done || l.current ? 'bg-brand-500' : 'bg-slate-200'"
                                    ></div>
                                    <span
                                        class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[10px] font-bold transition"
                                        :class="l.done
                                            ? 'bg-brand-600 text-white'
                                            : l.current
                                            ? 'border-2 border-brand-600 bg-brand-50 text-brand-700 ring-2 ring-brand-500/20'
                                            : 'bg-slate-200 text-slate-400'"
                                    >
                                        <Check v-if="l.done" class="h-3 w-3" />
                                        <span v-else>{{ i + 1 }}</span>
                                    </span>
                                    <div
                                        class="h-1.5 flex-1 rounded-full transition-all"
                                        :class="l.done ? 'bg-brand-500' : 'bg-slate-200'"
                                    ></div>
                                </div>
                                <span
                                    class="block truncate text-[10px] font-bold"
                                    :class="l.current ? 'text-brand-700' : l.done ? 'text-slate-700' : 'text-slate-400'"
                                >
                                    {{ l.label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <dl class="grid grid-cols-2 gap-x-4 gap-y-3 rounded-2xl border border-slate-100 bg-slate-50/80 p-4 text-xs">
                        <div>
                            <dt class="text-[10px] font-semibold uppercase text-slate-400">Nama Pasien</dt>
                            <dd class="mt-0.5 truncate font-bold text-slate-900">{{ tiket.nama_pasien }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-semibold uppercase text-slate-400">Tanggal Kunjungan</dt>
                            <dd class="mt-0.5 font-bold text-slate-900">{{ tiket.tanggal }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-semibold uppercase text-slate-400">Jam Mendaftar</dt>
                            <dd class="mt-0.5 font-bold tabular-nums text-slate-900">{{ tiket.jam_daftar }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-semibold uppercase text-slate-400">Ruangan Periksa</dt>
                            <dd class="mt-0.5 font-bold text-slate-900">{{ tiket.poli.ruangan ?? 'Ruang 1' }}</dd>
                        </div>
                        <div class="border-t border-slate-200/70 pt-2.5">
                            <dt class="text-[10px] font-semibold uppercase text-slate-400">Sedang Dipanggil</dt>
                            <dd class="mt-0.5 text-sm font-black tabular-nums text-brand-700">{{ tiket.sedang_dipanggil ?? 'Belum ada' }}</dd>
                        </div>
                        <div class="border-t border-slate-200/70 pt-2.5">
                            <dt class="text-[10px] font-semibold uppercase text-slate-400">Estimasi Pelayanan</dt>
                            <dd class="mt-0.5 text-sm font-black tabular-nums text-brand-700">
                                {{ tiket.estimasi ? '± ' + tiket.estimasi + ' WIB' : '—' }}
                            </dd>
                        </div>
                    </dl>

                    <!-- Scannable QR Code -->
                    <div class="flex flex-col items-center justify-center pt-1 text-center">
                        <div class="rounded-2xl border border-slate-200/90 bg-white p-2 shadow-xs">
                            <img
                                v-if="qrCodeUrl"
                                :src="qrCodeUrl"
                                alt="QR Code Tiket"
                                class="h-28 w-28 rounded-lg"
                            />
                        </div>
                        <span class="mt-2.5 text-[11px] font-medium text-slate-500">
                            Pindai kode QR di loket untuk check-in & pantau status langsung
                        </span>
                        <span class="mt-0.5 font-mono text-[9px] tracking-widest text-slate-400">
                            {{ tiket.token }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="no-print space-y-2.5">
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" @click="cetak" class="btn-primary !py-3 font-bold">
                        <Printer class="h-4 w-4" />
                        <span>Cetak Tiket</span>
                    </button>
                    <a
                        :href="waUrl"
                        target="_blank"
                        class="btn-outline !py-3 font-bold border-emerald-300 text-emerald-700 hover:bg-emerald-50"
                    >
                        <MessageCircle class="h-4 w-4 text-emerald-600" />
                        <span>Kirim WhatsApp</span>
                    </a>
                </div>

                <button
                    type="button"
                    @click="salinTautan"
                    class="btn-outline w-full !py-2.5 text-xs font-semibold text-slate-600"
                >
                    <Check v-if="copasTersalin" class="h-3.5 w-3.5 text-emerald-600" />
                    <Copy v-else class="h-3.5 w-3.5 text-slate-400" />
                    <span>{{ copasTersalin ? 'Tautan Tiket Berhasil Disalin!' : 'Salin Tautan Tiket' }}</span>
                </button>

                <button
                    v-if="tiket.bisa_dibatalkan"
                    type="button"
                    @click="modalBatal = true"
                    class="btn-outline w-full !py-2.5 border-rose-200 text-xs font-semibold text-rose-600 hover:border-rose-300 hover:bg-rose-50"
                >
                    <XCircle class="h-3.5 w-3.5" />
                    <span>Batalkan Antrean Saya</span>
                </button>
            </div>
        </div>

        <!-- Modal Konfirmasi Pembatalan Mandiri -->
        <Modal :show="modalBatal" max-width="sm" @close="modalBatal = false">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                    <AlertTriangle class="h-6 w-6" />
                </div>
                <h3 class="mt-3 text-base font-bold text-slate-900">Batalkan Antrean {{ tiket.kode }}?</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Jika dibatalkan, nomor antrean Anda tidak akan dipanggil dan Anda harus mendaftar ulang bila ingin berobat hari ini.
                </p>
            </div>
            <div class="mt-5 flex gap-2">
                <button type="button" class="btn-outline flex-1" @click="modalBatal = false">Tidak</button>
                <button type="button" class="btn-danger flex-1" :disabled="sedangBatal" @click="batalkanAntrean">
                    {{ sedangBatal ? 'Membatalkan...' : 'Ya, Batalkan' }}
                </button>
            </div>
        </Modal>
    </div>
</template>
