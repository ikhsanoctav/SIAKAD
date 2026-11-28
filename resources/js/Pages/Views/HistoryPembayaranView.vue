<script setup>
import { ref } from 'vue';

defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
});

defineEmits(['openAgreement', 'openTunggakan', 'openUploadTransfer', 'navigate']);

const activePaymentSemester = ref(5); // Semester 5 aktif sesuai gambar
const paymentSemesters = ref([
    {
        id: 1,
        title: 'Semester 1',
        spp: { biaya: '4.500.000', dibayar: '4.500.000', sisa: '0' },
        total: { biaya: '4.500.000', dibayar: '4.500.000', sisa: '0' },
    },
    {
        id: 2,
        title: 'Semester 2',
        spp: { biaya: '4.500.000', dibayar: '4.500.000', sisa: '0' },
        total: { biaya: '4.500.000', dibayar: '4.500.000', sisa: '0' },
    },
    {
        id: 3,
        title: 'Semester 3',
        spp: { biaya: '4.500.000', dibayar: '4.500.000', sisa: '0' },
        total: { biaya: '4.500.000', dibayar: '4.500.000', sisa: '0' },
    },
    {
        id: 4,
        title: 'Semester 4',
        spp: { biaya: '4.400.000', dibayar: '4.400.000', sisa: '0' },
        total: { biaya: '4.400.000', dibayar: '4.400.000', sisa: '0' },
    },
    {
        id: 5,
        title: 'Semester 5',
        spp: { biaya: '4.000.000', dibayar: '4.000.000', sisa: '0' },
        total: { biaya: '4.000.000', dibayar: '4.000.000', sisa: '0' },
    },
]);

const togglePaymentSemester = (semId) => {
    activePaymentSemester.value = activePaymentSemester.value === semId ? null : semId;
};

</script>

