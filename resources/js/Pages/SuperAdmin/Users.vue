<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    allUsers: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const showUserModal = ref(false);
const isEditing = ref(false);
const editingUserId = ref(null);
const activeModalTab = ref('account');
const search = ref('');

const defaultForm = () => ({
    name: '',
    username: '',
    email: '',
    phone: '',
    role: 'mahasiswa',
    scope_level: 'global',
    scope_faculty: '',
    scope_department: '',
    password: 'password',
    gender: 'Laki Laki',
    religion: 'ISLAM',
    birth_place: '',
    birth_date: '',
    faculty: 'FAKULTAS ILMU KOMPUTER DAN SISTEM INFORMASI',
    department: 'SISTEM INFORMASI',
    entry_year: 2024,
    semester: 1,
    address: '',
    longitude: '',
    latitude: '',
    province: '',
    regency: '',
    district: '',
    village: '',
    father_name: '',
    mother_name: '',
    father_job: '',
    mother_job: '',
    parent_address: '',
    parent_income_father: '',
    parent_income_mother: '',
    parent_phone: '',
    school_name: '',
    school_phone: '',
    school_address: '',
});

const userForm = ref(defaultForm());

const roleOptions = [
    { key: 'superadmin', label: 'Super Administrator' },
    { key: 'akademik', label: 'Admin Akademik (BAAK)' },
    { key: 'admin_siakad', label: 'Admin SIAKAD (Puskom)' },
    { key: 'tu', label: 'Tata Usaha (TU)' },
    { key: 'keuangan', label: 'Bagian Keuangan' },
    { key: 'admin_wr2', label: 'Admin WR II (Keuangan & Umum)' },
    { key: 'admin_wr3', label: 'Admin WR III (Kemahasiswaan)' },
    { key: 'dosen', label: 'Dosen Pengampu' },
    { key: 'asisten_dosen', label: 'Asisten Dosen (Asdos)' },
    { key: 'mahasiswa', label: 'Mahasiswa' },
];

const modalTabs = [
    { key: 'account', label: '1. Akun & Peran' },
    { key: 'biodata', label: '2. Biodata & Akademik' },
    { key: 'address', label: '3. Alamat & Domisili' },
    { key: 'family', label: '4. Orang Tua & Sekolah' },
];

const openCreateModal = () => {
    isEditing.value = false;
    editingUserId.value = null;
    activeModalTab.value = 'account';
    userForm.value = defaultForm();
    showUserModal.value = true;
};

const openEditModal = (u) => {
    isEditing.value = true;
    editingUserId.value = u.id;
    activeModalTab.value = 'account';
    userForm.value = {
        ...defaultForm(),
        name: u.name || '',
        username: u.username || '',
        email: u.email || '',
        phone: u.phone || '',
        role: u.role || 'mahasiswa',
        scope_level: u.scope_level || 'global',
        scope_faculty: u.scope_faculty || '',
        scope_department: u.scope_department || '',
        password: '',
        gender: u.gender || 'Laki Laki',
        religion: u.religion || 'ISLAM',
        birth_place: u.birth_place || '',
        birth_date: u.birth_date ? String(u.birth_date).slice(0, 10) : '',
        faculty: u.faculty || '',
        department: u.department || '',
        entry_year: u.entry_year || 2024,
        semester: u.semester || 1,
        address: u.address || '',
        longitude: u.longitude || '',
        latitude: u.latitude || '',
        province: u.province || '',
        regency: u.regency || '',
        district: u.district || '',
        village: u.village || '',
        father_name: u.father_name || '',
        mother_name: u.mother_name || '',
        father_job: u.father_job || '',
        mother_job: u.mother_job || '',
        parent_address: u.parent_address || '',
        parent_income_father: u.parent_income_father || '',
        parent_income_mother: u.parent_income_mother || '',
        parent_phone: u.parent_phone || '',
        school_name: u.school_name || '',
        school_phone: u.school_phone || '',
        school_address: u.school_address || '',
    };
    showUserModal.value = true;
};

