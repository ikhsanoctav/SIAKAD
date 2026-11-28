<script setup>
import { computed, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    studentProfile: {
        type: Object,
        default: () => ({}),
    },
    authUser: {
        type: Object,
        default: null,
    },
});

defineEmits(['close']);

const page = usePage();
const fileInput = ref(null);
const isUploading = ref(false);
const uploadError = ref('');

const displayUser = computed(() => props.authUser || page.props.auth?.user || {});
const displayProfile = computed(() => ({
    npm: props.studentProfile?.npm || page.props.auth?.profile?.npm || displayUser.value?.username || '-',
    name: props.studentProfile?.name || page.props.auth?.profile?.name || displayUser.value?.name || 'Pengguna SIAKAD',
    photo: props.studentProfile?.photo || page.props.auth?.profile?.photo || '/images/default-avatar.svg',
}));

const triggerFileSelect = () => {
    uploadError.value = '';
    fileInput.value?.click();
};

const handlePhotoChange = (event) => {
    const file = event.target.files?.[0];
    if (!file) {
        return;
    }

    isUploading.value = true;
    uploadError.value = '';

    router.post(
        route('siakad.profile.photo'),
        { photo: file },
        {
            forceFormData: true,
            preserveScroll: true,
            onError: (errors) => {
                uploadError.value = errors.photo || 'Gagal mengunggah foto profil.';
            },
            onFinish: () => {
                isUploading.value = false;
                if (fileInput.value) {
                    fileInput.value.value = '';
                }
            },
        }
    );
};
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="$emit('close')"
    >
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-5 relative">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <span>⚙️</span>
                    <span>Pengaturan Akun SIAKAD UKRI</span>
                </h3>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="text-slate-400 hover:text-slate-600 text-sm font-bold cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                <img
                    :src="displayProfile.photo"
                    alt="Foto Profil"
                    class="h-14 w-14 rounded-xl object-cover border border-slate-200 bg-white shrink-0"
                />
                <div class="overflow-hidden flex-1">
                    <div class="font-black text-sm text-slate-900 truncate">{{ displayProfile.name }}</div>
                    <div class="font-mono text-xs text-slate-500">ID / NPM: {{ displayProfile.npm }}</div>
                    <div class="text-[10px] text-emerald-700 font-bold uppercase">{{ displayUser?.role_label || displayUser?.role || 'Pengguna' }}</div>
                </div>
                <div class="shrink-0">
                    <input
                        ref="fileInput"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="hidden"
                        @change="handlePhotoChange"
                    />
                    <button
                        type="button"
                        :disabled="isUploading"
                        @click="triggerFileSelect"
                        class="px-3 py-1.5 rounded-xl bg-white hover:bg-red-50 text-slate-700 hover:text-red-700 font-bold text-[11px] border border-slate-200 shadow-2xs transition cursor-pointer disabled:opacity-60"
                    >
                        {{ isUploading ? 'Mengunggah...' : '📷 Ganti Foto' }}
                    </button>
                </div>
            </div>

            <p v-if="uploadError" class="text-[11px] text-red-600 font-semibold -mt-2">
                {{ uploadError }}
            </p>
            <p class="text-[11px] text-slate-400 -mt-2">
                Format yang didukung: JPG, PNG, WEBP (maksimal 2 MB).
            </p>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-800 font-bold text-xs border border-red-200 transition cursor-pointer"
                >
                    🚪 Logout dari Akun
                </Link>

                <button
                    type="button"
                    @click="$emit('close')"
                    class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>
