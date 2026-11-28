<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const emit = defineEmits(['navigate']);

const page = usePage();
const authUser = computed(() => page.props.auth?.user);
const isOpen = ref(false);
const readIds = ref(new Set());

const notifications = computed(() => {
    const role = authUser.value?.role || 'mahasiswa';
    let list = [];

    if (role === 'superadmin') {
        list = [
            { id: 'sa-1', title: 'Audit Log Sistem Aktif', message: 'Seluruh aksi override dan perubahan sensitif tercatat otomatis.', time: 'Baru saja', category: 'Keamanan', actionMenu: 'audit_logs', icon: '🛡️' },
            { id: 'sa-2', title: 'Tiket Helpdesk Baru', message: 'Terdapat tiket kendala KRS dari pengguna menunggu eskalasi.', time: '15 menit lalu', category: 'Helpdesk', actionMenu: 'helpdesk', icon: '🎫' },
            { id: 'sa-3', title: 'Sinkronisasi LMS UKRI', message: 'REST API Gateway terhubung ke container lms-ukri-app.', time: '1 jam lalu', category: 'Integrasi', actionMenu: 'api', icon: '⚡' },
        ];
    } else if (role === 'admin_wr2') {
        list = [
            { id: 'wr2-1', title: 'Pengajuan Dispensasi Baru', message: 'Mahasiswa mengajukan penundaan pembayaran BPP untuk persetujuan WR II.', time: '10 menit lalu', category: 'Dispensasi', actionMenu: 'wr2_dispensasi', icon: '📝' },
            { id: 'wr2-2', title: 'Rekap Tunggakan Semester', message: 'Data tunggakan mahasiswa per prodi siap dipantau (Read-Only).', time: '2 jam lalu', category: 'Tunggakan', actionMenu: 'wr2_tunggakan', icon: '💸' },
        ];
    } else if (role === 'keuangan') {
        list = [
            { id: 'keu-1', title: 'Dispensasi Disetujui WR II', message: 'Terdapat dispensasi dari Wakil Rektor II menunggu validasi Keuangan.', time: '10 menit lalu', category: 'Validasi', actionMenu: 'keuangan_dispensasi', icon: '✅' },
            { id: 'keu-2', title: 'Penerbitan Kuitansi Otomatis', message: 'Nomor kuitansi KWT otomatis dibuat saat pembayaran diverifikasi.', time: '1 jam lalu', category: 'Keuangan', actionMenu: 'keuangan_tagihan', icon: '💰' },
        ];
    } else if (role === 'tu') {
        list = [
            { id: 'tu-1', title: 'Permohonan Surat Mahasiswa', message: 'Ada permohonan Surat Keterangan Aktif Kuliah menunggu penomoran otomatis.', time: '10 menit lalu', category: 'Tata Usaha', actionMenu: 'layanan_surat', icon: '🖨️' },
            { id: 'tu-2', title: 'Ekspor & Pembaruan Nilai', message: 'Data nilai mahasiswa tersedia sesuai lingkup fakultas/prodi Anda.', time: '1 jam lalu', category: 'Nilai', actionMenu: 'tu_nilai', icon: '📊' },
        ];
    } else if (role === 'dosen') {
        list = [
            { id: 'dsn-1', title: 'Antrean Perwalian KRS', message: 'Mahasiswa bimbingan menunggu persetujuan (ACC) KRS semester genap.', time: '15 menit lalu', category: 'Perwalian', actionMenu: 'perwalian', icon: '👥' },
            { id: 'dsn-2', title: 'Presensi Barcode & Dropdown', message: 'Sesi QR Code atau presensi manual siap dibuka di halaman Presensi Kelas.', time: '1 jam lalu', category: 'Perkuliahan', actionMenu: 'kehadiran', icon: '📋' },
        ];
    } else {
        list = [
            { id: 'notif-1', title: 'Pembaruan Bukti Transfer', message: 'Sekarang Kamu bisa upload bukti transfer pembayaran di halaman History Pembayaran.', time: '10 menit lalu', category: 'Keuangan', actionMenu: 'history_pembayaran', icon: '💳' },
            { id: 'notif-2', title: 'Perwalian Disetujui (ACC)', message: 'Dosen Wali telah menyetujui paket 20 SKS KRS Anda.', time: '2 jam lalu', category: 'Akademik', actionMenu: 'perwalian', icon: '✅' },
            { id: 'notif-3', title: 'Sinkronisasi LMS UKRI', message: 'Seluruh mata kuliah semester genap telah tersinkronkan ke LMS UKRI.', time: '1 hari lalu', category: 'Integrasi', actionMenu: 'jadwal', icon: '⚡' },
        ];
    }

    return list.map(item => ({ ...item, read: readIds.value.has(item.id) }));
});

const unreadCount = computed(() => notifications.value.filter(n => !n.read).length);

const markAllAsRead = () => {
    notifications.value.forEach(n => readIds.value.add(n.id));
};

const handleItemClick = (notif) => {
    readIds.value.add(notif.id);
    isOpen.value = false;
    if (notif.actionMenu) {
        emit('navigate', notif.actionMenu);
    }
};
</script>

<template>
    <div class="relative">
        <!-- Notification Button -->
        <button
            type="button"
            @click="isOpen = !isOpen"
            class="relative rounded-xl border border-slate-200 bg-white p-2.5 text-slate-700 hover:border-red-300 hover:bg-red-50 hover:text-red-600 transition focus:outline-none shadow-sm cursor-pointer"
            title="Pusat Notifikasi & Pengumuman"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span
                v-if="unreadCount > 0"
                class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-black text-white ring-2 ring-white animate-pulse"
            >
                {{ unreadCount }}
            </span>
        </button>

        <!-- Backdrop -->
        <div
            v-if="isOpen"
            class="fixed inset-0 z-40 bg-transparent"
            @click="isOpen = false"
        ></div>

        <!-- Popover Content -->
        <div
            v-if="isOpen"
            class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white border border-slate-200 shadow-2xl py-2 z-50 animate-in fade-in slide-in-from-top-1 duration-150"
        >
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-black text-slate-900">Notifikasi</span>
                    <span v-if="unreadCount > 0" class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-[10px] font-black">
                        {{ unreadCount }} baru
                    </span>
                </div>
                <button
                    type="button"
                    @click="markAllAsRead"
                    class="text-[11px] font-bold text-red-700 hover:text-red-800 cursor-pointer"
                >
                    Tandai semua dibaca
                </button>
            </div>

            <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                <div
                    v-for="notif in notifications"
                    :key="notif.id"
                    @click="handleItemClick(notif)"
                    class="p-3.5 hover:bg-slate-50 transition cursor-pointer flex gap-3 items-start"
                    :class="{ 'bg-red-50/20': !notif.read }"
                >
                    <div class="h-8 w-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0 text-base shadow-xs">
                        {{ notif.icon }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-1">
                            <p class="text-xs font-black text-slate-900 truncate">{{ notif.title }}</p>
                            <span class="text-[10px] font-medium text-slate-400 shrink-0">{{ notif.time }}</span>
                        </div>
                        <p class="text-[11px] text-slate-600 line-clamp-2 mt-0.5 leading-relaxed">{{ notif.message }}</p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">
                                {{ notif.category }}
                            </span>
                            <span v-if="!notif.read" class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-2 border-t border-slate-100 text-center bg-slate-50/50">
                <span class="text-[10px] font-semibold text-slate-400">
                    Pemberitahuan resmi terverifikasi BAAK & Keuangan UKRI
                </span>
            </div>
        </div>
    </div>
</template>
