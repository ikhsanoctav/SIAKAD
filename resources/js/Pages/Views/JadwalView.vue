<script setup>
import { ref, computed } from 'vue';

defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
});

defineEmits(['navigate']);

const jadwalFilterHari = ref('all'); // all, Senin, Selasa, Rabu, Kamis, Jumat
const jadwalViewMode = ref('list'); // 'list' atau 'calendar'
const jadwalSearchQuery = ref('');

const jadwalList = ref([
    {
        no: 1,
        hari: 'Senin',
        kode: 'SI1505',
        matakuliah: 'SI1505 - Arsitektur Sistem Informasi (3 SKS)',
        sks: 3,
        dosen: 'Dodi Syaripudin, S.Tr.Kes., M.Kom',
        waktu: '07:30:00-09:15:00',
        ruangan: 'Kelas 7.06 SI',
        kelompok: 'Kelompok A1',
        isToday: false,
    },
    {
        no: 2,
        hari: 'Senin',
        kode: 'SI1507',
        matakuliah: 'SI1507 - Transformasi Digital (2 SKS)',
        sks: 2,
        dosen: 'Sri Erina Damayanti, ST., M.Kom',
        waktu: '09:50:00-11:00:00',
        ruangan: 'Kelas 6.06 SI',
        kelompok: 'Kelompok A1',
        isToday: false,
    },
    {
        no: 3,
        hari: 'Selasa',
        kode: 'SI1501',
        matakuliah: 'SI1501 - Pemrograman Modern (Python) (2 SKS)',
        sks: 2,
        dosen: 'Popon Dauni, S.T., M.Kom.',
        waktu: '08:41:00-09:50:00',
        ruangan: 'Kelas 6.06 SI',
        kelompok: 'Kelompok A1',
        isToday: true,
    },
    {
        no: 4,
        hari: 'Selasa',
        kode: 'SI1502',
        matakuliah: 'SI1502 - Praktikum Pemrograman Modern (Python) (1 SKS)',
        sks: 1,
        dosen: 'Popon Dauni, S.T., M.Kom.',
        waktu: '10:25:00-12:10:00',
        ruangan: 'LAB KOMPUTER',
        kelompok: 'Kelompok A1',
        isToday: true,
    },
    {
        no: 5,
        hari: 'Rabu',
        kode: 'SI1503',
        matakuliah: 'SI1503 - Manajemen Sumber Daya Manusia (HRM) (2 SKS)',
        sks: 2,
        dosen: 'Sri Erina Damayanti, ST., M.Kom',
        waktu: '07:30:00-08:40:00',
        ruangan: 'Kelas 6.10 SI',
        kelompok: 'Kelompok A1',
        isToday: false,
    },
    {
        no: 6,
        hari: 'Rabu',
        kode: 'SI1P02',
        matakuliah: 'SI1P02 - MKP 2: Business Intelligence (2 SKS)',
        sks: 2,
        dosen: 'Yogi Saputra, S.T., M.Kom.',
        waktu: '09:15:00-10:25:00',
        ruangan: 'L7.08 FEB',
        kelompok: 'Kelompok A1',
        isToday: false,
    },
    {
        no: 7,
        hari: 'Kamis',
        kode: 'SI1504',
        matakuliah: 'SI1504 - Rekayasa Perangkat Lunak (3 SKS)',
        sks: 3,
        dosen: 'Dr. Ir. H. Ahmad Fauzi, M.T.',
        waktu: '07:30:00-10:00:00',
        ruangan: 'Kelas 6.06 SI',
        kelompok: 'Kelompok A1',
        isToday: false,
    },
    {
        no: 8,
        hari: 'Kamis',
        kode: 'SI1506',
        matakuliah: 'SI1506 - Keamanan Sistem Informasi (3 SKS)',
        sks: 3,
        dosen: 'Dodi Syaripudin, S.Tr.Kes., M.Kom',
        waktu: '10:15:00-12:45:00',
        ruangan: 'Kelas 7.06 SI',
        kelompok: 'Kelompok A1',
        isToday: false,
    },
    {
        no: 9,
        hari: 'Jumat',
        kode: 'SI1P01',
        matakuliah: 'SI1P01 - Etika Bisnis & Tata Kelola IT (2 SKS)',
        sks: 2,
        dosen: 'Dr. Siti Nurhaliza, M.Cs.',
        waktu: '08:00:00-09:40:00',
        ruangan: 'Kelas 6.08 SI',
        kelompok: 'Kelompok A1',
        isToday: false,
    },
]);

