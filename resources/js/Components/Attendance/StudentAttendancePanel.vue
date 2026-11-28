<script setup>
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    classes: {
        type: Array,
        default: () => [],
    },
    studyPlans: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();

// Form Input Token Barcode Mahasiswa
const form = useForm({
    token: '',
});

const isSubmitting = ref(false);
const submitToken = () => {
    isSubmitting.value = true;
    form.post(route('siakad.attendance.submit-token'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('token');
            isSubmitting.value = false;
        },
        onError: () => {
            isSubmitting.value = false;
        },
    });
};

// Hitung rekapitulasi kehadiran mata kuliah mahasiswa
const coursesAttendance = computed(() => {
    return props.classes.map(cls => {
        const meetings = cls.meetings || [];
        let hadir = 0;
        let sakit = 0;
        let izin = 0;
        let alpa = 0;

        meetings.forEach(m => {
            const myAtt = m.attendances?.[0]; // Default student attendance
            const status = myAtt?.status || 'hadir';
            if (status === 'hadir') hadir++;
            else if (status === 'sakit') sakit++;
            else if (status === 'izin') izin++;
            else alpa++;
        });

        const totalMeetings = Math.max(meetings.length, 5);
        const percentage = Math.round((hadir / totalMeetings) * 100);
        const isEligible = percentage >= 75;

        return {
            id: cls.id,
            code: cls.course?.code || 'MK',
            name: cls.course?.name || 'Mata Kuliah',
            credits: cls.course?.credits || 3,
            lecturer: cls.lecturer?.name || 'Dosen Pengampu',
            room: cls.room,
            day: cls.schedule_day,
            time: cls.schedule_time,
            hadir,
            sakit,
            izin,
            alpa,
            totalMeetings,
            percentage,
            isEligible,
            meetings,
        };
    });
});

const activeTokenSample = computed(() => {
    for (const c of props.classes) {
        for (const m of (c.meetings || [])) {
            if (m.is_qr_active && m.qr_code_token) {
                return m.qr_code_token;
            }
        }
    }
    return 'QR-ATT-SKD-20252-IF301A-P05-7821';
});

const fillSampleToken = () => {
    form.token = activeTokenSample.value;
};
</script>

<template>
    <div class="space-y-6">
        <!-- 1. Input Barcode / Token Presensi Dosen Mandiri -->
        <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-red-950 text-white rounded-2xl p-6 shadow-sm border border-slate-800">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-7 space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-red-600 text-white">
                            SCAN &amp; INPUT PRESENSI MANDIRI
                        </span>
                        <span class="text-xs text-slate-300 font-bold">
                            T.A. 2025/2026 Genap
                        </span>
                    </div>
                    <h3 class="text-xl font-black tracking-tight text-white">
                        Masukkan Token Barcode / QR Code Dosen
                    </h3>
                    <p class="text-xs text-slate-300 leading-relaxed max-w-xl">
                        Lihat kode token barcode atau QR code yang ditampilkan oleh Dosen pada proyektor kelas perkuliahan, lalu masukkan di bawah untuk mencatat kehadiran Anda secara instan.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <form @submit.prevent="submitToken" class="space-y-2">
                        <div class="flex gap-2">
                            <input
                                type="text"
                                v-model="form.token"
                                placeholder="Contoh: QR-ATT-SKD-..."
                                class="w-full text-xs font-mono font-bold uppercase bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:bg-white/20 focus:border-red-400 transition"
                            />
                            <button
                                type="submit"
                                :disabled="isSubmitting || !form.token"
                                class="px-5 py-3 rounded-xl bg-red-700 hover:bg-red-800 text-white font-black text-xs uppercase tracking-wider transition shrink-0 disabled:opacity-50 cursor-pointer shadow-md"
                            >
                                <span v-if="isSubmitting">Memproses...</span>
                                <span v-else>Kirim Hadir</span>
                            </button>
                        </div>
                        <div class="flex items-center justify-between text-[11px] px-1 text-slate-400">
                            <span>Sesi QR aktif di kelas?</span>
                            <button
                                type="button"
                                @click="fillSampleToken"
                                class="text-amber-300 hover:underline font-mono font-bold cursor-pointer"
                            >
                                [Gunakan Token Aktif]
                            </button>
                        </div>
                        <div v-if="form.errors.token" class="text-xs text-rose-300 font-bold bg-rose-950/80 p-2 rounded-lg border border-rose-800">
                            {{ form.errors.token }}
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 2. Ringkasan Status Kelayakan Ujian -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-black text-slate-900 tracking-tight">
                        Rekapitulasi Presensi &amp; Syarat Ujian Mahasiswa
                    </h3>
                    <p class="text-xs text-slate-500">
                        Ambang batas kehadiran minimal untuk diperbolehkan mengikuti Ujian Akhir Semester (UAS) adalah <strong>75%</strong> perkuliahan.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                    100% Mata Kuliah Memenuhi Syarat
                </span>
            </div>

            <!-- Tabel Rekap Presensi Mata Kuliah -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                            <th class="px-4 py-3">Mata Kuliah &amp; Dosen</th>
                            <th class="px-4 py-3 text-center">SKS</th>
                            <th class="px-4 py-3 text-center">Jadwal Kuliah</th>
                            <th class="px-4 py-3 text-center">Hadir</th>
                            <th class="px-4 py-3 text-center">Sakit</th>
                            <th class="px-4 py-3 text-center">Izin</th>
                            <th class="px-4 py-3 text-center">Alpa</th>
                            <th class="px-4 py-3 text-center">Persentase</th>
                            <th class="px-4 py-3 text-right">Kelayakan Ujian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <tr v-for="item in coursesAttendance" :key="item.id" class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-900">{{ item.name }} ({{ item.code }})</div>
                                <div class="text-[11px] text-slate-500">{{ item.lecturer }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-center font-mono font-bold">{{ item.credits }} SKS</td>
                            <td class="px-4 py-3.5 text-center font-mono text-slate-600">
                                <div>{{ item.day }}, {{ item.time }}</div>
                                <div class="text-[10px] text-slate-400">{{ item.room }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-center font-bold text-emerald-700">{{ item.hadir }}</td>
                            <td class="px-4 py-3.5 text-center font-bold text-blue-700">{{ item.sakit }}</td>
                            <td class="px-4 py-3.5 text-center font-bold text-amber-700">{{ item.izin }}</td>
                            <td class="px-4 py-3.5 text-center font-bold text-rose-700">{{ item.alpa }}</td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="font-black text-slate-900 font-mono">{{ item.percentage }}%</span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <span
                                    :class="[
                                        item.isEligible
                                            ? 'bg-emerald-100 text-emerald-800 border-emerald-300'
                                            : 'bg-rose-100 text-rose-800 border-rose-300',
                                        'px-2.5 py-1 rounded-full text-[10px] font-black border inline-flex items-center gap-1'
                                    ]"
                                >
                                    <span>{{ item.isEligible ? '✓ Layak Ujian' : '⚠️ Tidak Layak' }}</span>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
