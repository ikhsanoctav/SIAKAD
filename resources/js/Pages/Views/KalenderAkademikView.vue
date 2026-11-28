<script setup>
import { ref, computed } from 'vue';

defineEmits(['openEvent', 'navigate']);

const currentCalendarMonth = ref(10); // 0-indexed: 10 = November
const currentCalendarYear = ref(2026);
const calendarViewMode = ref('month'); // 'month' atau 'list'
const monthNames = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];

const calendarEvents = ref([
    {
        id: 1,
        title: 'Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil',
        category: 'Perkuliahan',
        color: '#00c853',
        startDate: '1 Oktober 2026',
        endDate: '31 Desember 2026',
        duration: '1 Okt - 31 Des 2026',
        description: 'Kegiatan perkuliahan tatap muka dan blended learning melalui LMS UKRI untuk seluruh program studi aktif.',
        level: 'Universitas',
    },
    {
        id: 2,
        title: 'Ujian Tengah Semester Ganjil 2026/2027',
        category: 'Ujian UTS',
        color: '#f39c12',
        startDate: '10 November 2026',
        endDate: '19 November 2026',
        duration: '10 Nov - 19 Nov 2026',
        description: 'Pelaksanaan Ujian Tengah Semester (UTS) Ganjil T.A. 2026/2027. Mahasiswa wajib mencetak Kartu Ujian dan memenuhi syarat presensi minimal 75%.',
        level: 'Universitas',
    },
    {
        id: 3,
        title: 'Registrasi Administrasi & Pembayaran BPP Tahap II',
        category: 'Keuangan',
        color: '#3498db',
        startDate: '1 Desember 2026',
        endDate: '15 Desember 2026',
        duration: '1 Des - 15 Des 2026',
        description: 'Pembayaran cicilan BPP / UKT termin kedua melalui BNI Virtual Account UKRI.',
        level: 'Biro Keuangan',
    },
    {
        id: 4,
        title: 'Ujian Akhir Semester Ganjil 2026/2027',
        category: 'Ujian UAS',
        color: '#e74c3c',
        startDate: '11 Januari 2027',
        endDate: '22 Januari 2027',
        duration: '11 Jan - 22 Jan 2027',
        description: 'Pelaksanaan Ujian Akhir Semester (UAS) Ganjil T.A. 2026/2027 secara terjadwal di ruang kelas kampus UKRI.',
        level: 'Universitas',
    },
    {
        id: 5,
        title: 'Pengisian Kuesioner Evaluasi Dosen (EDOM) & Input Nilai',
        category: 'Akademik',
        color: '#9b59b6',
        startDate: '25 Januari 2027',
        endDate: '5 Februari 2027',
        duration: '25 Jan - 5 Feb 2027',
        description: 'Pengisian kuesioner EDOM oleh mahasiswa dan pengisian nilai akhir semester oleh Dosen Pengampu.',
        level: 'LPM & BAAK',
    },
]);

const prevMonth = () => {
    if (currentCalendarMonth.value === 0) {
        currentCalendarMonth.value = 11;
        currentCalendarYear.value--;
    } else {
        currentCalendarMonth.value--;
    }
};

const nextMonth = () => {
    if (currentCalendarMonth.value === 11) {
        currentCalendarMonth.value = 0;
        currentCalendarYear.value++;
    } else {
        currentCalendarMonth.value++;
    }
};

const jumpToToday = () => {
    currentCalendarMonth.value = 10; // November
    currentCalendarYear.value = 2026;
};

