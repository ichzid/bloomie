<script setup>
import PaymentInfoCard from '@/Components/PaymentInfoCard.vue';
import WhatsappButton from '@/Components/WhatsappButton.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import axios from 'axios';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    order: { type: Object, required: true },
    wa_url: { type: String, required: true },
    payment_accounts: { type: Array, required: true },
    shop: { type: Object, required: true },
});

const markingWhatsapp = ref(false);
const timeLeftLabel = ref('');

const formatCurrency = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value ?? 0);

const statusLabel = computed(() => ({
    pending_payment: 'Menunggu Pembayaran',
    paid: 'Sudah Dibayar',
    processing: 'Sedang Diproses',
    shipped: 'Sedang Dikirim',
    delivered: 'Selesai',
    cancelled: 'Dibatalkan',
}[props.order.status] ?? props.order.status));

const updateCountdown = () => {
    const now = new Date();
    const expiresAt = new Date(props.order.expires_at);
    const diff = expiresAt.getTime() - now.getTime();

    if (diff <= 0) {
        timeLeftLabel.value = 'Batas pembayaran 24 jam telah berakhir.';
        return;
    }

    const hours = Math.floor(diff / 3600000);
    const minutes = Math.floor((diff % 3600000) / 60000);
    const seconds = Math.floor((diff % 60000) / 1000);
    timeLeftLabel.value = `Selesaikan pembayaran dalam ${hours}j ${minutes}m ${seconds}d`;
};

let countdownId;

onMounted(() => {
    updateCountdown();
    countdownId = window.setInterval(updateCountdown, 1000);
});

onBeforeUnmount(() => {
    window.clearInterval(countdownId);
});

const openWhatsapp = async () => {
    if (markingWhatsapp.value) return;

    markingWhatsapp.value = true;

    try {
        await axios.post(route('orders.whatsapp-sent', props.order.order_number));
    } finally {
        markingWhatsapp.value = false;
        window.open(props.wa_url, '_blank', 'noopener,noreferrer');
    }
};

