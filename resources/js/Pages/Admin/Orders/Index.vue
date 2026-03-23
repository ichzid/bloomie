<script setup>
import StatusBadge from '@/Components/StatusBadge.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';

const props = defineProps({
    orders: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        required: true,
    },
    statusTabs: {
        type: Array,
        required: true,
    },
});

const formatCurrency = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value ?? 0);

const form = reactive({
    status: props.filters.status ?? 'all',
    search: props.filters.search ?? '',
});

const applyFilters = () => {
    router.get(route('admin.orders.index'), {
        status: form.status,
        search: form.search || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};
</script>

<template>
    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Orders
            </h2>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                        <div class="flex flex-wrap gap-3">
                            <button
                                v-for="tab in statusTabs"
                                :key="tab.value"
                                type="button"
                                @click="form.status = tab.value; applyFilters()"
                                class="rounded-full px-4 py-2 text-sm font-semibold transition"
                                :class="form.status === tab.value
                                    ? 'bg-rose-500 text-white'
                                    : 'border border-stone-200 bg-stone-50 text-stone-600 hover:border-rose-200 hover:text-rose-600'"
                            >
                                {{ tab.label }}
                            </button>
                        </div>

                        <div class="w-full max-w-md">
                            <label class="text-sm font-medium text-stone-700" for="search">Cari order</label>
                            <input
                                id="search"
                                v-model="form.search"
                                type="text"
                                placeholder="Cari no. order atau nama penerima"
                                class="mt-2 w-full rounded-2xl border-stone-200 bg-stone-50 text-sm text-stone-700 focus:border-rose-300 focus:ring-rose-200"
                                @keyup.enter="applyFilters"
                            />
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <div class="space-y-4">
                        <div
                            v-for="order in orders.data"
                            :key="order.id"
                            class="flex flex-col gap-4 rounded-2xl border border-stone-100 p-5 lg:flex-row lg:items-center lg:justify-between"
                        >
                            <div class="space-y-2">
                                <div class="flex items-center gap-3">
                                    <div class="font-semibold text-stone-900">{{ order.order_number }}</div>
                                    <StatusBadge :status="order.status" />
                                    <span
                                        v-if="order.status === 'pending_payment' && !order.whatsapp_sent_at"
                                        class="inline-flex rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700"
                                    >
                                        Belum konfirmasi WA
                                    </span>
                                </div>
                                <div class="text-sm text-stone-500">
                                    {{ order.recipient_name }} / {{ order.recipient_phone }}
                                </div>
                                <div class="text-sm text-stone-400">
                                    {{ order.payment_method ?? 'manual' }} / {{ formatCurrency(order.total) }}
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <Link
                                    :href="route('admin.orders.show', order.id)"
                                    class="inline-flex rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600"
                                >
                                    Detail
                                </Link>
                            </div>
                        </div>
                    </div>

                    <div v-if="orders.data.length === 0" class="py-10 text-center text-sm text-stone-500">
                        Belum ada order yang cocok dengan filter ini.
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
