<script setup>
import { ref } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    captchaSvg: {
        type: String,
        required: true,
    },
});

const form = useForm({
    username: '',
    password: '',
    captcha: '',
    remember: false,
});

const showPassword = ref(false);
const captchaMarkup = ref(props.captchaSvg);
const isRefreshingCaptcha = ref(false);
const showHelpModal = ref(false);
const showDemoDrawer = ref(false);

const refreshCaptcha = async () => {
    if (isRefreshingCaptcha.value) {
        return;
    }
    isRefreshingCaptcha.value = true;
    try {
        const response = await axios.get(route('captcha.refresh'));
        if (response.data?.captchaSvg) {
            captchaMarkup.value = response.data.captchaSvg;
            form.captcha = '';
        }
    } catch (e) {
        console.error('Gagal memuat captcha baru:', e);
    } finally {
        isRefreshingCaptcha.value = false;
    }
};

const submit = () => {
    form.post(route('login.post'), {
        onFinish: () => {
            form.reset('password');
            refreshCaptcha();
        },
    });
};

const fillDemo = (role) => {
    const map = {
        superadmin: 'superadmin',
        akademik: 'akademik',
        admin: 'admin',
        tu: 'tu',
        keuangan: 'keuangan',
        wr2: 'wr2',
        wr3: 'wr3',
        dosen: '198503122010121002',
        asdos: 'asdos',
        mahasiswa: '20241320009',
    };
    form.username = map[role] || '20241320009';
    form.password = 'password';
    showDemoDrawer.value = false;
};
</script>

