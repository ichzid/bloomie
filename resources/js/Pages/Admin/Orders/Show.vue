<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import OrderTimeline from '@/Components/OrderTimeline.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    order: {
        type: Object,
        required: true,
    },
    allowedActions: {
        type: Object,
        required: true,
    },
    customerWhatsappUrl: {
        type: String,
        default: null,
    },
});

const formatCurrency = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value ?? 0);

const processForm = useForm({
    status: 'processing',
    shipping_tracking: '',
});

const shippedForm = useForm({
    status: 'shipped',
    shipping_tracking: '',
});

const deliveredForm = useForm({
    status: 'delivered',
    shipping_tracking: '',
});

const cancelForm = useForm({
    cancel_reason: '',
});

const confirmPayment = () => {
    processForm.post(route('admin.orders.confirm-payment', props.order.id), {
        preserveScroll: true,
    });
};

const markProcessing = () => {
    processForm.status = 'processing';
    processForm.patch(route('admin.orders.update-status', props.order.id), {
        preserveScroll: true,
    });
};

const markShipped = () => {
    shippedForm.status = 'shipped';
    shippedForm.patch(route('admin.orders.update-status', props.order.id), {
        preserveScroll: true,
    });
};

const markDelivered = () => {
    deliveredForm.status = 'delivered';
    deliveredForm.patch(route('admin.orders.update-status', props.order.id), {
        preserveScroll: true,
    });
};

const cancelOrder = () => {
    cancelForm.post(route('admin.orders.cancel', props.order.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AdminLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm text-stone-500">Order Detail</div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ order.order_number }}
                    </h2>
                </div>
                <StatusBadge :status="order.status" />
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
                    <div class="space-y-6">
                        <div class="rounded-3xl bg-white p-6 shadow-sm">
                            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                                <div>
                                    <div class="text-sm text-stone-500">Penerima</div>
                                    <div class="mt-2 text-lg font-semibold text-stone-900">{{ order.recipient_name }}</div>
                                    <div class="text-sm text-stone-500">{{ order.recipient_phone }}</div>
                                    <div class="mt-4 whitespace-pre-line text-sm text-stone-600">{{ order.shipping_address }}</div>
                                </div>
                                <div class="space-y-2 text-sm text-stone-500">
                                    <div>Metode bayar: <span class="font-semibold text-stone-800">{{ order.payment_method ?? 'manual' }}</span></div>
                                    <div v-if="order.shipping_tracking">Resi: <span class="font-semibold text-stone-800">{{ order.shipping_tracking }}</span></div>
                                    <div v-if="order.payment_confirmed_by">Dikonfirmasi oleh: <span class="font-semibold text-stone-800">{{ order.payment_confirmed_by }}</span></div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl bg-white p-6 shadow-sm">
                            <div class="text-lg font-semibold text-stone-900">Item Order</div>
                            <div class="mt-6 space-y-4">
                                <div
                                    v-for="item in order.items"
                                    :key="item.id"
                                    class="flex items-start justify-between gap-4 rounded-2xl border border-stone-100 p-4"
                                >
                                    <div>
                                        <div class="font-semibold text-stone-900">{{ item.product_name }}</div>
                                        <div class="mt-1 text-sm text-stone-500">
                                            <span v-if="item.variant_size">Ukuran: {{ item.variant_size }}</span>
                                            <span v-if="item.variant_size && item.variant_color"> / </span>
                                            <span v-if="item.variant_color">Warna: {{ item.variant_color }}</span>
                                            <span> / Qty {{ item.quantity }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right text-sm font-semibold text-stone-700">
                                        {{ formatCurrency(item.subtotal) }}
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 space-y-2 border-t border-stone-100 pt-4 text-sm">
                                <div class="flex items-center justify-between text-stone-500">
                                    <span>Subtotal</span>
                                    <span>{{ formatCurrency(order.subtotal) }}</span>
                                </div>
                                <div class="flex items-center justify-between text-stone-500">
                                    <span>Ongkir</span>
                                    <span>{{ formatCurrency(order.shipping_cost) }}</span>
                                </div>
                                <div class="flex items-center justify-between text-base font-semibold text-stone-900">
                                    <span>Total</span>
                                    <span>{{ formatCurrency(order.total) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="rounded-3xl bg-white p-6 shadow-sm">
                            <div class="text-lg font-semibold text-stone-900">Timeline Status</div>
                            <div class="mt-6">
                                <OrderTimeline :items="order.timeline" />
                            </div>
                        </div>

                        <div class="rounded-3xl bg-white p-6 shadow-sm">
                            <div class="text-lg font-semibold text-stone-900">Aksi Admin</div>
                            <div class="mt-6 space-y-4">
                                <button
                                    v-if="allowedActions.can_confirm_payment"
                                    type="button"
                                    class="w-full rounded-2xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700"
                                    @click="confirmPayment"
                                >
                                    Konfirmasi Pembayaran
                                </button>

                                <button
                                    v-if="allowedActions.can_mark_processing"
                                    type="button"
                                    class="w-full rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700"
                                    @click="markProcessing"
                                >
                                    Proses Order
                                </button>

                                <div v-if="allowedActions.can_mark_shipped" class="space-y-3">
                                    <input
                                        v-model="shippedForm.shipping_tracking"
                                        type="text"
                                        placeholder="Nomor resi (opsional)"
                                        class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm text-stone-700 focus:border-rose-300 focus:ring-rose-200"
                                    />
                                    <button
                                        type="button"
                                        class="w-full rounded-2xl bg-purple-600 px-4 py-3 text-sm font-semibold text-white hover:bg-purple-700"
                                        @click="markShipped"
                                    >
                                        Tandai Dikirim
                                    </button>
                                </div>

                                <button
                                    v-if="allowedActions.can_mark_delivered"
                                    type="button"
                                    class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-700"
                                    @click="markDelivered"
                                >
                                    Tandai Selesai
                                </button>

                                <div v-if="allowedActions.can_cancel" class="space-y-3">
                                    <textarea
                                        v-model="cancelForm.cancel_reason"
                                        rows="3"
                                        placeholder="Alasan pembatalan"
                                        class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm text-stone-700 focus:border-rose-300 focus:ring-rose-200"
                                    />
                                    <button
                                        type="button"
                                        class="w-full rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700 hover:bg-rose-100"
                                        @click="cancelOrder"
                                    >
                                        Batalkan Order
                                    </button>
                                </div>

                                <a
                                    v-if="customerWhatsappUrl"
                                    :href="customerWhatsappUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex w-full items-center justify-center rounded-2xl border border-stone-200 bg-white px-4 py-3 text-sm font-semibold text-stone-700 hover:border-emerald-200 hover:text-emerald-600"
                                >
                                    Hubungi Customer via WA
                                </a>
                            </div>
                        </div>

                        <Link :href="route('admin.orders.index')" class="inline-flex rounded-full border border-stone-200 bg-white px-5 py-3 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600">
                            Kembali ke daftar order
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
