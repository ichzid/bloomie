<script setup>
import StatusBadge from '@/Components/StatusBadge.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    metrics: {
        type: Object,
        required: true,
    },
    recentOrders: {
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
</script>

<template>
    <Head title="Admin Dashboard" />

    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Admin Dashboard
            </h2>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-3xl bg-white p-6 shadow-sm">
                        <div class="text-sm text-stone-500">Order hari ini</div>
                        <div class="mt-3 text-4xl font-semibold text-stone-900">{{ metrics.orders_today }}</div>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-sm">
                        <div class="text-sm text-stone-500">Pending konfirmasi</div>
                        <div class="mt-3 text-4xl font-semibold text-amber-600">{{ metrics.pending_confirmation }}</div>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-sm">
                        <div class="text-sm text-stone-500">Revenue bulan ini</div>
                        <div class="mt-3 text-3xl font-semibold text-rose-600">{{ formatCurrency(metrics.revenue_this_month) }}</div>
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-lg font-semibold text-stone-900">Order terbaru</div>
                            <div class="text-sm text-stone-500">Pantau order yang baru masuk dan perlu ditindaklanjuti.</div>
                        </div>
                        <Link :href="route('admin.orders.index')" class="text-sm font-semibold text-rose-600 hover:text-rose-700">
                            Lihat semua
                        </Link>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div
                            v-for="order in recentOrders"
                            :key="order.id"
                            class="flex flex-col gap-3 rounded-2xl border border-stone-100 p-4 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div>
                                <div class="font-semibold text-stone-900">{{ order.order_number }}</div>
                                <div class="text-sm text-stone-500">{{ order.recipient_name }}</div>
                            </div>
                            <div class="flex items-center gap-3">
                                <StatusBadge :status="order.status" />
                                <Link :href="route('admin.orders.show', order.id)" class="text-sm font-semibold text-rose-600 hover:text-rose-700">
                                    Detail
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