<template>
                <div class="space-y-6">
                    <!-- Judul Halaman Sesuai Gambar: Riwayat Pembayaran -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Riwayat Pembayaran</h2>
                            <!-- Breadcrumb: Home > Keuangan > Riwayat Pembayaran -->
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mt-1">
                                <button type="button" @click="$emit('navigate', 'dashboard')" class="hover:text-[#8B1419] flex items-center gap-1 cursor-pointer">
                                    <span>🏠 Home</span>
                                </button>
                                <span>&rsaquo;</span>
                                <span class="text-slate-600 font-bold">Keuangan</span>
                                <span>&rsaquo;</span>
                                <span class="text-[#8B1419] font-bold">Riwayat Pembayaran</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="$emit('openUploadTransfer')"
                                class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>📤 Upload Bukti Transfer</span>
                            </button>
                            <button
                                type="button"
                                @click="alert('Kuitansi & Riwayat Pembayaran UKT/SPP berhasil diekspor ke format PDF.')"
                                class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>🖨️ Cetak Kuitansi (PDF)</span>
                            </button>
                        </div>
                    </div>

                    <!-- 1. Header Profil Mahasiswa (Posisi Tengah Sesuai Gambar) -->
                    <div class="flex flex-col items-center justify-center text-center py-6 px-4 bg-white rounded-3xl border border-slate-200/80 shadow-2xs">
                        <!-- Foto Profil Mahasiswa UKRI -->
                        <div class="relative mb-3">
                            <img
                                :src="studentProfile.avatar || studentProfile.photo || '/images/default-avatar.svg'"
                                alt="Foto Profil Mahasiswa"
                                class="h-28 w-20 sm:h-32 sm:w-24 object-cover rounded-xl shadow-md border-2 border-white ring-2 ring-slate-200"
                            />
                        </div>

                        <!-- NPM Mahasiswa -->
                        <span class="text-xs font-mono font-bold text-slate-500 tracking-wider">
                            {{ studentProfile.npm }}
                        </span>

                        <!-- Nama Lengkap Mahasiswa -->
                        <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight uppercase mt-0.5">
                            {{ studentProfile.name }}
                        </h2>

                        <!-- Fakultas -->
                        <p class="text-[11px] sm:text-xs font-bold text-slate-500 uppercase tracking-wide mt-0.5">
                            {{ studentProfile.fakultas }}
                        </p>

                        <!-- Program Studi -->
                        <p class="text-[11px] sm:text-xs font-bold text-slate-500 uppercase tracking-wide mt-0.5">
                            {{ studentProfile.prodi }}
                        </p>

                        <!-- Dua Tombol Aksi: [Perjanjian Pembayaran] [Tunggakan] (LMS-UKRI Pill Buttons) -->
                        <div class="flex flex-wrap items-center justify-center gap-2.5 mt-4">
                            <button
                                type="button"
                                @click="$emit('openAgreement')"
                                class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-xs transition cursor-pointer"
                            >
                                Perjanjian Pembayaran
                            </button>
                            <button
                                type="button"
                                @click="$emit('openTunggakan')"
                                class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-800 font-bold text-xs shadow-xs transition cursor-pointer"
                            >
                                Info Tunggakan
                            </button>
                        </div>
                    </div>

                    <!-- 2. Accordion Daftar Semester (Semester 1 s/d 5) Sesuai LMS-UKRI -->
                    <div class="space-y-2">
                        <div
                            v-for="sem in paymentSemesters"
                            :key="sem.id"
                            class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm bg-white"
                        >
                            <!-- Bar Header Semester (LMS-UKRI Dark / Neutral Bar) -->
                            <button
                                type="button"
                                @click="togglePaymentSemester(sem.id)"
                                class="w-full bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 text-left font-bold text-xs sm:text-sm flex items-center justify-between transition cursor-pointer"
                            >
                                <span class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                    <span>{{ sem.title }}</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-mono font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 px-2 py-0.5 rounded">
                                        Lunas
                                    </span>
                                    <svg
                                        class="w-4 h-4 text-white transform transition-transform duration-200"
                                        :class="{ 'rotate-180': activePaymentSemester === sem.id }"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </button>

                            <!-- Isi Rincian Semester (Ditampilkan jika Akordion Terbuka) -->
                            <div v-if="activePaymentSemester === sem.id" class="p-4 sm:p-5 space-y-4 bg-white animate-in fade-in duration-150">
                                <!-- Bagian 1: SPP -->
                                <div class="space-y-1.5">
                                    <h4 class="font-bold text-xs text-slate-800">SPP</h4>
                                    <div class="border border-slate-200 rounded-lg overflow-hidden text-xs">
                                        <div class="flex items-center justify-between px-4 py-2 bg-slate-50 border-b border-slate-100">
                                            <span class="text-slate-600 font-medium">Biaya</span>
                                            <span class="font-mono font-bold text-slate-800">{{ sem.spp.biaya }}</span>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2 bg-white border-b border-slate-100">
                                            <span class="text-slate-600 font-medium">Dibayar</span>
                                            <span class="font-mono font-bold text-emerald-700">{{ sem.spp.dibayar }}</span>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2 bg-slate-50">
                                            <span class="text-rose-600 font-bold">Sisa</span>
                                            <span class="font-mono font-bold text-slate-800">{{ sem.spp.sisa }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bagian 2: Total Semester -->
                                <div class="space-y-1.5">
                                    <h4 class="font-bold text-xs text-slate-800">Total {{ sem.title }}</h4>
                                    <div class="border border-slate-200 rounded-lg overflow-hidden text-xs">
                                        <div class="flex items-center justify-between px-4 py-2 bg-slate-50 border-b border-slate-100">
                                            <span class="text-slate-600 font-medium">Biaya</span>
                                            <span class="font-mono font-bold text-slate-800">{{ sem.total.biaya }}</span>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2 bg-white border-b border-slate-100">
                                            <span class="text-slate-600 font-medium">Dibayar</span>
                                            <span class="font-mono font-bold text-emerald-700">{{ sem.total.dibayar }}</span>
                                        </div>
                                        <div class="flex items-center justify-between px-4 py-2 bg-slate-50">
                                            <span class="text-rose-600 font-bold">Sisa</span>
                                            <span class="font-mono font-bold text-slate-800">{{ sem.total.sisa }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Kotak Ringkasan Bawah: Total Pembayaran Sesuai Gambar -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-2">
                        <h4 class="font-bold text-xs text-slate-800">Total Pembayaran</h4>
                        <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
                            <div class="flex items-center justify-between px-4 py-2.5 bg-slate-50 border-b border-slate-100">
                                <span class="text-slate-600 font-medium">Total Biaya</span>
                                <span class="font-mono font-black text-slate-900 text-xs sm:text-sm">21.900.000</span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-2.5 bg-white border-b border-slate-100">
                                <span class="text-slate-600 font-medium">Total Dibayar</span>
                                <span class="font-mono font-black text-emerald-700 text-xs sm:text-sm">21.900.000</span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-2 bg-emerald-50/60">
                                <span class="text-emerald-800 font-bold flex items-center gap-1.5">
                                    <span>✓ Status Keuangan</span>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase">
                                    LUNAS / BEBAS TUNGGAKAN
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
</template>
