<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
    stats: {
        type: Object,
        default: () => ({ academic_year: '2025/2026', semester: 'Genap' }),
    },
});

defineEmits(['navigate']);

const showSystemAlert = ref(true);
const photoInput = ref(null);
const isUploadingPhoto = ref(false);

const uploadPhoto = (event) => {
    const file = event.target.files?.[0];
    if (!file) {
        return;
    }

    isUploadingPhoto.value = true;
    router.post(
        route('siakad.profile.photo'),
        { photo: file },
        {
            forceFormData: true,
            preserveScroll: true,
            onFinish: () => {
                isUploadingPhoto.value = false;
                if (photoInput.value) {
                    photoInput.value.value = '';
                }
            },
        }
    );
};
</script>

<template>
                <div class="space-y-6">
                    <!-- 1. Student Profile Hero Card (Solid Surface Minimalist + Military Red Accent) -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col md:flex-row items-center gap-6">
                        <!-- Student Photo in red-accent border -->
                        <div class="relative shrink-0 group">
                            <img
                                :src="studentProfile.avatar || studentProfile.photo || '/images/default-avatar.svg'"
                                alt="Foto Profil Mahasiswa"
                                class="h-28 w-22 sm:h-32 sm:w-26 object-cover rounded-xl shadow-md border-2 border-white ring-2 ring-red-100"
                            />
                            <input
                                ref="photoInput"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="hidden"
                                @change="uploadPhoto"
                            />
                            <button
                                type="button"
                                :disabled="isUploadingPhoto"
                                @click="photoInput?.click()"
                                class="mt-2 w-full px-2 py-1 rounded-lg bg-slate-100 hover:bg-red-50 text-slate-700 hover:text-red-700 font-bold text-[10px] border border-slate-200 transition cursor-pointer disabled:opacity-60"
                            >
                                {{ isUploadingPhoto ? 'Mengunggah...' : '📷 Ganti Foto' }}
                            </button>
                            <span class="absolute top-0 right-0 -mt-1 -mr-1 h-4 w-4 bg-emerald-500 border-2 border-white rounded-full shadow-xs" title="Mahasiswa Aktif"></span>
                        </div>

                        <!-- Student Information -->
                        <div class="flex-1 text-center md:text-left min-w-0">
                            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mb-1.5">
                                <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-800 text-xs font-mono font-black border border-slate-200">
                                    NPM: {{ studentProfile.npm }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-md bg-indigo-100 text-indigo-800 text-xs font-bold border border-indigo-200">
                                    Mahasiswa Aktif
                                </span>
                                <span class="px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200">
                                    ✓ Bebas Tunggakan
                                </span>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight uppercase">
                                {{ studentProfile.name }}
                            </h2>
                            <p class="text-xs sm:text-sm font-bold text-slate-600 uppercase mt-0.5">
                                {{ studentProfile.fakultas }} &bull; {{ studentProfile.prodi }}
                            </p>
                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-slate-100 text-xs">
                                <div class="bg-slate-50/80 rounded-xl p-2.5 border border-slate-200">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Dosen Wali</span>
                                    <span class="font-bold text-slate-800 text-xs truncate block mt-0.5">{{ studentProfile.dosenWali }}</span>
                                </div>
                                <div class="bg-slate-50/80 rounded-xl p-2.5 border border-slate-200">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">IPK Kumulatif</span>
                                    <span class="font-black text-slate-900 text-xs block mt-0.5">{{ studentProfile.ipk }} / 4.00</span>
                                </div>
                                <div class="bg-slate-50/80 rounded-xl p-2.5 border border-slate-200">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">SKS Lulus</span>
                                    <span class="font-black text-slate-900 text-xs block mt-0.5">{{ studentProfile.sksLulus }} SKS (Beban: 20 SKS)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Banner Pembaruan Sistem (Kotak Biru Muda Sesuai LMS UKRI) -->
                    <div
                        v-if="showSystemAlert"
                        class="p-4 rounded-2xl bg-sky-50 border border-sky-200 text-sky-900 flex items-center justify-between shadow-xs text-xs sm:text-sm"
                    >
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-base">📢</span>
                                <div>
                                    <strong class="font-bold">Pembaruan sistem :</strong>
                                    <span class="ml-1">Sekarang Kamu bisa upload bukti transfer di halaman history pembayaran.</span>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="$emit('navigate', 'history_pembayaran')"
                                class="self-start sm:self-auto px-3.5 py-1.5 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold text-xs shadow-xs transition cursor-pointer"
                            >
                                Klik Disini &rarr;
                            </button>
                        </div>
                        <button
                            type="button"
                            @click="showSystemAlert = false"
                            class="text-sky-600 hover:text-sky-900 text-lg font-bold ml-2 leading-none cursor-pointer"
                            title="Tutup pemberitahuan"
                        >
                            &times;
                        </button>
                    </div>

                    <!-- 3. Tiga Kartu Metrik Ringkasan (Modern Solid Surfaces) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Kartu 1: Status Perwalian -->
                        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-red-200 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl sm:text-3xl font-black text-emerald-700 tracking-tight uppercase">
                                        DISETUJUI
                                    </div>
                                    <div class="text-xs font-semibold text-slate-500 mt-1">
                                        Status Perwalian
                                    </div>
                                </div>
                                <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center font-bold text-2xl shadow-xs shrink-0">
                                    ✓
                                </div>
                            </div>
                            <div class="border-t border-slate-100 pt-3 mt-4 flex justify-end">
                                <button
                                    type="button"
                                    @click="$emit('navigate', 'perwalian')"
                                    class="text-xs font-bold text-red-700 hover:text-red-800 flex items-center gap-1 cursor-pointer"
                                >
                                    <span>Lihat Selengkapnya</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </div>

                        <!-- Kartu 2: Beban SKS Perwalian -->
                        <div class="rounded-2xl bg-slate-900 text-white shadow-sm p-5 flex flex-col justify-between hover:bg-slate-800 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                                        20 SKS
                                    </div>
                                    <div class="text-xs font-semibold text-slate-300 mt-1">
                                        Perwalian Semester Aktif
                                    </div>
                                </div>
                                <div class="h-12 w-12 rounded-xl bg-white/10 text-white border border-white/20 flex items-center justify-center text-3xl shadow-xs shrink-0">
                                    🎓
                                </div>
                            </div>
                            <div class="border-t border-white/10 pt-3 mt-4 flex justify-end">
                                <button
                                    type="button"
                                    @click="$emit('navigate', 'krs')"
                                    class="text-xs font-bold text-red-300 hover:text-white flex items-center gap-1 cursor-pointer"
                                >
                                    <span>Lihat Selengkapnya</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </div>

                        <!-- Kartu 3: Jumlah Matakuliah -->
                        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-red-200 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                                        9
                                    </div>
                                    <div class="text-xs font-semibold text-slate-500 mt-1">
                                        Matakuliah Terdaftar
                                    </div>
                                </div>
                                <div class="h-12 w-12 rounded-xl bg-red-50 text-red-700 border border-red-200 flex items-center justify-center text-2xl shadow-xs shrink-0">
                                    📖
                                </div>
                            </div>
                            <div class="border-t border-slate-100 pt-3 mt-4 flex justify-end">
                                <button
                                    type="button"
                                    @click="$emit('navigate', 'jadwal')"
                                    class="text-xs font-bold text-red-700 hover:text-red-800 flex items-center gap-1 cursor-pointer"
                                >
                                    <span>Lihat Selengkapnya</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Bagian: JADWAL HARI INI -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                            <h3 class="text-xs sm:text-sm font-black text-slate-900 tracking-wider uppercase flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-red-600"></span>
                                <span>JADWAL HARI INI</span>
                            </h3>
                            <span class="text-xs font-semibold text-slate-500">2 Mata Kuliah Aktif Hari Ini</span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            <!-- Baris Jadwal 1 -->
                            <div class="p-4 sm:p-5 hover:bg-slate-50/70 transition">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                                    <div class="sm:col-span-1 flex items-center justify-center sm:justify-start">
                                        <span class="h-8 w-8 rounded-lg bg-slate-100 text-slate-700 font-black text-xs flex items-center justify-center">
                                            1
                                        </span>
                                    </div>
                                    <div class="sm:col-span-4 text-center sm:text-left">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Matakuliah</span>
                                        <span class="font-black text-xs sm:text-sm text-slate-900 block mt-0.5">
                                            SI1501 - Pemrograman Modern (Python)
                                        </span>
                                    </div>
                                    <div class="sm:col-span-3 text-center sm:text-left">
                                        <span class="text-[10px] font-bold text-red-700 uppercase tracking-wider block">Dosen Pengampu</span>
                                        <span class="font-bold text-xs sm:text-sm text-slate-800 block mt-0.5">
                                            Popon Dauni, S.T., M.Kom.
                                        </span>
                                    </div>
                                    <div class="sm:col-span-2 text-center sm:text-left">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Waktu Kuliah</span>
                                        <span class="inline-block font-mono font-bold text-xs text-red-700 bg-red-50 border border-red-200 px-2.5 py-1 rounded-lg mt-0.5">
                                            08:41 - 09:50
                                        </span>
                                    </div>
                                    <div class="sm:col-span-2 text-center sm:text-left">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Ruangan</span>
                                        <span class="inline-block font-bold text-xs text-slate-800 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg mt-0.5">
                                            Kelas 6.06 SI
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Baris Jadwal 2 -->
                            <div class="p-4 sm:p-5 hover:bg-slate-50/70 transition">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                                    <div class="sm:col-span-1 flex items-center justify-center sm:justify-start">
                                        <span class="h-8 w-8 rounded-lg bg-slate-100 text-slate-700 font-black text-xs flex items-center justify-center">
                                            2
                                        </span>
                                    </div>
                                    <div class="sm:col-span-4 text-center sm:text-left">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Matakuliah</span>
                                        <span class="font-black text-xs sm:text-sm text-slate-900 block mt-0.5">
                                            SI1502 - Praktikum Pemrograman Modern (Python)
                                        </span>
                                    </div>
                                    <div class="sm:col-span-3 text-center sm:text-left">
                                        <span class="text-[10px] font-bold text-red-700 uppercase tracking-wider block">Dosen Pengampu</span>
                                        <span class="font-bold text-xs sm:text-sm text-slate-800 block mt-0.5">
                                            Popon Dauni, S.T., M.Kom.
                                        </span>
                                    </div>
                                    <div class="sm:col-span-2 text-center sm:text-left">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Waktu Kuliah</span>
                                        <span class="inline-block font-mono font-bold text-xs text-red-700 bg-red-50 border border-red-200 px-2.5 py-1 rounded-lg mt-0.5">
                                            10:25 - 12:10
                                        </span>
                                    </div>
                                    <div class="sm:col-span-2 text-center sm:text-left">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Ruangan</span>
                                        <span class="inline-block font-bold text-xs text-slate-800 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg mt-0.5">
                                            LAB KOMPUTER
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</template>
