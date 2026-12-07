<script setup>
import { computed, onMounted, ref } from 'vue';
import { Head, Link, usePage, usePoll } from '@inertiajs/vue3';
import QRCode from 'qrcode';
import StatusBadge from '../Components/StatusBadge.vue';

const props = defineProps({ tiket: Object });
usePoll(4000, { only: ['tiket'] });

const page = usePage();
const pengaturan = computed(() => page.props.pengaturan || {});

const copasTersalin = ref(false);
const qrCodeUrl = ref('');

onMounted(async () => {
    try {
        qrCodeUrl.value = await QRCode.toDataURL(window.location.href, {
            width: 180,
            margin: 1,
            color: { dark: '#0f172a', light: '#ffffff' },
        });
    } catch (e) {
        // Fallback
    }
});

const cetak = () => window.print();

const salinTautan = async () => {
    try {
        await navigator.clipboard.writeText(window.location.href);
        copasTersalin.value = true;
        setTimeout(() => { copasTersalin.value = false; }, 2500);
    } catch (e) {
        // Fallback
    }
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
        { label: 'Terdaftar', done: true, current: s === 'menunggu' && props.tiket.di_depan > 0 },
        { label: 'Menunggu', done: ['dipanggil', 'selesai'].includes(s), current: s === 'menunggu' },
        { label: 'Dipanggil', done: s === 'selesai', current: s === 'dipanggil' },
        { label: 'Selesai', done: s === 'selesai', current: s === 'selesai' },
    ];
});

const pesan = computed(() => {
    const t = props.tiket;
    switch (t.status) {
        case 'menunggu':
            return t.di_depan === 0
                ? 'Giliran Anda adalah yang berikutnya! Mohon segera bersiap di depan ' + (t.poli.ruangan ?? t.poli.nama) + '.'
                : `Ada ${t.di_depan} pasien di depan Anda. Anda dapat menunggu dengan tenang di ruang tunggu.`;
        case 'dipanggil':
            return 'NOMOR ANDA SEDANG DIPANGGIL! Segera masuk ke ruang periksa ' + (t.poli.ruangan ?? t.poli.nama) + '.';
        case 'selesai':
            return 'Pemeriksaan Anda telah selesai. Terima kasih telah tertib menunggu, semoga lekas sehat kembali!';
        case 'dilewati':
            return 'Nomor Anda sempat terlewat karena belum hadir. Segera temui perawat/petugas agar dapat dipanggil kembali.';
        default:
            return 'Antrean ini telah dibatalkan.';
    }
});
</script>

