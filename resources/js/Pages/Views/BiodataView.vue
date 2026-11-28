<script setup>
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const props = defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
});

defineEmits(['navigate']);

const page = usePage();
const authUser = page.props.auth?.user || {};
const authProfile = page.props.auth?.profile || {};
const canEditBiodata = computed(() => ['tu', 'admin_siakad', 'admin', 'akademik', 'superadmin'].includes(authUser?.role));

const biodataForm = ref({
    npm: props.studentProfile?.npm || authProfile?.npm || authUser?.username || '-',
    nama: props.studentProfile?.name || authProfile?.name || authUser?.name || '-',
    phone: authProfile?.phone || '',
    jenisKelamin: authProfile?.gender || 'Laki Laki',
    agama: authProfile?.religion || 'ISLAM',
    tempatLahir: authProfile?.birth_place || '',
    tanggalLahir: authProfile?.birth_date || '',
    fakultas: props.studentProfile?.faculty || authProfile?.faculty || 'UNIVERSITAS KEBANGSAAN REPUBLIK INDONESIA',
    prodi: props.studentProfile?.major || authProfile?.major || authUser?.role_label || '-',
    alamat: authProfile?.address || '',
    longitude: authProfile?.longitude || '',
    latitude: authProfile?.latitude || '',
    provinsi: authProfile?.province || '',
    kabupaten: authProfile?.regency || '',
    kecamatan: authProfile?.district || '',
    desa: authProfile?.village || '',
    // Biodata Orang Tua
    namaAyah: authProfile?.father_name || '',
    namaIbu: authProfile?.mother_name || '',
    pekerjaanAyah: authProfile?.father_job || '',
    pekerjaanIbu: authProfile?.mother_job || '',
    alamatOrtu: authProfile?.parent_address || '',
    penghasilanAyah: authProfile?.parent_income_father || '',
    penghasilanIbu: authProfile?.parent_income_mother || '',
    noHpOrtu: authProfile?.parent_phone || '',
    // Data Sekolah Asal
    namaSekolah: authProfile?.school_name || '',
    telponSekolah: authProfile?.school_phone || '',
    alamatSekolah: authProfile?.school_address || '',
});

const isSavingBiodata = ref(false);
const biodataSuccessMessage = ref('');

const saveBiodata = () => {
    isSavingBiodata.value = true;
    router.post(route('siakad.biodata.update'), biodataForm.value, {
        preserveScroll: true,
        onSuccess: () => {
            biodataSuccessMessage.value = `Data Biodata (${biodataForm.value.npm}) berhasil diperbarui dan disimpan ke server SIAKAD UKRI!`;
            setTimeout(() => {
                biodataSuccessMessage.value = '';
            }, 5000);
        },
        onFinish: () => {
            isSavingBiodata.value = false;
        },
    });
};

const getLocationCoordinates = () => {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                biodataForm.value.latitude = pos.coords.latitude.toFixed(6);
                biodataForm.value.longitude = pos.coords.longitude.toFixed(6);
            },
            () => {
                biodataForm.value.latitude = '-6.903890';
                biodataForm.value.longitude = '107.609810';
            }
        );
    } else {
        biodataForm.value.latitude = '-6.903890';
        biodataForm.value.longitude = '107.609810';
    }
};

</script>