const cancelOrder = () => {
    router.delete(route('orders.cancel', props.order.order_number), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Order Berhasil - Bloome" />

    <StorefrontLayout>
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-16">
            <div class="fade-up mx-auto max-w-3xl text-center">
                <div class="inline-flex items-center justify-center rounded-full bg-emerald-100 px-4 py-2">
                    <svg class="mr-2 h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-[0.65rem] font-bold uppercase tracking-[0.35em] text-emerald-700">Order Dibuat</span>
                </div>
                <h1 class="mt-6 font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">
                    Terima kasih, order Anda telah diterima.
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-stone-500">
                    Selesaikan transfer manual ke rekening tujuan, lalu kirim konfirmasi lewat WhatsApp agar pesanan segera diproses.
                </p>
            </div>

            <div class="mt-12 grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14">
                <div class="space-y-8 fade-up fade-up-delay-1">
                    <div class="surface-card bg-white/70 p-6 sm:p-8">
                        <div class="flex items-center gap-4 border-b border-stone-100 pb-6">
                            <h2 class="font-display text-2xl font-medium text-stone-900">Status & Pembayaran</h2>
                        </div>
                        
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-[1.25rem] bg-stone-50/80 p-5">
                                <div class="text-[0.65rem] font-bold uppercase tracking-[0.3em] text-stone-400">No. Order</div>
                                <div class="mt-2 text-lg font-semibold text-stone-900">#{{ order.order_number }}</div>
                            </div>
                            <div class="rounded-[1.25rem] bg-stone-50/80 p-5">
                                <div class="text-[0.65rem] font-bold uppercase tracking-[0.3em] text-stone-400">Status</div>
                                <div class="mt-2 text-lg font-semibold text-amber-600">{{ statusLabel }}</div>
                            </div>
                        </div>

                        <div class="mt-6 rounded-[1.25rem] border border-amber-200 bg-amber-50 p-5 text-sm font-medium text-amber-700">
                            {{ timeLeftLabel }}
                        </div>

                        <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                            <WhatsappButton class="flex-1 justify-center rounded-full bg-[#25D366] px-6 py-3 font-semibold text-white shadow-[#25D366]/20 transition-all hover:bg-[#1EBE5D] disabled:opacity-70" :disabled="markingWhatsapp" @click="openWhatsapp" />
                            <button
                                v-if="order.status === 'pending_payment'"
                                type="button"
                                class="btn-secondary flex-1 justify-center"
                                @click="cancelOrder"
                            >
                                Batalkan Order
                            </button>
                        </div>

                        <div class="mt-8 rounded-[1.25rem] bg-stone-50/80 p-5 text-[0.75rem] leading-relaxed text-stone-500">
                            <strong class="text-stone-700">Cara Konfirmasi:</strong><br/>
                            1. Transfer total tagihan ke rekening yang tertera.<br/>
                            2. Klik tombol WhatsApp di atas.<br/>
                            3. Kirimkan pesan template beserta foto bukti transfer.
                        </div>
                    </div>
                    
                    <!-- Payment Info -->
                    <PaymentInfoCard :payment-accounts="payment_accounts" />
                </div>

                <div class="space-y-8 fade-up fade-up-delay-2">
                    <div class="surface-card bg-white/70 p-6 sm:p-8">
                        <div class="text-[0.65rem] font-bold uppercase tracking-[0.3em] text-stone-400">Ringkasan Item</div>
                        <div class="mt-6 space-y-4">
                            <div v-for="item in order.items" :key="item.id" class="flex items-start justify-between gap-4 border-b border-stone-100 pb-4">
                                <div class="flex-1">
                                    <div class="text-sm font-bold text-stone-900">{{ item.product_name }}</div>
                                    <div class="mt-1 flex flex-wrap gap-x-2 text-[0.65rem] uppercase tracking-[0.1em] text-stone-500">
                                        <span v-if="item.variant_size">UK: {{ item.variant_size }}</span>
                                        <span v-if="item.variant_size && item.variant_color">•</span>
                                        <span v-if="item.variant_color">WR: {{ item.variant_color }}</span>
                                        <span v-if="item.variant_size || item.variant_color">•</span>
                                        <span class="font-bold text-stone-700">QTY: {{ item.quantity }}</span>
                                    </div>
                                </div>
                                <div class="text-right text-sm font-bold text-stone-900">{{ formatCurrency(item.subtotal) }}</div>
                            </div>
                        </div>

                        <dl class="mt-6 space-y-3 text-sm text-stone-500">
                            <div class="flex justify-between">
                                <dt>Subtotal Item</dt>
                                <dd class="font-medium text-stone-900">{{ formatCurrency(order.subtotal) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt>Ongkos Kirim</dt>
                                <dd class="font-medium text-stone-900">{{ formatCurrency(order.shipping_cost) }}</dd>
                            </div>
                            <div class="flex justify-between border-t border-stone-100 pt-5">
                                <dt class="text-base font-bold text-stone-900">Total Tagihan</dt>
                                <dd class="text-2xl font-bold tracking-tight text-rose-500">{{ formatCurrency(order.total) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="surface-card bg-white/70 p-6 sm:p-8">
                        <div class="text-[0.65rem] font-bold uppercase tracking-[0.3em] text-stone-400">Data Pengiriman</div>
                        <div class="mt-6 space-y-5 text-sm">
                            <div>
                                <div class="font-bold text-stone-900">Penerima</div>
                                <div class="mt-1 text-stone-600">{{ order.recipient_name }}</div>
                                <div class="mt-0.5 text-stone-500">{{ order.recipient_phone }}</div>
                            </div>
                            <div>
                                <div class="font-bold text-stone-900">Alamat</div>
                                <div class="mt-1 text-stone-600 leading-relaxed">{{ order.shipping_address }}</div>
                            </div>
                            <div v-if="order.notes">
                                <div class="font-bold text-stone-900">Catatan</div>
                                <div class="mt-1 rounded-[1.25rem] bg-stone-50 p-4 text-stone-600 italic leading-relaxed">{{ order.notes }}</div>
                            </div>
                        </div>
                    </div>

                    <Link :href="route('products.index')" class="btn-secondary flex w-full justify-center">
                        Lanjut Belanja
                    </Link>
                </div>
            </div>
        </div>
    </StorefrontLayout>
</template>
