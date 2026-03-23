<script setup>
defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: 'Konfirmasi',
    },
    message: {
        type: String,
        default: 'Apakah kamu yakin?',
    },
    confirmText: {
        type: String,
        default: 'Lanjutkan',
    },
    cancelText: {
        type: String,
        default: 'Batal',
    },
});

defineEmits(['confirm', 'cancel']);
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 px-4">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
            <div class="text-xl font-semibold text-stone-900">{{ title }}</div>
            <p class="mt-3 text-sm leading-7 text-stone-500">{{ message }}</p>

            <div class="mt-6 flex justify-end gap-3">
                <button
                    type="button"
                    class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:border-stone-300"
                    @click="$emit('cancel')"
                >
                    {{ cancelText }}
                </button>
                <button
                    type="button"
                    class="rounded-full bg-rose-500 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-600"
                    @click="$emit('confirm')"
                >
                    {{ confirmText }}
                </button>
            </div>
        </div>
    </div>
</template>