const calendarWeeks = computed(() => {
    const year = currentCalendarYear.value;
    const month = currentCalendarMonth.value;

    const firstDay = new Date(year, month, 1).getDay(); // 0 is Sunday (Min)
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const daysInPrevMonth = new Date(year, month, 0).getDate();

    const weeks = [];
    let currentDay = 1;
    let nextMonthDay = 1;

    for (let w = 0; w < 6; w++) {
        const week = [];
        for (let d = 0; d < 7; d++) {
            const cellIndex = w * 7 + d;
            if (cellIndex < firstDay) {
                const dayNum = daysInPrevMonth - (firstDay - 1 - cellIndex);
                week.push({
                    day: dayNum,
                    isCurrentMonth: false,
                    isToday: false,
                    isWeekend: d === 0 || d === 6,
                });
            } else if (currentDay <= daysInMonth) {
                const isToday = year === 2026 && month === 10 && currentDay === 24;
                week.push({
                    day: currentDay,
                    isCurrentMonth: true,
                    isToday,
                    isWeekend: d === 0 || d === 6,
                });
                currentDay++;
            } else {
                week.push({
                    day: nextMonthDay,
                    isCurrentMonth: false,
                    isToday: false,
                    isWeekend: d === 0 || d === 6,
                });
                nextMonthDay++;
            }
        }
        weeks.push(week);
    }
    return weeks;
});
</script>