<template>
    <Head :title="'Tiket Antrean ' + tiket.kode" />

    <div class="mx-auto max-w-lg space-y-6">
        <!-- Floating Navigation Header -->
        <div class="no-print flex items-center justify-between text-xs text-slate-500">
            <Link href="/" class="inline-flex items-center gap-1 hover:text-brand-700 font-semibold transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Beranda
            </Link>
            <span class="flex items-center gap-1.5 text-emerald-600 font-semibold">
                <span class="h-2 w-2 animate-ping rounded-full bg-emerald-500"></span>
                Status Terhubung Live
            </span>
        </div>

        <!-- The Medical Boarding Pass Ticket Card -->
        <div class="print-ticket-container relative overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl transition-all">
            <!-- Header Ticket -->
            <div
                class="p-6 text-center text-white transition-colors"
                :class="tiket.status === 'dipanggil'
                    ? 'bg-gradient-to-br from-emerald-600 via-brand-700 to-teal-800 animate-pulse'
                    : 'bg-gradient-to-br from-brand-800 via-brand-900 to-slate-900'"
            >
                <div class="flex items-center justify-center gap-2">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/20 text-xs font-black">+</span>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-200">
                        {{ pengaturan.nama_puskesmas || 'UPTD PUSKESMAS BANDAR JAYA BARAT' }}
                    </span>
                </div>
                <h2 class="mt-2 text-base font-extrabold text-white">{{ tiket.poli.nama }}</h2>
                <p class="text-xs text-emerald-200">{{ tiket.poli.ruangan ?? 'Ruang Pelayanan' }}</p>

                <!-- Giant Number Display -->
                <div class="my-4">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-200/80">Nomor Antrean Anda</span>
                    <p class="text-6xl font-black tracking-wider text-white drop-shadow-md sm:text-7xl">
                        {{ tiket.kode }}
                    </p>
                </div>

                <div class="flex justify-center gap-2 items-center">
                    <StatusBadge :status="tiket.status" size="lg" />
                    <span v-if="tiket.jenis_pasien === 'bpjs'" class="rounded-full bg-emerald-500/30 px-3 py-1 text-xs font-bold text-white border border-emerald-400/40">
                        BPJS / KIS
                    </span>
                    <span v-else class="rounded-full bg-white/20 px-3 py-1 text-xs font-bold text-white">
                        UMUM
                    </span>
                </div>
            </div>

            <!-- Perforated Line with Side Notches -->
            <div class="relative flex items-center justify-center border-t border-dashed border-slate-300 bg-white py-1">
                <div class="absolute -left-3 h-6 w-6 rounded-full bg-slate-50 border-r border-slate-200 shadow-inner"></div>
                <div class="absolute -right-3 h-6 w-6 rounded-full bg-slate-50 border-l border-slate-200 shadow-inner"></div>
            </div>

            <!-- Ticket Body -->
            <div class="p-6 space-y-5">
                <!-- Status Message Banner -->
                <div
                    class="rounded-2xl p-4 text-center text-xs font-semibold leading-relaxed border"
                    :class="tiket.status === 'dipanggil'
                        ? 'bg-emerald-50 text-emerald-900 border-emerald-300 ring-2 ring-emerald-500/20'
                        : tiket.status === 'dilewati'
                        ? 'bg-orange-50 text-orange-900 border-orange-200'
                        : 'bg-slate-50 text-slate-700 border-slate-200'"
                >
                    {{ pesan }}
                </div>

                <!-- Progress Steps Tracker -->
                <div class="no-print pt-1">
                    <div class="grid grid-cols-4 gap-1 text-center">
                        <div v-for="(l, i) in langkah" :key="i" class="space-y-1">
                            <div
                                class="h-1.5 rounded-full transition-all"
                                :class="l.done || l.current ? 'bg-brand-600' : 'bg-slate-200'"
                            ></div>
                            <span
                                class="block text-[10px] font-bold truncate"
                                :class="l.current ? 'text-brand-700' : l.done ? 'text-slate-700' : 'text-slate-400'"
                            >
                                {{ l.label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Doctor Notes & Prescription (If Completed) -->
                <div v-if="tiket.status === 'selesai' && (tiket.catatan_medis || tiket.tindakan_resep)" class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4 space-y-2 text-xs">
                    <div class="flex items-center gap-1.5 text-emerald-800 font-bold">
                        <span>🩺</span>
                        <span>Catatan Pemeriksaan Dokter</span>
                    </div>
                    <div v-if="tiket.catatan_medis" class="bg-white/80 p-2.5 rounded-xl border border-emerald-200/60">
                        <span class="block text-[10px] uppercase font-bold text-slate-400">Diagnosis / Catatan</span>
                        <p class="text-slate-800 font-semibold mt-0.5">{{ tiket.catatan_medis }}</p>
                    </div>
                    <div v-if="tiket.tindakan_resep" class="bg-white/80 p-2.5 rounded-xl border border-emerald-200/60">
                        <span class="block text-[10px] uppercase font-bold text-slate-400">Resep Obat / Tindakan Medis</span>
                        <p class="text-emerald-900 font-bold mt-0.5">{{ tiket.tindakan_resep }}</p>
                    </div>
                </div>

                <!-- Details Grid -->
                <dl class="grid grid-cols-2 gap-x-4 gap-y-3 rounded-2xl bg-slate-50/80 p-4 text-xs border border-slate-100">
                    <div>
                        <dt class="text-[10px] font-semibold uppercase text-slate-400">Nama Pasien</dt>
                        <dd class="mt-0.5 font-bold text-slate-900 truncate">{{ tiket.nama_pasien }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase text-slate-400">Tanggal Kunjungan</dt>
                        <dd class="mt-0.5 font-bold text-slate-900">{{ tiket.tanggal }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase text-slate-400">Jam Mendaftar</dt>
                        <dd class="mt-0.5 font-bold text-slate-900">{{ tiket.jam_daftar }} WIB</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase text-slate-400">Ruangan Periksa</dt>
                        <dd class="mt-0.5 font-bold text-slate-900">{{ tiket.poli.ruangan ?? 'Ruang 1' }}</dd>
                    </div>
                    <div class="border-t border-slate-200/60 pt-2">
                        <dt class="text-[10px] font-semibold uppercase text-slate-400">Sedang Dipanggil</dt>
                        <dd class="mt-0.5 font-black text-brand-700 text-sm">{{ tiket.sedang_dipanggil ?? 'Belum ada' }}</dd>
                    </div>
                    <div class="border-t border-slate-200/60 pt-2">
                        <dt class="text-[10px] font-semibold uppercase text-slate-400">Estimasi Pelayanan</dt>
                        <dd class="mt-0.5 font-black text-brand-700 text-sm">
                            {{ tiket.estimasi ? '± ' + tiket.estimasi + ' WIB' : '—' }}
                        </dd>
                    </div>
                </dl>

                <!-- Real Scannable QR Code -->
                <div class="flex flex-col items-center justify-center pt-2 text-center">
                    <img v-if="qrCodeUrl" :src="qrCodeUrl" alt="QR Code Tiket" class="h-28 w-28 rounded-xl border border-slate-200 p-1 shadow-2xs" />
                    <span class="mt-2 text-[10px] font-semibold text-slate-500">
                        Pindai kode QR dengan kamera HP untuk memantau status langsung
                    </span>
                    <span class="font-mono text-[9px] text-slate-400 tracking-widest mt-0.5">
                        {{ tiket.token }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="no-print space-y-2.5">
            <div class="flex gap-2">
                <button
                    @click="cetak"
                    class="btn-primary flex-1 !py-3 font-bold"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                    <span>Cetak Tiket Fisik</span>
                </button>
                <a
                    :href="waUrl"
                    target="_blank"
                    class="btn-outline flex-1 !py-3 font-bold text-emerald-700 hover:bg-emerald-50 border-emerald-300"
                >
                    <svg class="h-4 w-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
                    <span>Kirim ke WhatsApp</span>
                </a>
            </div>

            <button
                @click="salinTautan"
                class="btn-outline w-full !py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50"
            >
                <svg v-if="!copasTersalin" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                <svg v-else class="h-3.5 w-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                <span>{{ copasTersalin ? 'Tautan Tiket Berhasil Disalin!' : 'Salin Tautan Tiket' }}</span>
            </button>
        </div>
    </div>
</template>
