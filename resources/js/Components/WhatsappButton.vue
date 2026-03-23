<script setup>
defineProps({
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['click']);
</script>

<template>
    <button
        type="button"
        :disabled="disabled"
        class="inline-flex items-center justify-center rounded-full bg-emerald-500 px-6 py-3 text-sm font-semibold text-white shadow-[0_18px_40px_-18px_rgba(16,185,129,0.8)] transition hover:bg-emerald-600 disabled:cursor-not-allowed disabled:opacity-70"
        @click="$emit('click')"
    >
        <span>Konfirmasi via WhatsApp</span>
    </button>
</template>