<template>
                <div class="space-y-6">
                    <!-- Judul Halaman & Breadcrumbs -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Kalender Akademik</h2>
                            <!-- Breadcrumb: Home > Akademik > Kalender Akademik -->
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mt-1">
                                <button type="button" @click="$emit('navigate', 'dashboard')" class="hover:text-[#8B1419] flex items-center gap-1 cursor-pointer">
                                    <span>🏠 Home</span>
                                </button>
                                <span>&rsaquo;</span>
                                <span class="text-slate-600 font-bold">Akademik</span>
                                <span>&rsaquo;</span>
                                <span class="text-[#8B1419] font-bold">Kalender Akademik T.A 2026/2027</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="alert('Kalender Akademik Universitas Kebangsaan Republik Indonesia berhasil diekspor ke PDF.')"
                                class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>🖨️ Cetak Kalender (PDF)</span>
                            </button>
                        </div>
                    </div>

                    <!-- Kotak Kalender Terpadu (Format Sesuai Screenshot Asli) -->
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-4 sm:p-6 space-y-4 overflow-hidden">
                        <!-- Toolbar Navigasi Kalender (Sesuai Gambar: [<] [>] [today] - November 2026 - [month] [list]) -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-100">
                            <!-- Navigasi Kiri: [<] [>] [today] -->
                            <div class="flex items-center gap-1">
                                <div class="inline-flex rounded-xl shadow-2xs bg-slate-800 text-white p-0.5 border border-slate-800">
                                    <button
                                        type="button"
                                        @click="prevMonth"
                                        class="px-2.5 py-1.5 hover:bg-slate-700 rounded-lg text-xs font-bold transition cursor-pointer"
                                        title="Bulan Sebelumnya"
                                    >
                                        &lsaquo;
                                    </button>
                                    <button
                                        type="button"
                                        @click="nextMonth"
                                        class="px-2.5 py-1.5 hover:bg-slate-700 rounded-lg text-xs font-bold transition cursor-pointer"
                                        title="Bulan Berikutnya"
                                    >
                                        &rsaquo;
                                    </button>
                                </div>
                                <button
                                    type="button"
                                    @click="jumpToToday"
                                    class="px-3.5 py-1.5 rounded-xl bg-slate-700 hover:bg-slate-600 text-white font-bold text-xs shadow-2xs transition cursor-pointer"
                                >
                                    today
                                </button>
                            </div>

                            <!-- Judul Tengah: Bulan & Tahun (Sesuai Gambar: November 2026) -->
                            <div class="text-center">
                                <h3 class="text-lg sm:text-xl font-bold text-slate-600 tracking-tight">
                                    {{ monthNames[currentCalendarMonth] }} {{ currentCalendarYear }}
                                </h3>
                            </div>

                            <!-- Tombol Kanan: [month] [list] (LMS-UKRI Segmented Button) -->
                            <div class="inline-flex rounded-xl shadow-xs bg-slate-900 text-white p-0.5 border border-slate-900 self-start sm:self-auto">
                                <button
                                    type="button"
                                    @click="calendarViewMode = 'month'"
                                    :class="calendarViewMode === 'month' ? 'bg-red-700 text-white shadow-xs' : 'text-slate-300 hover:text-white'"
                                    class="px-3.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer"
                                >
                                    month
                                </button>
                                <button
                                    type="button"
                                    @click="calendarViewMode = 'list'"
                                    :class="calendarViewMode === 'list' ? 'bg-red-700 text-white shadow-xs' : 'text-slate-300 hover:text-white'"
                                    class="px-3.5 py-1 rounded-lg text-xs font-bold transition cursor-pointer"
                                >
                                    list
                                </button>
                            </div>
                        </div>

                        <!-- ========================================================== -->
                        <!-- TAMPILAN 1: MONTH VIEW (GRID BULAN SESUAI GAMBAR ASLI)     -->
                        <!-- ========================================================== -->
                        <div v-if="calendarViewMode === 'month'" class="border border-slate-200 rounded-2xl overflow-x-auto">
                            <table class="w-full min-w-[700px] border-collapse text-left text-xs">
                                <!-- Header Hari 7 Kolom Sesuai Gambar: Min, Sen, Sel, Rab, Kam, Jum, Sab -->
                                <thead class="bg-slate-50 border-b border-slate-200 text-center font-bold text-slate-700 text-[11px]">
                                    <tr>
                                        <th class="py-2.5 px-2 w-[14.28%] border-r border-slate-200 text-rose-700">Min</th>
                                        <th class="py-2.5 px-2 w-[14.28%] border-r border-slate-200">Sen</th>
                                        <th class="py-2.5 px-2 w-[14.28%] border-r border-slate-200">Sel</th>
                                        <th class="py-2.5 px-2 w-[14.28%] border-r border-slate-200">Rab</th>
                                        <th class="py-2.5 px-2 w-[14.28%] border-r border-slate-200">Kam</th>
                                        <th class="py-2.5 px-2 w-[14.28%] border-r border-slate-200">Jum</th>
                                        <th class="py-2.5 px-2 w-[14.28%]">Sab</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white">
                                    <!-- ============================================== -->
                                    <!-- MINGGU 1 (1 s/d 7 Nov 2026)                    -->
                                    <!-- ============================================== -->
                                    <tr class="h-20 sm:h-22 align-top">
                                        <!-- Angka Tanggal Baris 1 -->
                                        <td
                                            v-for="(dayItem, dIdx) in calendarWeeks[0]"
                                            :key="`w1-${dIdx}`"
                                            class="border-r border-slate-200 p-1.5 relative group hover:bg-slate-50/50 transition-colors"
                                            :class="[
                                                dayItem.isToday ? 'bg-amber-50/80 ring-2 ring-amber-400' : (dayItem.isWeekend ? 'bg-slate-50/30' : '')
                                            ]"
                                        >
                                            <div class="flex justify-between items-center text-[11px] font-semibold text-slate-600 px-1">
                                                <span :class="dIdx === 0 ? 'text-rose-600 font-bold' : ''">{{ dayItem.day }}</span>
                                                <span v-if="dayItem.isToday" class="text-[9px] font-bold text-amber-700 bg-amber-100 px-1.5 py-0.2 rounded-full">Hari Ini</span>
                                            </div>

                                            <!-- Bar Event Hijau Penuh: Awal Perkuliahan -->
                                            <div
                                                v-if="dIdx === 0"
                                                @click="openEventDetail(calendarEvents[0])"
                                                class="absolute left-0 right-0 top-6 bg-[#00c853] hover:bg-[#00b248] text-white text-[10px] font-bold px-2 py-0.5 shadow-2xs whitespace-nowrap overflow-hidden text-ellipsis cursor-pointer z-10"
                                                style="width: 700%;"
                                                title="Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil"
                                            >
                                                Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- ============================================== -->
                                    <!-- MINGGU 2 (8 s/d 14 Nov 2026)                   -->
                                    <!-- ============================================== -->
                                    <tr class="h-22 sm:h-24 align-top">
                                        <td
                                            v-for="(dayItem, dIdx) in calendarWeeks[1]"
                                            :key="`w2-${dIdx}`"
                                            class="border-r border-slate-200 p-1.5 relative group hover:bg-slate-50/50 transition-colors"
                                            :class="[
                                                dayItem.isToday ? 'bg-amber-50/80 ring-2 ring-amber-400' : (dayItem.isWeekend ? 'bg-slate-50/30' : '')
                                            ]"
                                        >
                                            <div class="flex justify-between items-center text-[11px] font-semibold text-slate-600 px-1">
                                                <span :class="dIdx === 0 ? 'text-rose-600 font-bold' : ''">{{ dayItem.day }}</span>
                                                <span v-if="dayItem.isToday" class="text-[9px] font-bold text-amber-700 bg-amber-100 px-1.5 py-0.2 rounded-full">Hari Ini</span>
                                            </div>

                                            <!-- Bar Event Hijau: Awal Perkuliahan -->
                                            <div
                                                v-if="dIdx === 0"
                                                @click="openEventDetail(calendarEvents[0])"
                                                class="absolute left-0 right-0 top-6 bg-[#00c853] hover:bg-[#00b248] text-white text-[10px] font-bold px-2 py-0.5 shadow-2xs whitespace-nowrap overflow-hidden text-ellipsis cursor-pointer z-10"
                                                style="width: 700%;"
                                                title="Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil"
                                            >
                                                Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil
                                            </div>

                                            <!-- Bar Event Oranye: UTS Ganjil (Mulai Selasa 10 s/d Sabtu 14) -->
                                            <div
                                                v-if="dIdx === 2"
                                                @click="openEventDetail(calendarEvents[1])"
                                                class="absolute left-0 right-0 top-12 bg-[#e67e22] hover:bg-[#d35400] text-white text-[10px] font-bold px-2 py-0.5 shadow-2xs whitespace-nowrap overflow-hidden text-ellipsis cursor-pointer z-20"
                                                style="width: 500%;"
                                                title="Ujian Tengah Semester Ganjil 2026/2027"
                                            >
                                                Ujian Tengah Semester Ganjil 2026/2027
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- ============================================== -->
                                    <!-- MINGGU 3 (15 s/d 21 Nov 2026)                  -->
                                    <!-- ============================================== -->
                                    <tr class="h-22 sm:h-24 align-top">
                                        <td
                                            v-for="(dayItem, dIdx) in calendarWeeks[2]"
                                            :key="`w3-${dIdx}`"
                                            class="border-r border-slate-200 p-1.5 relative group hover:bg-slate-50/50 transition-colors"
                                            :class="[
                                                dayItem.isToday ? 'bg-amber-50/80 ring-2 ring-amber-400' : (dayItem.isWeekend ? 'bg-slate-50/30' : '')
                                            ]"
                                        >
                                            <div class="flex justify-between items-center text-[11px] font-semibold text-slate-600 px-1">
                                                <span :class="dIdx === 0 ? 'text-rose-600 font-bold' : ''">{{ dayItem.day }}</span>
                                                <span v-if="dayItem.isToday" class="text-[9px] font-bold text-amber-700 bg-amber-100 px-1.5 py-0.2 rounded-full">Hari Ini</span>
                                            </div>

                                            <!-- Bar Event Hijau: Awal Perkuliahan -->
                                            <div
                                                v-if="dIdx === 0"
                                                @click="openEventDetail(calendarEvents[0])"
                                                class="absolute left-0 right-0 top-6 bg-[#00c853] hover:bg-[#00b248] text-white text-[10px] font-bold px-2 py-0.5 shadow-2xs whitespace-nowrap overflow-hidden text-ellipsis cursor-pointer z-10"
                                                style="width: 700%;"
                                                title="Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil"
                                            >
                                                Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil
                                            </div>

                                            <!-- Bar Event Oranye Lanjutan UTS (Minggu 15 s/d Kamis 19) -->
                                            <div
                                                v-if="dIdx === 0"
                                                @click="openEventDetail(calendarEvents[1])"
                                                class="absolute left-0 right-0 top-12 bg-[#e67e22] hover:bg-[#d35400] text-white text-[10px] font-bold px-2 py-0.5 shadow-2xs whitespace-nowrap overflow-hidden text-ellipsis cursor-pointer z-20"
                                                style="width: 500%;"
                                                title="Ujian Tengah Semester Ganjil 2026/2027"
                                            >
                                                Ujian Tengah Semester Ganjil 2026/2027
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- ============================================== -->
                                    <!-- MINGGU 4 (22 s/d 28 Nov 2026)                  -->
                                    <!-- ============================================== -->
                                    <tr class="h-20 sm:h-22 align-top">
                                        <td
                                            v-for="(dayItem, dIdx) in calendarWeeks[3]"
                                            :key="`w4-${dIdx}`"
                                            class="border-r border-slate-200 p-1.5 relative group hover:bg-slate-50/50 transition-colors"
                                            :class="[
                                                dayItem.day === 24 ? 'bg-amber-100/70 border-amber-300' : (dayItem.isWeekend ? 'bg-slate-50/30' : '')
                                            ]"
                                        >
                                            <div class="flex justify-between items-center text-[11px] font-semibold text-slate-600 px-1">
                                                <span :class="dIdx === 0 ? 'text-rose-600 font-bold' : (dayItem.day === 24 ? 'text-amber-900 font-black' : '')">{{ dayItem.day }}</span>
                                                <span v-if="dayItem.day === 24" class="text-[9px] font-black text-amber-900 bg-amber-300/80 px-1.5 py-0.2 rounded-full shadow-2xs">Hari Ini</span>
                                            </div>

                                            <!-- Bar Event Hijau: Awal Perkuliahan -->
                                            <div
                                                v-if="dIdx === 0"
                                                @click="openEventDetail(calendarEvents[0])"
                                                class="absolute left-0 right-0 top-6 bg-[#00c853] hover:bg-[#00b248] text-white text-[10px] font-bold px-2 py-0.5 shadow-2xs whitespace-nowrap overflow-hidden text-ellipsis cursor-pointer z-10"
                                                style="width: 700%;"
                                                title="Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil"
                                            >
                                                Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- ============================================== -->
                                    <!-- MINGGU 5 (29, 30 Nov & 1-5 Des 2026)           -->
                                    <!-- ============================================== -->
                                    <tr class="h-20 sm:h-22 align-top">
                                        <td
                                            v-for="(dayItem, dIdx) in calendarWeeks[4]"
                                            :key="`w5-${dIdx}`"
                                            class="border-r border-slate-200 p-1.5 relative group hover:bg-slate-50/50 transition-colors"
                                            :class="[
                                                !dayItem.isCurrentMonth ? 'bg-slate-50/60 text-slate-400' : (dayItem.isWeekend ? 'bg-slate-50/30' : '')
                                            ]"
                                        >
                                            <div class="flex justify-between items-center text-[11px] font-semibold text-slate-600 px-1">
                                                <span :class="[!dayItem.isCurrentMonth ? 'text-slate-400' : (dIdx === 0 ? 'text-rose-600 font-bold' : '')]">
                                                    {{ dayItem.day }}
                                                </span>
                                            </div>

                                            <!-- Bar Event Hijau: Awal Perkuliahan -->
                                            <div
                                                v-if="dIdx === 0"
                                                @click="openEventDetail(calendarEvents[0])"
                                                class="absolute left-0 right-0 top-6 bg-[#00c853] hover:bg-[#00b248] text-white text-[10px] font-bold px-2 py-0.5 shadow-2xs whitespace-nowrap overflow-hidden text-ellipsis cursor-pointer z-10"
                                                style="width: 700%;"
                                                title="Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil"
                                            >
                                                Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- ============================================== -->
                                    <!-- MINGGU 6 (6 s/d 12 Des 2026)                   -->
                                    <!-- ============================================== -->
                                    <tr class="h-20 sm:h-22 align-top">
                                        <td
                                            v-for="(dayItem, dIdx) in calendarWeeks[5]"
                                            :key="`w6-${dIdx}`"
                                            class="border-r border-slate-200 p-1.5 relative group hover:bg-slate-50/50 transition-colors"
                                            :class="[
                                                !dayItem.isCurrentMonth ? 'bg-slate-50/60 text-slate-400' : (dayItem.isWeekend ? 'bg-slate-50/30' : '')
                                            ]"
                                        >
                                            <div class="flex justify-between items-center text-[11px] font-semibold text-slate-600 px-1">
                                                <span class="text-slate-400">
                                                    {{ dayItem.day }}
                                                </span>
                                            </div>

                                            <!-- Bar Event Hijau: Awal Perkuliahan -->
                                            <div
                                                v-if="dIdx === 0"
                                                @click="openEventDetail(calendarEvents[0])"
                                                class="absolute left-0 right-0 top-6 bg-[#00c853] hover:bg-[#00b248] text-white text-[10px] font-bold px-2 py-0.5 shadow-2xs whitespace-nowrap overflow-hidden text-ellipsis cursor-pointer z-10"
                                                style="width: 700%;"
                                                title="Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil"
                                            >
                                                Awal Perkuliahan dan Kegiatan Kuliah untuk Semester Ganjil
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- ========================================================== -->
                        <!-- TAMPILAN 2: LIST VIEW (AGENDA TIMELINE KRONOLOGIS)         -->
                        <!-- ========================================================== -->
                        <div v-else-if="calendarViewMode === 'list'" class="space-y-3">
                            <div
                                v-for="ev in calendarEvents"
                                :key="ev.id"
                                @click="$emit('openEvent', ev)"
                                class="p-4 rounded-2xl border border-slate-200 bg-white hover:border-slate-300 hover:shadow-xs transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 cursor-pointer"
                            >
                                <div class="flex items-start gap-3.5">
                                    <div
                                        class="h-10 w-10 rounded-xl flex items-center justify-center font-bold text-white shrink-0 shadow-2xs text-sm"
                                        :style="{ backgroundColor: ev.color }"
                                    >
                                        📅
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-black text-slate-900">{{ ev.title }}</span>
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">
                                                {{ ev.category }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1">{{ ev.description }}</p>
                                    </div>
                                </div>

                                <div class="text-right shrink-0">
                                    <span class="font-mono font-bold text-xs text-slate-800 block">{{ ev.duration }}</span>
                                    <span class="text-[10px] text-slate-400">Tingkat: {{ ev.level }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan Warna / Legenda Kalender (Sesuai Standar Akademik) -->
                        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-bold text-slate-500 text-[11px] uppercase tracking-wider">Keterangan:</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="h-3 w-3 rounded-full bg-[#00c853]"></span>
                                    <span class="text-slate-700 font-medium">Perkuliahan Aktif</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="h-3 w-3 rounded-full bg-[#e67e22]"></span>
                                    <span class="text-slate-700 font-medium">Ujian Tengah Semester (UTS)</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="h-3 w-3 rounded-full bg-[#3498db]"></span>
                                    <span class="text-slate-700 font-medium">Registrasi &amp; BPP</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="h-3 w-3 rounded-full bg-[#e74c3c]"></span>
                                    <span class="text-slate-700 font-medium">Ujian Akhir Semester (UAS)</span>
                                </div>
                            </div>

                            <span class="text-[11px] text-slate-400 font-medium">
                                * SK Rektor UKRI No. 042/SK-REK/UKRI/VIII/2026
                            </span>
                        </div>
                    </div>
                </div>
</template>