const submitUserForm = () => {
    if (isEditing.value && editingUserId.value) {
        router.put(route('siakad.superadmin.users.update', editingUserId.value), userForm.value, {
            preserveScroll: true,
            onSuccess: () => {
                showUserModal.value = false;
            },
        });
        return;
    }

    router.post(route('siakad.superadmin.users.store'), userForm.value, {
        preserveScroll: true,
        onSuccess: () => {
            showUserModal.value = false;
            userForm.value = defaultForm();
        },
    });
};

const handleImpersonate = (userId) => {
    router.post(route('siakad.superadmin.impersonate', userId), {
        reason: 'Reproduksi dan penanganan masalah pengguna oleh Superadmin',
    });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="superadmin_users"
            menu-title="Manajemen Pengguna & Biodata Akun"
            header-badge="UPT IT • PENGELOLA AKUN TUNGGAL"
            header-subtitle="Buat, lengkapi biodata, nonaktifkan, pulihkan soft-delete, dan impersonate akun lintas 10 role SIAKAD UKRI"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-black text-slate-900">Daftar Seluruh Akun SIAKAD ({{ allUsers.length }})</h2>
                        <p class="text-xs text-slate-500">Data akun dan biodata lengkap dikelola terpusat oleh Superadmin (UPT IT).</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Cari nama / username..."
                            class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs"
                        />
                        <button
                            type="button"
                            @click="openCreateModal"
                            class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-black cursor-pointer shrink-0"
                        >
                            + Buat Akun Baru
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">Nama &amp; Kontak</th>
                                <th class="px-5 py-3">Username / NPM / NIP</th>
                                <th class="px-5 py-3">Fakultas / Prodi</th>
                                <th class="px-5 py-3">Peran Aktif &amp; Multi-Role</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi Superadmin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr
                                v-for="u in allUsers.filter(x => !search || x.name.toLowerCase().includes(search.toLowerCase()) || x.username.toLowerCase().includes(search.toLowerCase()))"
                                :key="u.id"
                                class="hover:bg-slate-50/70"
                            >
                                <td class="px-5 py-3">
                                    <div class="font-bold text-slate-900">{{ u.name }}</div>
                                    <div class="text-[11px] text-slate-500 font-mono">{{ u.email }}</div>
                                    <div v-if="u.phone" class="text-[10px] text-slate-400">HP: {{ u.phone }}</div>
                                </td>
                                <td class="px-5 py-3 font-mono font-bold text-slate-700">{{ u.username }}</td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-slate-700">{{ u.department || '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ u.faculty || 'UKRI' }}</div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="r in (u.available_roles || [{ key: u.role, label: u.role_label }])"
                                            :key="r.key"
                                            class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-bold text-[10px] border border-slate-200"
                                        >
                                            {{ r.label }}
                                        </span>
                                        <span v-if="u.scope_level && u.scope_level !== 'global'" class="px-2 py-0.5 rounded bg-teal-50 text-teal-800 font-bold text-[10px] border border-teal-200">
                                            {{ u.scope_label }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <span v-if="u.deleted_at" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Soft Deleted</span>
                                    <span v-else-if="u.is_active === false" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Nonaktif</span>
                                    <span v-else class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                                </td>
                                <td class="px-5 py-3 text-right space-x-1.5 whitespace-nowrap">
                                    <template v-if="!u.deleted_at">
                                        <button
                                            type="button"
                                            @click="openEditModal(u)"
                                            class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-800 font-bold text-[11px] cursor-pointer border border-blue-200"
                                        >
                                            ✏️ Edit Biodata
                                        </button>
                                        <button
                                            v-if="u.role !== 'superadmin'"
                                            type="button"
                                            @click="handleImpersonate(u.id)"
                                            class="px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold text-[11px] cursor-pointer"
                                        >
                                            🕵️ Impersonate
                                        </button>
                                        <button
                                            type="button"
                                            @click="router.post(route('siakad.superadmin.users.toggle', u.id))"
                                            class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] cursor-pointer"
                                        >
                                            {{ u.is_active === false ? 'Aktifkan' : 'Nonaktifkan' }}
                                        </button>
                                        <button
                                            v-if="u.role !== 'superadmin'"
                                            type="button"
                                            @click="router.delete(route('siakad.superadmin.users.delete', u.id))"
                                            class="px-2.5 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 font-bold text-[11px] cursor-pointer"
                                        >
                                            Hapus
                                        </button>
                                    </template>
                                    <button
                                        v-else
                                        type="button"
                                        @click="router.post(route('siakad.superadmin.users.restore', u.id))"
                                        class="px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-900 font-bold text-[11px] cursor-pointer"
                                    >
                                        ♻️ Pulihkan
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>

        <div v-if="showUserModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-2xl w-full p-6 space-y-4 shadow-2xl my-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-black text-slate-900">
                            {{ isEditing ? `Edit Akun & Biodata: ${userForm.name}` : 'Buat Akun & Biodata Pengguna Baru' }}
                        </h3>
                        <p class="text-[11px] text-slate-500">Lengkapi data akun dan biodata sesuai standar formulir SIAKAD UKRI.</p>
                    </div>
                    <button type="button" @click="showUserModal = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
                </div>

                <!-- Tab Navigation -->
                <div class="flex flex-wrap gap-1.5 border-b border-slate-200 pb-2">
                    <button
                        v-for="tab in modalTabs"
                        :key="tab.key"
                        type="button"
                        @click="activeModalTab = tab.key"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                        :class="activeModalTab === tab.key ? 'bg-red-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    >
                        {{ tab.label }}
                    </button>
                </div>

                <!-- Tab 1: Akun & Peran -->
                <div v-show="activeModalTab === 'account'" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Lengkap *</label>
                        <input v-model="userForm.name" type="text" placeholder="Nama Lengkap" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Username / NPM / NIP *</label>
                        <input v-model="userForm.username" type="text" placeholder="Username / NPM / NIP" class="w-full rounded-xl border-slate-300 text-xs font-mono" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Email UKRI *</label>
                        <input v-model="userForm.email" type="email" placeholder="Email UKRI" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">No. HP / WhatsApp</label>
                        <input v-model="userForm.phone" type="text" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ isEditing ? 'Password Baru (opsional)' : 'Password Awal *' }}</label>
                        <input v-model="userForm.password" type="password" :placeholder="isEditing ? 'Kosongkan jika tidak diubah' : 'Password Awal'" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Peran Utama *</label>
                        <select v-model="userForm.role" class="w-full rounded-xl border-slate-300 text-xs font-bold">
                            <option v-for="r in roleOptions" :key="r.key" :value="r.key">{{ r.label }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Lingkup Akses Data</label>
                        <select v-model="userForm.scope_level" class="w-full rounded-xl border-slate-300 text-xs font-bold">
                            <option value="global">Global (Semua)</option>
                            <option value="faculty">Per Fakultas (TU Fakultas)</option>
                            <option value="department">Per Prodi (TU Prodi)</option>
                        </select>
                    </div>
                    <div v-if="userForm.scope_level === 'faculty'" class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Lingkup Fakultas</label>
                        <input v-model="userForm.scope_faculty" type="text" placeholder="Nama Fakultas (mis. Fakultas Teknik dan Ilmu Komputer)" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div v-if="userForm.scope_level === 'department'" class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Lingkup Program Studi</label>
                        <input v-model="userForm.scope_department" type="text" placeholder="Nama Prodi (mis. Informatika)" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                </div>

                <!-- Tab 2: Biodata & Akademik -->
                <div v-show="activeModalTab === 'biodata'" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Jenis Kelamin</label>
                        <select v-model="userForm.gender" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="Laki Laki">Laki Laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Agama</label>
                        <select v-model="userForm.religion" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="ISLAM">ISLAM</option>
                            <option value="KRISTEN">KRISTEN</option>
                            <option value="KATOLIK">KATOLIK</option>
                            <option value="HINDU">HINDU</option>
                            <option value="BUDDHA">BUDDHA</option>
                            <option value="KONGHUCU">KONGHUCU</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Tempat Lahir</label>
                        <input v-model="userForm.birth_place" type="text" placeholder="Kota Lahir" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Lahir</label>
                        <input v-model="userForm.birth_date" type="date" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Fakultas</label>
                        <input v-model="userForm.faculty" type="text" placeholder="Nama Fakultas" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Program Studi / Unit</label>
                        <input v-model="userForm.department" type="text" placeholder="Program Studi / Unit Kerja" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun Angkatan</label>
                        <input v-model.number="userForm.entry_year" type="number" placeholder="2024" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Semester Aktif</label>
                        <input v-model.number="userForm.semester" type="number" min="1" max="16" placeholder="1" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                </div>

                <!-- Tab 3: Alamat & Domisili -->
                <div v-show="activeModalTab === 'address'" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Alamat Lengkap</label>
                        <textarea v-model="userForm.address" rows="2" placeholder="Jalan, RT/RW, Nomor Rumah" class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Provinsi</label>
                        <input v-model="userForm.province" type="text" placeholder="JAWA BARAT" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Kabupaten / Kota</label>
                        <input v-model="userForm.regency" type="text" placeholder="KOTA BANDUNG" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Kecamatan</label>
                        <input v-model="userForm.district" type="text" placeholder="BANDUNG WETAN" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Kelurahan / Desa</label>
                        <input v-model="userForm.village" type="text" placeholder="TAMAN SARI" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Latitude</label>
                        <input v-model="userForm.latitude" type="text" placeholder="-6.903890" class="w-full rounded-xl border-slate-300 text-xs font-mono" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Longitude</label>
                        <input v-model="userForm.longitude" type="text" placeholder="107.609810" class="w-full rounded-xl border-slate-300 text-xs font-mono" />
                    </div>
                </div>

                <!-- Tab 4: Orang Tua & Sekolah Asal -->
                <div v-show="activeModalTab === 'family'" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Ayah</label>
                        <input v-model="userForm.father_name" type="text" placeholder="Nama Lengkap Ayah" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Ibu</label>
                        <input v-model="userForm.mother_name" type="text" placeholder="Nama Lengkap Ibu" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Pekerjaan Ayah</label>
                        <input v-model="userForm.father_job" type="text" placeholder="Pekerjaan Ayah" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Pekerjaan Ibu</label>
                        <input v-model="userForm.mother_job" type="text" placeholder="Pekerjaan Ibu" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Penghasilan Ayah</label>
                        <input v-model="userForm.parent_income_father" type="text" placeholder="Rentang penghasilan" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Penghasilan Ibu</label>
                        <input v-model="userForm.parent_income_mother" type="text" placeholder="Rentang penghasilan" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">No. HP Orang Tua</label>
                        <input v-model="userForm.parent_phone" type="text" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Alamat Orang Tua</label>
                        <input v-model="userForm.parent_address" type="text" placeholder="Alamat domisili orang tua" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div class="sm:col-span-2 border-t border-slate-100 pt-2 mt-1">
                        <p class="text-[11px] font-black text-slate-700 mb-2">Data Sekolah Asal</p>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Sekolah Asal</label>
                        <input v-model="userForm.school_name" type="text" placeholder="SMAN 1 Bandung" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Telepon Sekolah</label>
                        <input v-model="userForm.school_phone" type="text" placeholder="(022) xxxxxxx" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Alamat Sekolah Asal</label>
                        <input v-model="userForm.school_address" type="text" placeholder="Alamat lengkap sekolah" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showUserModal = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="button" @click="submitUserForm" class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-black cursor-pointer">
                        {{ isEditing ? 'Simpan Perubahan Biodata' : 'Simpan Akun & Biodata' }}
                    </button>
                </div>
            </div>
        </div>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
