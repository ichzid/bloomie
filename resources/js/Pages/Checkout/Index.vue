<script setup>
import PaymentInfoCard from '@/Components/PaymentInfoCard.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    cart: { type: Object, required: true },
    paymentAccounts: { type: Array, required: true },
    paymentMethods: { type: Array, required: true },
    checkoutDefaults: { type: Object, required: true },
});

const form = useForm({
    recipient_name: props.checkoutDefaults.recipient_name,
    recipient_phone: props.checkoutDefaults.recipient_phone,
    shipping_address: props.checkoutDefaults.shipping_address,
    payment_method: props.checkoutDefaults.payment_method,
    notes: props.checkoutDefaults.notes,
});

const formatCurrency = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value ?? 0);

const submit = () => form.post(route('checkout.store'));
</script>

<template>
    <Head title="Checkout - Bloome" />

    <StorefrontLayout>
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-16">
            <!-- Breadcrumb -->
            <nav class="mb-8 flex text-[0.65rem] font-bold uppercase tracking-[0.3em] text-stone-400" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <Link :href="route('cart.index')" class="transition-colors hover:text-rose-500">Cart</Link>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span>/</span>
                        <span class="text-stone-800" aria-current="page">Checkout</span>
                    </li>
                </ol>
            </nav>

            <div class="fade-up max-w-3xl">
                <h1 class="font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">
                    Satu langkah lagi.
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-stone-500">
                    Lengkapi data penerima dan pilih metode pembayaran. Kami menyiapkan ringkasan order untuk Anda konfirmasi.
                </p>
            </div>

            <div class="mt-12 grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14">
                <form class="fade-up fade-up-delay-1 space-y-8" @submit.prevent="submit">
                    <!-- Data Penerima -->
                    <div class="surface-card bg-white/70 p-6 sm:p-8">
                        <div class="flex items-center gap-4 border-b border-stone-100 pb-6">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-100 text-[0.65rem] font-bold text-rose-600">1</span>
                            <h2 class="font-display text-2xl font-medium text-stone-900">Data Penerima</h2>
                        </div>
                        
                        <div class="mt-8 grid gap-6">
                            <div class="grid gap-6 sm:grid-cols-2">
                                <div class="space-y-2">
                                    <label class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-stone-700" for="recipient_name">Nama Penerima</label>
                                    <input id="recipient_name" v-model="form.recipient_name" type="text" class="w-full rounded-[1rem] border-stone-200 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm transition-colors focus:border-rose-500 focus:ring-1 focus:ring-rose-500" placeholder="Cth: Jane Doe" />
                                    <p v-if="form.errors.recipient_name" class="mt-1 text-xs font-medium text-rose-500">{{ form.errors.recipient_name }}</p>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-stone-700" for="recipient_phone">No. WhatsApp</label>
                                    <input id="recipient_phone" v-model="form.recipient_phone" type="text" class="w-full rounded-[1rem] border-stone-200 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm transition-colors focus:border-rose-500 focus:ring-1 focus:ring-rose-500" placeholder="08123456789" />
                                    <p v-if="form.errors.recipient_phone" class="mt-1 text-xs font-medium text-rose-500">{{ form.errors.recipient_phone }}</p>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-stone-700" for="shipping_address">Alamat Pengiriman</label>
                                <textarea id="shipping_address" v-model="form.shipping_address" rows="4" class="w-full rounded-[1rem] border-stone-200 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm transition-colors focus:border-rose-500 focus:ring-1 focus:ring-rose-500" placeholder="Alamat lengkap penerima..." />
                                <p v-if="form.errors.shipping_address" class="mt-1 text-xs font-medium text-rose-500">{{ form.errors.shipping_address }}</p>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-stone-700" for="notes">Catatan & Pesan Kartu</label>
                                <textarea id="notes" v-model="form.notes" rows="3" class="w-full rounded-[1rem] border-stone-200 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm transition-colors focus:border-rose-500 focus:ring-1 focus:ring-rose-500" placeholder="Cth: Isi pesan di kartu ucapan, patokan alamat, jam pengiriman..." />
                                <p v-if="form.errors.notes" class="mt-1 text-xs font-medium text-rose-500">{{ form.errors.notes }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="surface-card bg-white/70 p-6 sm:p-8">
                        <div class="flex items-center gap-4 border-b border-stone-100 pb-6">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-100 text-[0.65rem] font-bold text-rose-600">2</span>
                            <h2 class="font-display text-2xl font-medium text-stone-900">Pembayaran & Konfirmasi</h2>
                        </div>
                        
                        <div class="mt-8 grid gap-4 sm:grid-cols-2">
                            <label
                                v-for="method in paymentMethods"
                                :key="method.value"
                                class="relative flex cursor-pointer flex-col overflow-hidden rounded-[1.25rem] border p-5 shadow-sm transition-all focus:outline-none"
                                :class="form.payment_method === method.value ? 'border-rose-500 bg-rose-50 ring-1 ring-inset ring-rose-500 shadow-rose-500/10' : 'border-stone-200 bg-white hover:border-rose-300 hover:bg-rose-50/50'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-bold text-stone-900">{{ method.label }}</div>
                                    <div class="flex h-5 w-5 items-center justify-center rounded-full border" :class="form.payment_method === method.value ? 'border-rose-500' : 'border-stone-300'">
                                        <div v-if="form.payment_method === method.value" class="h-2.5 w-2.5 rounded-full bg-rose-500"></div>
                                    </div>
                                </div>
                                <div class="mt-2 flex-col space-y-1">
                                    <span class="text-[0.7rem] leading-relaxed text-stone-500">Pesan via website, bayar langsung via transfer. Admin akan memverifikasi.</span>
                                </div>
                                <input v-model="form.payment_method" type="radio" class="sr-only" :value="method.value" />
                            </label>
                        </div>
                        <p v-if="form.errors.payment_method" class="mt-2 text-xs font-medium text-rose-500">{{ form.errors.payment_method }}</p>
                        <p v-if="form.errors.cart" class="mt-2 text-xs font-medium text-rose-500">{{ form.errors.cart }}</p>
                    </div>

                    <div class="flex flex-col gap-4 sm:flex-row pt-4">
                        <button type="submit" :disabled="form.processing" class="btn-primary flex-1 justify-center py-4 text-base">
                            {{ form.processing ? 'Memproses Order...' : 'Buat Pesanan Sekarang' }}
                        </button>
                    </div>
                </form>

                <div class="fade-up fade-up-delay-2 space-y-8">
                    <div class="surface-card sticky top-28 overflow-hidden bg-white/80 p-6 sm:p-8">
                        <div class="absolute inset-x-0 -top-px h-px bg-gradient-to-r from-transparent via-rose-100 to-transparent"></div>
                        <div class="text-[0.65rem] font-bold uppercase tracking-[0.3em] text-rose-500">Ringkasan Pesanan</div>
                        
                        <div class="mt-6 space-y-4">
                            <div v-for="item in cart.items" :key="item.key" class="flex items-start justify-between gap-4 border-b border-stone-100 pb-4">
                                <div class="flex-1">
                                    <div class="text-sm font-bold text-stone-900">{{ item.name }}</div>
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
                                <dt>Banyak jenis bunga</dt>
                                <dd class="font-medium text-stone-900">{{ cart.summary.unique_items }} macam</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt>Total kuantitas</dt>
                                <dd class="font-medium text-stone-900">{{ cart.summary.total_items }} item</dd>
                            </div>
                            <div class="flex justify-between border-t border-stone-100 pt-5">
                                <dt class="text-base font-bold text-stone-900">Total Harga</dt>
                                <dd class="text-2xl font-bold tracking-tight text-rose-500">{{ formatCurrency(cart.summary.subtotal) }}</dd>
                            </div>
                        </dl>
                        <p class="mt-4 text-center text-[0.65rem] text-stone-400">
                            Ongkir akan dikoordinasikan secara terpisah.
                        </p>
                    </div>

                    <PaymentInfoCard :payment-accounts="paymentAccounts" />
                </div>
            </div>
        </div>
    </StorefrontLayout>
</template>
