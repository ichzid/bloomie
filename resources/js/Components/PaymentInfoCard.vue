<script setup>
defineProps({
    paymentAccounts: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div class="surface-card p-6 sm:p-8">
        <div class="text-[0.68rem] font-semibold uppercase tracking-[0.28em] text-[#7a6a65]">
            Rekening tujuan
        </div>

        <div v-if="paymentAccounts.length" class="mt-5 space-y-4">
            <div
                v-for="account in paymentAccounts"
                :key="account.id"
                class="rounded-[1.5rem] border border-[#c9727a]/10 bg-white/70 p-5"
            >
                <div class="text-sm font-semibold text-[#2c2420]">{{ account.bank_name }}</div>
                <div class="mt-2 text-2xl font-semibold tracking-tight text-[#9b5e6a]">{{ account.account_number }}</div>
                <div class="mt-2 text-sm text-[#7a6a65]">a.n {{ account.account_name }}</div>
            </div>
        </div>

        <div v-else class="mt-5 rounded-[1.5rem] border border-dashed border-[#c9727a]/20 bg-white/60 p-5 text-sm leading-7 text-[#7a6a65]">
            Rekening pembayaran belum dikonfigurasi. Nanti bisa dikelola dari settings admin.
        </div>
    </div>
</template>
