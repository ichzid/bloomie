<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
});

const label = computed(() => ({
    pending_payment: 'Pending Payment',
    paid: 'Paid',
    processing: 'Processing',
    shipped: 'Shipped',
    delivered: 'Delivered',
    cancelled: 'Cancelled',
}[props.status] ?? props.status));

const colorClass = computed(() => ({
    pending_payment: 'bg-amber-100 text-amber-700',
    paid: 'bg-blue-100 text-blue-700',
    processing: 'bg-indigo-100 text-indigo-700',
    shipped: 'bg-purple-100 text-purple-700',
    delivered: 'bg-emerald-100 text-emerald-700',
    cancelled: 'bg-rose-100 text-rose-700',
}[props.status] ?? 'bg-stone-100 text-stone-700'));
</script>

<template>
    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold" :class="colorClass">
        {{ label }}
    </span>
</template>
