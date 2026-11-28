<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    studyPlans: {
        type: Array,
        default: () => [],
    },
    classes: {
        type: Array,
        default: () => [],
    },
    lecturers: {
        type: Array,
        default: () => [],
    },
    courses: {
        type: Array,
        default: () => [],
    },
    allUsers: {
        type: Array,
        default: () => [],
    },
    auditLogs: {
        type: Array,
        default: () => [],
    },
    academicPeriod: {
        type: Object,
        default: null,
    },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const showCreateUserModal = ref(false);

const newUserForm = ref({
    name: '',
    username: '',
    email: '',
    role: 'mahasiswa',
    password: 'password',
});

const submitCreateUser = () => {
    router.post(route('siakad.superadmin.users.store'), newUserForm.value, {
        preserveScroll: true,
        onSuccess: () => {
            showCreateUserModal.value = false;
            newUserForm.value = { name: '', username: '', email: '', role: 'mahasiswa', password: 'password' };
        },
    });
};

const handleImpersonate = (userId) => {
    router.post(route('siakad.superadmin.impersonate', userId), {
        reason: 'Pemeriksaan dan reproduksi masalah operasional oleh Superadmin',
    });
};

const handleOverrideUnlockPeriod = () => {
    if (!props.academicPeriod?.id) return;
    const reason = prompt('Masukkan alasan wajib Superadmin Override (akan tercatat di Audit Log):', 'Pembukaan darurat periode KRS/Penilaian');
    if (!reason || reason.trim().length < 5) return;
    router.post(route('siakad.superadmin.override.unlock'), {
        target_type: 'period',
        target_id: props.academicPeriod.id,
        reason,
    }, { preserveScroll: true });
};

const rolesList = [
    { key: 'superadmin', name: 'Super Administrator', badge: 'bg-red-100 text-red-900 border-red-300', count: 1, desc: 'Pemegang kendali tertinggi, pengelola akun UPT IT & override' },
    { key: 'akademik', name: 'Admin Akademik (BAAK)', badge: 'bg-amber-100 text-amber-900 border-amber-300', count: 1, desc: 'Kurikulum, periode KRS, koreksi presensi & validasi nilai' },
    { key: 'admin_siakad', name: 'Admin SIAKAD (Puskom)', badge: 'bg-purple-100 text-purple-900 border-purple-300', count: 1, desc: 'Master data, helpdesk tiket & permintaan akun ke Superadmin' },
    { key: 'tu', name: 'Tata Usaha (TU)', badge: 'bg-blue-100 text-blue-900 border-blue-300', count: 1, desc: 'Pelayanan surat nomor otomatis + QR & arsip administrasi' },
    { key: 'keuangan', name: 'Biro Keuangan (BPP)', badge: 'bg-emerald-100 text-emerald-900 border-emerald-300', count: 1, desc: 'Tagihan, pembayaran kuitansi otomatis & validasi dispensasi' },
    { key: 'admin_wr2', name: 'Admin WR II (Keuangan & Umum)', badge: 'bg-orange-100 text-orange-900 border-orange-300', count: 1, desc: 'Pemantauan tunggakan & persetujuan dispensasi Wakil Rektor 2' },
    { key: 'admin_wr3', name: 'Admin WR III (Kemahasiswaan)', badge: 'bg-teal-100 text-teal-900 border-teal-300', count: 1, desc: 'Statistik kemahasiswaan & pencarian NPM (read-only audit)' },
    { key: 'dosen', name: 'Dosen Pengampu & Wali', badge: 'bg-rose-100 text-rose-900 border-rose-300', count: computed(() => props.lecturers.length).value, desc: 'Pengajaran, perwalian ACC KRS, penilaian & penugasan Asdos' },
    { key: 'asisten_dosen', name: 'Asisten Dosen (Asdos)', badge: 'bg-cyan-100 text-cyan-900 border-cyan-300', count: 1, desc: 'Akses berbasis penugasan kelas: presensi & nilai draft' },
    { key: 'mahasiswa', name: 'Mahasiswa UKRI', badge: 'bg-indigo-100 text-indigo-900 border-indigo-300', count: computed(() => props.stats?.total_students || 9).value, desc: 'KRS online, scan QR presensi, KHS, dispensasi & layanan surat' },
];