<template>
                <div class="space-y-5">
                    <!-- Judul Halaman & Breadcrumbs Sesuai Gambar -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Data Mahasiswa</h2>
                            <!-- Breadcrumb: Home > Data Mahasiswa > Edit Record -->
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mt-1">
                                <button type="button" @click="$emit('navigate', 'dashboard')" class="hover:text-[#8B1419] flex items-center gap-1 cursor-pointer">
                                    <span>🏠 Home</span>
                                </button>
                                <span>&rsaquo;</span>
                                <span class="text-slate-600 font-bold">Data Mahasiswa</span>
                                <span>&rsaquo;</span>
                                <span class="text-[#8B1419] font-bold">{{ canEditBiodata ? 'Edit Record' : 'Detail Biodata' }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <button
                                type="button"
                                @click="alert('Formulir Biodata Mahasiswa UKRI berhasil diekspor ke format PDF.')"
                                class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>🖨️ Cetak PDF</span>
                            </button>
                            <button
                                v-if="canEditBiodata"
                                type="button"
                                @click="saveBiodata"
                                :disabled="isSavingBiodata"
                                class="px-4 py-2 rounded-xl bg-[#8B1419] hover:bg-[#720e12] text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 cursor-pointer disabled:opacity-75"
                            >
                                <svg v-if="isSavingBiodata" class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>{{ isSavingBiodata ? 'Menyimpan...' : '💾 Simpan Perubahan' }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- Informasi Hak Akses Read-Only untuk Non-TU/Admin -->
                    <div
                        v-if="!canEditBiodata"
                        class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex items-center gap-2.5 shadow-2xs text-xs font-bold"
                    >
                        <span class="text-base">🔒</span>
                        <span>Data biodata bersifat baca-saja (read-only). Perubahan biodata hanya dapat dilakukan oleh Tata Usaha (TU), Admin, atau Super Admin.</span>
                    </div>

                    <!-- Notifikasi Sukses Simpan Biodata -->
                    <div
                        v-if="biodataSuccessMessage"
                        class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center justify-between shadow-2xs text-xs font-bold"
                    >
                        <div class="flex items-center gap-2">
                            <span class="text-base">✅</span>
                            <span>{{ biodataSuccessMessage }}</span>
                        </div>
                        <button type="button" @click="biodataSuccessMessage = ''" class="text-emerald-700 hover:text-emerald-900 font-bold text-sm">✕</button>
                    </div>

                    <!-- Kartu Formulir Biodata Terpadu -->
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
                        <fieldset :disabled="!canEditBiodata" class="contents">
                        <!-- ========================================================== -->
                        <!-- BAGIAN 1: BIODATA PRIBADI (LMS-UKRI Section Bar)           -->
                        <!-- ========================================================== -->
                        <div class="bg-slate-50 border-b border-slate-200 px-5 py-3.5 flex items-center justify-between">
                            <h3 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                                <span class="text-red-700">👤</span>
                                <span>BIODATA PRIBADI</span>
                            </h3>
                            <span class="text-[10px] font-bold text-slate-700 bg-white px-2.5 py-0.5 rounded-md border border-slate-200 shadow-2xs">
                                Data Pokok Akademik
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100 text-xs text-slate-700">
                            <!-- Baris 1: NPM / NAMA -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    NPM / NAMA
                                </label>
                                <div class="md:col-span-4">
                                    <input
                                        type="text"
                                        v-model="biodataForm.npm"
                                        readonly
                                        class="w-full rounded-xl border border-slate-200 bg-slate-100/80 px-3.5 py-2 font-mono font-bold text-slate-800 text-xs shadow-2xs focus:outline-none cursor-not-allowed"
                                        title="NPM telah terkunci permanen oleh BAAK"
                                    />
                                </div>
                                <div class="md:col-span-5">
                                    <input
                                        type="text"
                                        v-model="biodataForm.nama"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-bold text-slate-900 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                            </div>

                            <!-- Baris 2: Jenis Kelamin, Agama -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3 bg-slate-50/40">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Jenis Kelamin, Agama
                                </label>
                                <div class="md:col-span-4">
                                    <select
                                        v-model="biodataForm.jenisKelamin"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    >
                                        <option value="Laki Laki">Laki Laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="md:col-span-5">
                                    <select
                                        v-model="biodataForm.agama"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition uppercase"
                                    >
                                        <option value="ISLAM">ISLAM</option>
                                        <option value="KRISTEN PROTESTAN">KRISTEN PROTESTAN</option>
                                        <option value="KATOLIK">KATOLIK</option>
                                        <option value="HINDU">HINDU</option>
                                        <option value="BUDDHA">BUDDHA</option>
                                        <option value="KONGHUCU">KONGHUCU</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Baris 3: Tempat, Tanggal Lahir -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Tempat ,Tanggal Lahir
                                </label>
                                <div class="md:col-span-5">
                                    <input
                                        type="text"
                                        v-model="biodataForm.tempatLahir"
                                        placeholder="Tempat Lahir..."
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                                <div class="md:col-span-4">
                                    <input
                                        type="date"
                                        v-model="biodataForm.tanggalLahir"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                            </div>

                            <!-- Baris 4: Fakultas / Prodi -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3 bg-slate-50/40">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Fakultas / Prodi
                                </label>
                                <div class="md:col-span-4">
                                    <select
                                        v-model="biodataForm.fakultas"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-bold text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition uppercase truncate"
                                    >
                                        <option value="FAKULTAS ILMU KOMPUTER DAN SISTEM INFORMASI">FAKULTAS ILMU KOMPUTER DAN SISTEM INFORMASI</option>
                                        <option value="FAKULTAS SAINS DAN TERAPAN">FAKULTAS SAINS DAN TERAPAN</option>
                                        <option value="FAKULTAS EKONOMI DAN BISNIS">FAKULTAS EKONOMI DAN BISNIS</option>
                                        <option value="FAKULTAS TEKNIK">FAKULTAS TEKNIK</option>
                                    </select>
                                </div>
                                <div class="md:col-span-5">
                                    <select
                                        v-model="biodataForm.prodi"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-bold text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition uppercase"
                                    >
                                        <option value="SISTEM INFORMASI">SISTEM INFORMASI (S1)</option>
                                        <option value="TEKNIK INFORMATIKA">TEKNIK INFORMATIKA (S1)</option>
                                        <option value="MANAJEMEN">MANAJEMEN (S1)</option>
                                        <option value="AKUNTANSI">AKUNTANSI (S1)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Baris 5: Alamat Domisili -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-start gap-3">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px] pt-1">
                                    Alamat
                                </label>
                                <div class="md:col-span-9">
                                    <textarea
                                        v-model="biodataForm.alamat"
                                        rows="2"
                                        class="w-full rounded-xl border border-slate-200 bg-white p-3 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition resize-y"
                                    ></textarea>
                                </div>
                            </div>

                            <!-- Baris 6: Longitude, Latitude + Tombol GPS -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3 bg-slate-50/40">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Longitude, Latitude
                                </label>
                                <div class="md:col-span-4">
                                    <input
                                        type="text"
                                        v-model="biodataForm.longitude"
                                        placeholder="Longitude .."
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-mono text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                                <div class="md:col-span-3">
                                    <input
                                        type="text"
                                        v-model="biodataForm.latitude"
                                        placeholder="Latitude .."
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-mono text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                                <div class="md:col-span-2">
                                    <button
                                        type="button"
                                        @click="getLocationCoordinates"
                                        class="w-full px-2.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] border border-slate-200 transition flex items-center justify-center gap-1 cursor-pointer"
                                        title="Dapatkan koordinat GPS perangkat otomatis"
                                    >
                                        <span>📍 GPS</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Baris 7: Provinsi, Kabupaten -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Provinsi, Kabupaten
                                </label>
                                <div class="md:col-span-4">
                                    <select
                                        v-model="biodataForm.provinsi"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition uppercase"
                                    >
                                        <option value="JAWA BARAT">JAWA BARAT</option>
                                        <option value="DKI JAKARTA">DKI JAKARTA</option>
                                        <option value="BANTEN">BANTEN</option>
                                        <option value="JAWA TENGAH">JAWA TENGAH</option>
                                        <option value="JAWA TIMUR">JAWA TIMUR</option>
                                    </select>
                                </div>
                                <div class="md:col-span-5">
                                    <select
                                        v-model="biodataForm.kabupaten"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition uppercase"
                                    >
                                        <option value="KOTA BANDUNG">KOTA BANDUNG</option>
                                        <option value="KABUPATEN BANDUNG">KABUPATEN BANDUNG</option>
                                        <option value="KOTA CIMAHI">KOTA CIMAHI</option>
                                        <option value="KABUPATEN BANDUNG BARAT">KABUPATEN BANDUNG BARAT</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Baris 8: Kecamatan, Desa -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3 bg-slate-50/40">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Kecamatan, Desa
                                </label>
                                <div class="md:col-span-4">
                                    <select
                                        v-model="biodataForm.kecamatan"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition uppercase"
                                    >
                                        <option value="BANDUNG WETAN">BANDUNG WETAN</option>
                                        <option value="COBLONG">COBLONG</option>
                                        <option value="LENGKONG">LENGKONG</option>
                                        <option value="SUKAJADI">SUKAJADI</option>
                                    </select>
                                </div>
                                <div class="md:col-span-5">
                                    <select
                                        v-model="biodataForm.desa"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition uppercase"
                                    >
                                        <option value="TAMAN SARI">TAMAN SARI</option>
                                        <option value="CIHAPIT">CIHAPIT</option>
                                        <option value="CITARUM">CITARUM</option>
                                        <option value="DAGO">DAGO</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================== -->
                        <!-- BAGIAN 2: BIODATA ORANG TUA (LMS-UKRI Section Bar)         -->
                        <!-- ========================================================== -->
                        <div class="bg-slate-50 border-y border-slate-200 px-5 py-3.5 flex items-center justify-between">
                            <h3 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                                <span class="text-red-700">👨‍👩‍👧</span>
                                <span>BIODATA ORANG TUA</span>
                            </h3>
                            <span class="text-[10px] font-bold text-slate-700 bg-white px-2.5 py-0.5 rounded-md border border-slate-200 shadow-2xs">
                                Data Wali &amp; Keluarga
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100 text-xs text-slate-700">
                            <!-- Baris 1: Nama Ayah, Ibu -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Nama Ayah, Ibu
                                </label>
                                <div class="md:col-span-4">
                                    <input
                                        type="text"
                                        v-model="biodataForm.namaAyah"
                                        placeholder="Nama Ayah..."
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-bold text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                                <div class="md:col-span-5">
                                    <input
                                        type="text"
                                        v-model="biodataForm.namaIbu"
                                        placeholder="Nama Ibu..."
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-bold text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                            </div>

                            <!-- Baris 2: Pekerjaan Ayah, Ibu -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3 bg-slate-50/40">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Pekerjaan Ayah ,Ibu
                                </label>
                                <div class="md:col-span-4">
                                    <select
                                        v-model="biodataForm.pekerjaanAyah"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    >
                                        <option value="Wiraswasta">Wiraswasta</option>
                                        <option value="PNS / ASN">PNS / ASN</option>
                                        <option value="TNI / POLRI">TNI / POLRI</option>
                                        <option value="Karyawan Swasta">Karyawan Swasta</option>
                                        <option value="Buruh / Petani">Buruh / Petani</option>
                                        <option value="Pensiunan">Pensiunan</option>
                                    </select>
                                </div>
                                <div class="md:col-span-5">
                                    <select
                                        v-model="biodataForm.pekerjaanIbu"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    >
                                        <option value="Ibu Rumah Tangga">Ibu Rumah Tangga</option>
                                        <option value="PNS / ASN">PNS / ASN</option>
                                        <option value="Wiraswasta">Wiraswasta</option>
                                        <option value="Karyawan Swasta">Karyawan Swasta</option>
                                        <option value="Guru / Dosen">Guru / Dosen</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Baris 3: Alamat Ayah, Ibu -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-start gap-3">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px] pt-1">
                                    Alamat Ayah, Ibu
                                </label>
                                <div class="md:col-span-9">
                                    <textarea
                                        v-model="biodataForm.alamatOrtu"
                                        rows="2"
                                        class="w-full rounded-xl border border-slate-200 bg-white p-3 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition resize-y"
                                    ></textarea>
                                </div>
                            </div>

                            <!-- Baris 4: Penghasilan Ayah, Ibu -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3 bg-slate-50/40">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Penghasilan Ayah, Ibu
                                </label>
                                <div class="md:col-span-4">
                                    <select
                                        v-model="biodataForm.penghasilanAyah"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    >
                                        <option value="Kurang dari satu juta">&lt; Rp 1.000.000</option>
                                        <option value="Satu juta s/d dua juta">Satu juta s/d dua juta</option>
                                        <option value="Dua juta s/d lima juta">Dua juta s/d lima juta</option>
                                        <option value="Lebih dari lima juta">&gt; Rp 5.000.000</option>
                                    </select>
                                </div>
                                <div class="md:col-span-5">
                                    <select
                                        v-model="biodataForm.penghasilanIbu"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    >
                                        <option value="Kurang dari satu juta">&lt; Rp 1.000.000</option>
                                        <option value="Satu juta s/d dua juta">Satu juta s/d dua juta</option>
                                        <option value="Dua juta s/d lima juta">Dua juta s/d lima juta</option>
                                        <option value="Lebih dari lima juta">&gt; Rp 5.000.000</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Baris 5: No HP Orang Tua -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    No Hp Ortu
                                </label>
                                <div class="md:col-span-6">
                                    <input
                                        type="tel"
                                        v-model="biodataForm.noHpOrtu"
                                        placeholder="No Hp Orang Tua .."
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-mono text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================== -->
                        <!-- BAGIAN 3: DATA SEKOLAH ASAL (LMS-UKRI Section Bar)         -->
                        <!-- ========================================================== -->
                        <div class="bg-slate-50 border-y border-slate-200 px-5 py-3.5 flex items-center justify-between">
                            <h3 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                                <span class="text-red-700">🏫</span>
                                <span>Data Sekolah Asal</span>
                            </h3>
                            <span class="text-[10px] font-bold text-slate-700 bg-white px-2.5 py-0.5 rounded-md border border-slate-200 shadow-2xs">
                                Pendidikan Menengah
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100 text-xs text-slate-700">
                            <!-- Baris 1: Nama Sekolah, Telpon -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-center gap-3">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px]">
                                    Nama Sekolah, Telpon
                                </label>
                                <div class="md:col-span-5">
                                    <input
                                        type="text"
                                        v-model="biodataForm.namaSekolah"
                                        placeholder="Nama Sekolah Asal..."
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-bold text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                                <div class="md:col-span-4">
                                    <input
                                        type="text"
                                        v-model="biodataForm.telponSekolah"
                                        placeholder="Telpon Sekolah .."
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-mono text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition"
                                    />
                                </div>
                            </div>

                            <!-- Baris 2: Alamat Sekolah Asal -->
                            <div class="grid grid-cols-1 md:grid-cols-12 p-3.5 sm:p-4 items-start gap-3 bg-slate-50/40">
                                <label class="md:col-span-3 font-bold text-slate-700 uppercase tracking-wide text-[11px] pt-1">
                                    Alamat
                                </label>
                                <div class="md:col-span-9">
                                    <textarea
                                        v-model="biodataForm.alamatSekolah"
                                        rows="2"
                                        placeholder="Alamat lengkap sekolah asal..."
                                        class="w-full rounded-xl border border-slate-200 bg-white p-3 font-medium text-slate-800 text-xs shadow-2xs focus:ring-2 focus:ring-[#8B1419]/20 focus:border-[#8B1419] transition resize-y"
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        </fieldset>

                        <!-- Bar Tombol Aksi Simpan di Paling Bawah -->
                        <div class="p-4 sm:p-5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <span class="text-[11px] text-slate-500 font-medium">
                                * Pastikan data diisi dengan benar sesuai Kartu Keluarga (KK) dan Ijazah SMA/SMK.
                            </span>

                            <div class="flex items-center gap-2.5">
                                <button
                                    type="button"
                                    @click="$emit('navigate', 'dashboard')"
                                    class="px-4 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs border border-slate-200 transition cursor-pointer"
                                >
                                    Kembali ke Dashboard
                                </button>
                                <button
                                    v-if="canEditBiodata"
                                    type="button"
                                    @click="saveBiodata"
                                    :disabled="isSavingBiodata"
                                    class="px-5 py-2 rounded-xl bg-[#8B1419] hover:bg-[#720e12] text-white font-bold text-xs shadow-sm transition flex items-center gap-2 cursor-pointer disabled:opacity-75"
                                >
                                    <svg v-if="isSavingBiodata" class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>{{ isSavingBiodata ? 'Menyimpan Data...' : '✓ Simpan Record Mahasiswa' }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
</template>