<template>
    <div class="relative min-h-screen w-full flex flex-col justify-between items-center bg-slate-100 font-sans overflow-x-hidden selection:bg-red-800 selection:text-white">
        <Head title="Login - SIAKAD UKRI" />

        <!-- Latar Belakang Foto Kampus UKRI -->
        <div
            class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-all"
            style="background-image: url('/images/ukri-bg-clean.jpg');"
        ></div>

        <!-- Lapisan Faded White Overlay Sesuai Tampilan Asli -->
        <div class="absolute inset-0 bg-white/70 backdrop-blur-[0.5px]"></div>

        <!-- Gradasi Lembut Bagian Atas dan Bawah -->
        <div class="absolute inset-x-0 top-0 h-44 bg-gradient-to-b from-white/95 via-white/50 to-transparent pointer-events-none"></div>
        <div class="absolute inset-x-0 bottom-0 h-44 bg-gradient-to-t from-white/95 via-white/60 to-transparent pointer-events-none"></div>

        <!-- Header Bar Kecil / Navigasi Atas (Pemberitahuan Demo Opsional) -->
        <header class="relative z-20 w-full px-4 pt-3 flex justify-end items-center max-w-5xl mx-auto">
            <!-- Quick Demo Helper -->
            <div class="relative">
                <button
                    type="button"
                    @click="showDemoDrawer = !showDemoDrawer"
                    class="inline-flex items-center gap-1 text-xs font-bold text-red-900 bg-white/90 hover:bg-white border border-red-200 px-3 py-1.5 rounded-full shadow-2xs transition"
                >
                    <span>⚡ Akun Demo</span>
                    <svg class="w-3 h-3 transition-transform" :class="{ 'rotate-180': showDemoDrawer }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Dropdown Akun Demo -->
                <div
                    v-if="showDemoDrawer"
                    class="absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border border-slate-200 p-3 z-50 text-left"
                >
                    <div class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-2 px-1">
                        Pilih Akun Demo (Password: password)
                    </div>
                    <div class="space-y-1.5">
                        <button
                            type="button"
                            @click="fillDemo('mahasiswa')"
                            class="w-full text-left p-2 rounded-xl hover:bg-red-50 text-xs transition border border-transparent hover:border-red-100 flex items-center justify-between"
                        >
                            <div>
                                <span class="font-bold text-slate-800 block">Mahasiswa Utama</span>
                                <span class="text-[10px] text-slate-500 font-mono">NPM: 2210631170000</span>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Mhs</span>
                        </button>

                        <button
                            type="button"
                            @click="fillDemo('dosen')"
                            class="w-full text-left p-2 rounded-xl hover:bg-red-50 text-xs transition border border-transparent hover:border-red-100 flex items-center justify-between"
                        >
                            <div>
                                <span class="font-bold text-slate-800 block">Dr. Ir. Ahmad Fauzi</span>
                                <span class="text-[10px] text-slate-500 font-mono">NIP: 198503122010121002</span>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-100 text-blue-800">Dosen</span>
                        </button>

                        <button
                            type="button"
                            @click="fillDemo('admin')"
                            class="w-full text-left p-2 rounded-xl hover:bg-red-50 text-xs transition border border-transparent hover:border-red-100 flex items-center justify-between"
                        >
                            <div>
                                <span class="font-bold text-slate-800 block">Admin SIAKAD</span>
                                <span class="text-[10px] text-slate-500 font-mono">Username: admin</span>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-red-100 text-red-800">Puskom</span>
                        </button>

                        <div class="grid grid-cols-2 gap-1 pt-1 border-t border-slate-100">
                            <button type="button" @click="fillDemo('superadmin')" class="p-1.5 rounded-lg bg-slate-50 hover:bg-red-50 text-[10px] font-bold text-slate-700 text-left">Superadmin</button>
                            <button type="button" @click="fillDemo('akademik')" class="p-1.5 rounded-lg bg-slate-50 hover:bg-red-50 text-[10px] font-bold text-slate-700 text-left">Adm. Akademik</button>
                            <button type="button" @click="fillDemo('tu')" class="p-1.5 rounded-lg bg-slate-50 hover:bg-red-50 text-[10px] font-bold text-slate-700 text-left">Tata Usaha</button>
                            <button type="button" @click="fillDemo('keuangan')" class="p-1.5 rounded-lg bg-slate-50 hover:bg-red-50 text-[10px] font-bold text-slate-700 text-left">Keuangan</button>
                            <button type="button" @click="fillDemo('wr2')" class="p-1.5 rounded-lg bg-orange-50 hover:bg-orange-100 text-[10px] font-bold text-orange-800 text-left">Admin WR II</button>
                            <button type="button" @click="fillDemo('wr3')" class="p-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[10px] font-bold text-emerald-800 text-left">Admin WR III</button>
                            <button type="button" @click="fillDemo('asdos')" class="p-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-[10px] font-bold text-cyan-800 text-left col-span-2">Asisten Dosen (asdos)</button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Container Tengah: Form Login Sesuai Desain Asli -->
        <main class="relative z-10 w-full max-w-[340px] sm:max-w-[360px] px-4 my-auto flex flex-col items-center">
            <!-- Logo Universitas Kebangsaan Republik Indonesia -->
            <div class="mb-2 flex justify-center">
                <img
                    src="/images/ukri-logo.png"
                    alt="Logo Universitas Kebangsaan Republik Indonesia"
                    class="h-16 w-16 sm:h-18 sm:w-18 object-contain drop-shadow-md select-none"
                    loading="eager"
                />
            </div>

            <!-- Judul SIAKAD UKRI -->
            <h1 class="text-xl sm:text-2xl font-black text-[#8B1419] tracking-wider mb-5 select-none text-center">
                SIAKAD UKRI
            </h1>

            <!-- Notifikasi Error Jika Ada -->
            <div
                v-if="form.errors.username || form.errors.password || form.errors.captcha || $page.props.flash?.error"
                class="w-full mb-3 p-2.5 rounded-2xl bg-red-50/95 border border-red-200 text-red-800 text-xs font-semibold shadow-xs"
            >
                <div class="flex items-start gap-2">
                    <span class="text-red-700 text-sm mt-0.5">⚠️</span>
                    <div class="flex-1">
                        <div v-if="form.errors.username">{{ form.errors.username }}</div>
                        <div v-if="form.errors.password">{{ form.errors.password }}</div>
                        <div v-if="form.errors.captcha">{{ form.errors.captcha }}</div>
                        <div v-if="$page.props.flash?.error">{{ $page.props.flash.error }}</div>
                    </div>
                </div>
            </div>

            <!-- Notifikasi Sukses Logout / Pesan -->
            <div
                v-if="$page.props.flash?.success"
                class="w-full mb-3 p-2.5 rounded-2xl bg-emerald-50/95 border border-emerald-200 text-emerald-800 text-xs font-semibold shadow-xs"
            >
                <div class="flex items-center gap-2">
                    <span class="text-emerald-700 text-sm">✓</span>
                    <span>{{ $page.props.flash.success }}</span>
                </div>
            </div>

            <!-- Formulir Login -->
            <form @submit.prevent="submit" class="w-full space-y-3.5">
                <!-- 1. Input Username (Pill Shape) -->
                <div class="relative flex items-center">
                    <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center">
                        <!-- Icon User Silhouette -->
                        <svg class="w-4 h-4 fill-current text-slate-400" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input
                        id="username"
                        type="text"
                        v-model="form.username"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Username ..."
                        class="w-full bg-white text-slate-800 placeholder-slate-400 text-xs sm:text-sm pl-10 pr-4 py-2.5 rounded-full border border-slate-200/90 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#8B1419]/25 focus:border-[#8B1419] transition-all"
                    />
                </div>

                <!-- 2. Input Password (Pill Shape with Eye Button) -->
                <div class="relative flex items-center">
                    <span class="absolute left-3.5 text-slate-400 pointer-events-none flex items-center">
                        <!-- Icon Lock -->
                        <svg class="w-4 h-4 fill-current text-slate-400" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                        placeholder="Password..."
                        class="w-full bg-white text-slate-800 placeholder-slate-400 text-xs sm:text-sm pl-10 pr-11 py-2.5 rounded-full border border-slate-200/90 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#8B1419]/25 focus:border-[#8B1419] transition-all"
                    />
                    <!-- Tombol Eye Icon Merah Bulat di Sisi Kanan Input -->
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-1 top-1 bottom-1 w-8 h-8 my-auto rounded-full bg-[#8B1419] hover:bg-[#6f0f13] text-white flex items-center justify-center transition shadow-2xs"
                        tabindex="-1"
                        :title="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                    >
                        <!-- Eye Open -->
                        <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <!-- Eye Slash -->
                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>

                <!-- 3. Tampilan Captcha (Kotak Kode Keamanan Bergelombang) -->
                <div class="flex flex-col items-center justify-center pt-1">
                    <div
                        @click="refreshCaptcha"
                        class="cursor-pointer relative group rounded-md shadow-2xs overflow-hidden border border-rose-200/90 hover:ring-2 hover:ring-[#8B1419]/30 transition"
                        title="Klik untuk memuat kode keamanan baru"
                    >
                        <div v-html="captchaMarkup" class="w-[170px] h-[42px] pointer-events-none"></div>

                        <!-- Hover Overlay Icon Refresh -->
                        <div class="absolute inset-0 bg-red-950/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="text-[10px] font-bold text-white bg-red-900/90 px-2 py-0.5 rounded-full flex items-center gap-1 shadow-xs">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Ganti Kode
                            </span>
                        </div>
                    </div>
                </div>

                <!-- 4. Input Kode Keamanan (Pill Shape, Text Center) -->
                <div class="relative">
                    <input
                        id="captcha"
                        type="text"
                        v-model="form.captcha"
                        required
                        maxlength="5"
                        autocomplete="off"
                        placeholder="Masukan Kode Keamanan"
                        class="w-full bg-white text-slate-800 placeholder-slate-400 text-xs sm:text-sm px-4 py-2.5 rounded-full border border-slate-200/90 shadow-sm text-center tracking-widest font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#8B1419]/25 focus:border-[#8B1419] transition-all"
                    />
                </div>

                <!-- 5. Tombol Submit Login (Pill Shape, Deep Maroon) -->
                <div class="pt-1">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-2.5 px-4 rounded-full bg-[#8B1419] hover:bg-[#720e12] active:scale-[0.99] text-white font-bold text-xs sm:text-sm shadow-md shadow-red-950/20 transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
                    >
                        <svg
                            v-if="form.processing"
                            class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Login</span>
                    </button>
                </div>

                <!-- 6. Link Footer www.ukri.ac.id -->
                <div class="pt-2 text-center">
                    <a
                        href="https://www.ukri.ac.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-xs font-semibold text-[#8B1419] hover:underline transition"
                    >
                        www.ukri.ac.id
                    </a>
                </div>
            </form>
        </main>

        <!-- Footer Hak Cipta Bawah -->
        <footer class="relative z-20 pb-4 text-center">
            <p class="text-[11px] text-slate-500 font-medium">
                &copy; {{ new Date().getFullYear() }} Universitas Kebangsaan Republik Indonesia. All rights reserved.
            </p>
        </footer>

        <!-- Floating WhatsApp Widget (Pojok Kanan Bawah Sesuai Gambar) -->
        <div class="fixed bottom-5 right-5 z-40">
            <button
                type="button"
                @click="showHelpModal = true"
                class="relative h-12 w-12 sm:h-13 sm:w-13 rounded-full bg-[#25D366] hover:bg-[#20ba5a] text-white flex items-center justify-center shadow-lg shadow-emerald-950/20 transition-transform hover:scale-105 active:scale-95 cursor-pointer"
                title="Bantuan WhatsApp SIAKAD UKRI"
            >
                <!-- Official WhatsApp SVG Icon -->
                <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                </svg>

                <!-- Titik Notifikasi Merah di Kanan Atas Widget Sesuai Gambar -->
                <span class="absolute top-0 right-0 h-3.5 w-3.5 bg-red-600 border-2 border-white rounded-full"></span>
            </button>
        </div>

        <!-- Modal Bantuan Helpdesk / Layanan SIAKAD WhatsApp -->
        <div
            v-if="showHelpModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
            @click.self="showHelpModal = false"
        >
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 text-center relative">
                <button
                    type="button"
                    @click="showHelpModal = false"
                    class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 text-sm font-bold w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center"
                >
                    ✕
                </button>

                <div class="h-14 w-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto mb-3 shadow-sm">
                    <svg class="w-8 h-8 fill-current text-[#25D366]" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                    </svg>
                </div>

                <h3 class="text-base font-black text-slate-900 mb-1">
                    Pusat Bantuan SIAKAD UKRI
                </h3>
                <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                    Kendala login, reset password, atau bantuan registrasi akademik mahasiswa &amp; dosen.
                </p>

                <div class="bg-slate-50 rounded-2xl p-3 border border-slate-200/80 mb-5 text-left text-xs space-y-1">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Layanan:</span>
                        <span class="font-bold text-slate-800">BAAK &amp; Puskom UKRI</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Jam Operasional:</span>
                        <span class="font-bold text-slate-800">Senin - Jumat (08.00 - 16.00)</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">WhatsApp:</span>
                        <span class="font-bold text-emerald-700">+62 812-2001-3001</span>
                    </div>
                </div>

                <a
                    href="https://wa.me/6281220013001?text=Halo%20Admin%20SIAKAD%20UKRI,%20saya%20membutuhkan%20bantuan%20terkait%20login%20SIAKAD."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-full bg-[#25D366] hover:bg-[#20ba5a] text-white font-bold text-xs shadow-md transition"
                >
                    <span>Hubungi WhatsApp Helpdesk</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</template>