const systemServices = [
    { name: 'REST API Gateway (Port 8001)', status: 'Online', latency: '24ms', uptime: '99.98%' },
    { name: 'LMS UKRI Synchronization (Port 8000)', status: 'Tersambung', latency: '38ms', uptime: '99.95%' },
    { name: 'Database SQLite / PostgreSQL Server', status: 'Optimal', latency: '4ms', uptime: '100%' },
    { name: 'Inertia.js v2 Single Page Application', status: 'Aktif', latency: '12ms', uptime: '100%' },
];

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        api: 'siakad.api-gateway',
        jadwal: 'siakad.jadwal',
        kalender_akademik: 'siakad.kalender-akademik',
        perwalian: 'siakad.perwalian',
    };
    if (routeMap[menuKey] && typeof route === 'function') {
        router.visit(route(routeMap[menuKey]));
    }
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="dashboard"
            menu-title="Dashboard Super Administrator"
            header-badge="SUPER ADMINISTRATOR • SIAKAD UKRI"
            header-subtitle="Pusat Kendali Sistem Informasi Akademik & Integrasi Lintas 8 Role UKRI"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-red-900 via-red-800 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                Universal Control Panel
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Semua Sub-sistem Berjalan Normal
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Selamat Datang, Super Administrator
                        </h2>
                        <p class="text-xs sm:text-sm text-red-100 leading-relaxed">
                            Anda memiliki izin akses universal tingkat tertinggi di SIAKAD UKRI. Dari panel ini Anda dapat memantau seluruh modul akademik, status operasional 8 peran, integrasi REST API Gateway ke LMS UKRI, serta rekam jejak sinkronisasi nilai mahasiswa.
                        </p>
                    </div>
                </div>

                <!-- Metric Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Metric 1: Total Mahasiswa -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-sm transition">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Total Mahasiswa</span>
                            <span class="text-xl">🎓</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ stats.total_students || 9 }}</span>
                            <span class="text-xs font-bold text-slate-500">Mahasiswa Aktif</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            {{ stats.approved_krs || 0 }} Mahasiswa telah disetujui KRS
                        </p>
                    </div>

                    <!-- Metric 2: Dosen Pengampu & Wali -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-sm transition">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Dosen Pengampu & Wali</span>
                            <span class="text-xl">👨‍🏫</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ stats.total_lecturers || lecturers.length || 4 }}</span>
                            <span class="text-xs font-bold text-slate-500">Dosen NIDN/NIP</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            100% Dosen Wali aktif membimbing
                        </p>
                    </div>

                    <!-- Metric 3: Kelas Perkuliahan -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-sm transition">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Roster Kelas Aktif</span>
                            <span class="text-xl">🏛️</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ stats.total_classes || classes.length || 8 }}</span>
                            <span class="text-xs font-bold text-slate-500">Kelas Genap</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            {{ stats.total_courses || courses.length || 8 }} Mata Kuliah Ditawarkan
                        </p>
                    </div>

                    <!-- Metric 4: API Gateway -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs hover:shadow-sm transition">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">REST API Gateway</span>
                            <span class="text-xl">⚡</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">ONLINE</span>
                            <span class="text-xs font-bold text-slate-500">X-API-KEY</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Terhubung ke LMS UKRI Port 8000
                        </p>
                    </div>
                </div>

                <!-- 8-Role Ecosystem Overview -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-black text-slate-900 tracking-tight">
                                Ekosistem 10 Peran (Multi-Role PRD) SIAKAD UKRI
                            </h3>
                            <p class="text-xs text-slate-500">
                                Pengelola akun tunggal oleh Superadmin (UPT IT) beserta dukungan Multi-Role &amp; Asdos berbasis penugasan.
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button
                                type="button"
                                @click="showCreateUserModal = true"
                                class="px-3 py-1.5 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-black cursor-pointer"
                            >
                                + Buat Akun Baru
                            </button>
                            <button
                                type="button"
                                @click="handleOverrideUnlockPeriod"
                                class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-black cursor-pointer"
                            >
                                🔓 Override Buka Periode
                            </button>
                        </div>
                    </div>

                    <div class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div
                            v-for="role in rolesList"
                            :key="role.key"
                            class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-red-200 transition space-y-2.5"
                        >
                            <div class="flex items-center justify-between">
                                <span :class="['px-2 py-0.5 rounded text-[10px] font-black border uppercase', role.badge]">
                                    {{ role.key }}
                                </span>
                                <span class="text-xs font-bold font-mono text-slate-500">
                                    {{ role.count }} Akun
                                </span>
                            </div>
                            <div>
                                <h4 class="text-xs font-black text-slate-800">{{ role.name }}</h4>
                                <p class="text-[11px] text-slate-500 leading-snug mt-1">{{ role.desc }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Server Services & Quick API Diagnostics -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Service Health Table -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h3 class="text-sm font-black text-slate-900 tracking-tight">
                                Status Layanan & Mikro-Infrastruktur
                            </h3>
                            <span class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
                                Health Check: OK
                            </span>
                        </div>
                        <div class="divide-y divide-slate-100">
                            <div
                                v-for="(srv, idx) in systemServices"
                                :key="idx"
                                class="py-3 flex items-center justify-between text-xs"
                            >
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <span class="font-bold text-slate-800">{{ srv.name }}</span>
                                </div>
                                <div class="flex items-center gap-4 text-slate-500 font-mono text-[11px]">
                                    <span>Latency: <strong class="text-slate-800">{{ srv.latency }}</strong></span>
                                    <span>Uptime: <strong class="text-slate-800">{{ srv.uptime }}</strong></span>
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-sans font-bold text-[10px]">
                                        {{ srv.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Control Actions -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-4">
                        <h3 class="text-sm font-black text-slate-900 tracking-tight border-b border-slate-100 pb-3">
                            Aksi Cepat Administrator
                        </h3>
                        <div class="space-y-2.5">
                            <Link
                                :href="route('siakad.api-gateway')"
                                class="w-full flex items-center justify-between p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 font-bold text-xs transition"
                            >
                                <span class="flex items-center gap-2">
                                    <span>⚡</span>
                                    <span>Live Tester API Gateway</span>
                                </span>
                                <span>&rarr;</span>
                            </Link>

                            <Link
                                :href="route('siakad.perwalian')"
                                class="w-full flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition"
                            >
                                <span class="flex items-center gap-2">
                                    <span>📋</span>
                                    <span>Monitoring Perwalian & ACC KRS</span>
                                </span>
                                <span>&rarr;</span>
                            </Link>

                            <Link
                                :href="route('siakad.kalender-akademik')"
                                class="w-full flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition"
                            >
                                <span class="flex items-center gap-2">
                                    <span>📅</span>
                                    <span>Kalender Akademik Terpadu</span>
                                </span>
                                <span>&rarr;</span>
                            </Link>
                        </div>
                    </div>
                </div>
                <!-- Manajemen Akun & Impersonate + Audit Log (PRD 8.1) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                        <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-2">
                            Daftar Akun Pengguna &amp; Recovery Tools (Impersonate)
                        </h3>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 text-xs">
                            <div v-for="u in allUsers" :key="u.id" class="py-2.5 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 truncate">{{ u.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ u.username }} &bull; {{ u.role_label }}</div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button
                                        v-if="!u.deleted_at && u.role !== 'superadmin'"
                                        type="button"
                                        @click="handleImpersonate(u.id)"
                                        class="px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold text-[10px] cursor-pointer"
                                    >
                                        🕵️ Impersonate
                                    </button>
                                    <button
                                        v-if="u.deleted_at"
                                        type="button"
                                        @click="router.post(route('siakad.superadmin.users.restore', u.id))"
                                        class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-900 font-bold text-[10px] cursor-pointer"
                                    >
                                        ♻️ Restore
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                        <h3 class="text-sm font-black text-slate-900 border-b border-slate-100 pb-2">
                            Immutable Audit Log Terkini
                        </h3>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 text-xs">
                            <div v-for="log in auditLogs" :key="log.id" class="py-2.5 space-y-0.5">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono font-black text-red-700 text-[11px]">{{ log.action }}</span>
                                    <span class="text-[10px] font-mono text-slate-400">{{ String(log.created_at).slice(0, 19).replace('T', ' ') }}</span>
                                </div>
                                <div class="text-slate-700 font-semibold">{{ log.actor_name }} ({{ log.actor_role }})</div>
                                <div v-if="log.reason" class="text-[11px] text-slate-500 italic">Alasan: {{ log.reason }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>

        <!-- Modal Buat Akun Baru (UPT IT / Superadmin) -->
        <div v-if="showCreateUserModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 space-y-4 shadow-2xl">
                <h3 class="text-base font-black text-slate-900">Buat Akun Baru (Otoritas Superadmin)</h3>
                <div class="space-y-3 text-xs">
                    <input v-model="newUserForm.name" type="text" placeholder="Nama Lengkap" class="w-full rounded-xl border-slate-300 text-xs" />
                    <input v-model="newUserForm.username" type="text" placeholder="Username / NPM / NIP" class="w-full rounded-xl border-slate-300 text-xs font-mono" />
                    <input v-model="newUserForm.email" type="email" placeholder="Email UKRI" class="w-full rounded-xl border-slate-300 text-xs" />
                    <select v-model="newUserForm.role" class="w-full rounded-xl border-slate-300 text-xs font-bold">
                        <option v-for="r in rolesList" :key="r.key" :value="r.key">{{ r.name }}</option>
                    </select>
                    <input v-model="newUserForm.password" type="password" placeholder="Password Awal" class="w-full rounded-xl border-slate-300 text-xs" />
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="showCreateUserModal = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="button" @click="submitCreateUser" class="px-4 py-2 rounded-xl bg-red-700 text-white text-xs font-black cursor-pointer">Simpan Akun</button>
                </div>
            </div>
        </div>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