const filteredJadwalList = computed(() => {
    let list = jadwalList.value;

    if (jadwalFilterHari.value !== 'all') {
        list = list.filter(item => item.hari.toLowerCase() === jadwalFilterHari.value.toLowerCase());
    }

    if (jadwalSearchQuery.value.trim() !== '') {
        const q = jadwalSearchQuery.value.toLowerCase();
        list = list.filter(item =>
            item.matakuliah.toLowerCase().includes(q) ||
            item.dosen.toLowerCase().includes(q) ||
            item.ruangan.toLowerCase().includes(q) ||
            item.hari.toLowerCase().includes(q)
        );
    }

    return list;
});
</script>

<template>
                <div class="space-y-6">
                    <!-- Judul Halaman & Breadcrumbs -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Jadwal Perkuliahan</h2>
                            <!-- Breadcrumb: Home > Perkuliahan > Jadwal Kuliah -->
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mt-1">
                                <button type="button" @click="$emit('navigate', 'dashboard')" class="hover:text-[#8B1419] flex items-center gap-1 cursor-pointer">
                                    <span>🏠 Home</span>
                                </button>
                                <span>&rsaquo;</span>
                                <span class="text-slate-600 font-bold">Perkuliahan</span>
                                <span>&rsaquo;</span>
                                <span class="text-[#8B1419] font-bold">Jadwal Perkuliahan Semester 5</span>
                            </div>
                        </div>

                        <!-- Tombol Aksi & Mode Tampilan -->
                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Toggle Mode Tampilan (List / Timetable Calendar) -->
                            <div class="flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200 text-xs font-bold">
                                <button
                                    type="button"
                                    @click="jadwalViewMode = 'list'"
                                    :class="jadwalViewMode === 'list' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-3 py-1 rounded-lg transition cursor-pointer flex items-center gap-1.5"
                                >
                                    <span>📋</span>
                                    <span>Mode Kartu</span>
                                </button>
                                <button
                                    type="button"
                                    @click="jadwalViewMode = 'calendar'"
                                    :class="jadwalViewMode === 'calendar' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-3 py-1 rounded-lg transition cursor-pointer flex items-center gap-1.5"
                                >
                                    <span>📅</span>
                                    <span>Kalender Mingguan</span>
                                </button>
                            </div>

                            <button
                                type="button"
                                @click="alert('Jadwal Perkuliahan Semester 5 UKRI berhasil diekspor ke format PDF.')"
                                class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>🖨️ Cetak Jadwal (PDF)</span>
                            </button>
                        </div>
                    </div>

                    <!-- Filter Hari & Pencarian -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-3.5 sm:p-4 shadow-2xs flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <!-- Filter Hari Kuliah -->
                        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 scrollbar-none text-xs font-bold">
                            <span class="text-slate-400 mr-1 text-[11px] uppercase tracking-wider shrink-0">Hari:</span>
                            <button
                                v-for="day in ['all', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']"
                                :key="day"
                                type="button"
                                @click="jadwalFilterHari = day"
                                :class="jadwalFilterHari === day ? 'bg-[#8B1419] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                class="px-3 py-1.5 rounded-xl transition cursor-pointer shrink-0"
                            >
                                {{ day === 'all' ? 'Semua Hari' : day }}
                            </button>
                        </div>

                        <!-- Search Input -->
                        <div class="relative w-full md:w-72">
                            <input
                                type="text"
                                v-model="jadwalSearchQuery"
                                placeholder="Cari mata kuliah / dosen / ruangan..."
                                class="w-full text-xs rounded-xl border border-slate-200 bg-slate-50/50 pl-8 pr-3 py-2 text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                            />
                            <span class="absolute left-2.5 top-2.5 text-slate-400 text-xs">🔍</span>
                        </div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- 1. HEADER PROFIL MAHASISWA (POSISI TENGAH SESUAI GAMBAR)       -->
                    <!-- ============================================================== -->
                    <div class="flex flex-col items-center justify-center text-center py-7 px-4 bg-white rounded-3xl border border-slate-200/80 shadow-2xs">
                        <!-- Foto Profil Mahasiswa (Jas Almamater Merah UKRI) -->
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

                        <!-- Nama Lengkap Mahasiswa Sesuai Gambar -->
                        <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight uppercase mt-0.5">
                            {{ studentProfile.name }}
                        </h2>

                        <!-- Fakultas & Program Studi Sesuai Gambar -->
                        <p class="text-[11px] sm:text-xs font-bold text-slate-500 uppercase tracking-wide mt-0.5">
                            {{ studentProfile.fakultas }} / {{ studentProfile.prodi }}
                        </p>

                        <!-- Semester & Kelompok Sesuai Gambar -->
                        <div class="text-[11px] font-semibold text-slate-500 mt-1 space-y-0.5">
                            <div class="font-bold text-slate-700">Semester 5</div>
                            <div class="text-slate-500">Kelompok A1</div>
                        </div>
                    </div>

                    <!-- 2. JUDUL BAGIAN: JADWAL PERKULIAHAN (POSISI TENGAH SESUAI GAMBAR) -->
                    <div class="text-center pt-2">
                        <h3 class="text-base sm:text-lg font-black text-slate-800 tracking-tight">
                            Jadwal Perkuliahan
                        </h3>
                        <div class="h-0.5 w-16 bg-[#8B1419] mx-auto mt-1 rounded-full"></div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- 3. TAMPILAN MODE 1: DAFTAR KARTU (PERSIS SESUAI TANGKAPAN LAYAR)-->
                    <!-- ============================================================== -->
                    <div v-if="jadwalViewMode === 'list'" class="space-y-3.5">
                        <div
                            v-for="item in filteredJadwalList"
                            :key="item.no"
                            class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-2xs hover:border-slate-300 hover:shadow-xs transition-all relative overflow-hidden group"
                        >
                            <!-- Highlight Indikator untuk Perkuliahan Hari Ini -->
                            <div
                                v-if="item.isToday"
                                class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"
                                title="Jadwal Hari Ini"
                            ></div>

                            <!-- Baris Grid 6 Kolom Sesuai Gambar Tangkapan Layar -->
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-center">
                                <!-- Kolom 1: Nomor Urut (No) -->
                                <div class="md:col-span-1 flex items-center justify-between md:justify-start">
                                    <span class="text-sm sm:text-base font-bold text-slate-400 group-hover:text-slate-700 transition-colors">
                                        {{ item.no }}
                                    </span>
                                    <span
                                        v-if="item.isToday"
                                        class="md:hidden text-[9px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800"
                                    >
                                        Hari Ini
                                    </span>
                                </div>

                                <!-- Kolom 2: Hari (Label Merah, Nilai di Bawahnya Sesuai Gambar) -->
                                <div class="md:col-span-1 text-left">
                                    <span class="text-[11px] font-bold text-[#d9534f] block">Hari</span>
                                    <span class="font-bold text-xs sm:text-sm text-slate-800 block mt-0.5">
                                        {{ item.hari }}
                                    </span>
                                </div>

                                <!-- Kolom 3: Matakuliah (Label Merah, Kode + Nama + SKS Sesuai Gambar) -->
                                <div class="md:col-span-4 text-left">
                                    <span class="text-[11px] font-bold text-[#d9534f] block">Matakuliah</span>
                                    <span class="font-black text-xs sm:text-sm text-slate-900 block mt-0.5 leading-snug">
                                        {{ item.matakuliah }}
                                    </span>
                                </div>

                                <!-- Kolom 4: Dosen Pengampu (Label Merah, Nama Dosen Sesuai Gambar) -->
                                <div class="md:col-span-3 text-left">
                                    <span class="text-[11px] font-bold text-[#d9534f] block">Dosen Pengampu</span>
                                    <span class="font-bold text-xs sm:text-sm text-slate-800 block mt-0.5 truncate">
                                        {{ item.dosen }}
                                    </span>
                                </div>

                                <!-- Kolom 5: Waktu Kuliah (Label Merah, Jam Perkuliahan Sesuai Gambar) -->
                                <div class="md:col-span-2 text-left">
                                    <span class="text-[11px] font-bold text-[#d9534f] block">Waktu Kuliah</span>
                                    <span class="font-mono font-bold text-xs sm:text-sm text-slate-800 block mt-0.5">
                                        {{ item.waktu }}
                                    </span>
                                </div>

                                <!-- Kolom 6: Ruangan (Label Merah, Kode Ruang Kelas / Lab Sesuai Gambar) -->
                                <div class="md:col-span-1 text-left">
                                    <span class="text-[11px] font-bold text-[#d9534f] block">Ruangan</span>
                                    <span class="font-bold text-xs sm:text-sm text-slate-800 block mt-0.5 whitespace-nowrap">
                                        {{ item.ruangan }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- State Jika Filter Tidak Ditemukan -->
                        <div v-if="filteredJadwalList.length === 0" class="py-12 bg-white rounded-3xl border border-slate-200 text-center p-6 space-y-2">
                            <span class="text-3xl">🔍</span>
                            <h4 class="font-bold text-slate-700 text-sm">Tidak ada jadwal perkuliahan yang cocok</h4>
                            <p class="text-xs text-slate-400">Silakan ubah filter hari atau kata kunci pencarian Anda.</p>
                            <button
                                type="button"
                                @click="jadwalFilterHari = 'all'; jadwalSearchQuery = ''"
                                class="mt-2 px-3.5 py-1.5 rounded-xl bg-slate-900 text-white font-bold text-xs cursor-pointer"
                            >
                                Reset Filter
                            </button>
                        </div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- 4. TAMPILAN MODE 2: KALENDER MINGGUAN (TIMETABLE VIEW MODERN)  -->
                    <!-- ============================================================== -->
                    <div v-else-if="jadwalViewMode === 'calendar'" class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div class="font-black text-xs text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                <span>📅</span>
                                <span>Kalender Perkuliahan Mingguan (Senin - Jumat)</span>
                            </div>
                            <span class="text-xs font-mono font-bold text-[#8B1419]">Semester 5 &bull; Kelompok A1</span>
                        </div>

                        <!-- 5 Kolom Hari Perkuliahan -->
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-3.5">
                            <div
                                v-for="day in ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']"
                                :key="day"
                                class="rounded-2xl border border-slate-200/80 bg-slate-50/60 p-3 space-y-3 flex flex-col min-h-[300px]"
                            >
                                <!-- Header Hari -->
                                <div class="flex items-center justify-between pb-2 border-b border-slate-200/80">
                                    <span class="font-black text-xs text-slate-800 uppercase">{{ day }}</span>
                                    <span class="text-[10px] font-bold text-slate-400">
                                        {{ jadwalList.filter(j => j.hari === day).length }} Sesi
                                    </span>
                                </div>

                                <!-- List Jadwal pada Hari Tersebut -->
                                <div class="space-y-2.5 flex-1">
                                    <div
                                        v-for="c in jadwalList.filter(j => j.hari === day)"
                                        :key="c.no"
                                        class="p-3 rounded-xl bg-white border border-slate-200/90 shadow-2xs space-y-1.5 hover:border-[#8B1419]/30 transition"
                                    >
                                        <div class="flex items-center justify-between text-[10px]">
                                            <span class="font-mono font-bold text-[#d9534f]">{{ c.waktu }}</span>
                                            <span class="font-bold text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded">{{ c.ruangan }}</span>
                                        </div>
                                        <div class="font-black text-xs text-slate-900 leading-snug">
                                            {{ c.matakuliah }}
                                        </div>
                                        <div class="text-[10px] text-slate-500 truncate" :title="c.dosen">
                                            👨‍🏫 {{ c.dosen }}
                                        </div>
                                    </div>

                                    <div
                                        v-if="jadwalList.filter(j => j.hari === day).length === 0"
                                        class="h-full flex items-center justify-center text-center p-4 text-[11px] text-slate-400 font-medium"
                                    >
                                        Tidak ada perkuliahan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- 5. RINGKASAN AKHIR SKS & MATAKULIAH (TOTAL SUMMARY BAR)        -->
                    <!-- ============================================================== -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                        <div class="flex items-center gap-4">
                            <div>
                                <span class="text-slate-400 font-bold block text-[10px]">TOTAL BEBAN SKS:</span>
                                <span class="text-base font-black text-slate-900">20 SKS</span>
                            </div>
                            <div class="h-8 w-px bg-slate-200"></div>
                            <div>
                                <span class="text-slate-400 font-bold block text-[10px]">TOTAL MATAKULIAH:</span>
                                <span class="text-base font-black text-slate-900">9 Matakuliah</span>
                            </div>
                            <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>
                            <div class="hidden sm:block">
                                <span class="text-slate-400 font-bold block text-[10px]">STATUS PERWALIAN:</span>
                                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                                    ✓ Disetujui Dosen Wali
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="$emit('navigate', 'krs')"
                                class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer"
                            >
                                Lihat KRS Mahasiswa &rarr;
                            </button>
                        </div>
                    </div>
                </div>
</template>
