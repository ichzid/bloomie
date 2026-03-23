<script setup>
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    products: {
        type: Array,
        required: true,
    },
});

const selectedProduct = ref(null);

const requestDelete = (product) => {
    selectedProduct.value = product;
};

const closeDialog = () => {
    selectedProduct.value = null;
};

const confirmDelete = () => {
    router.delete(route('admin.products.destroy', selectedProduct.value.id), {
        preserveScroll: true,
        onFinish: closeDialog,
    });
};

const formatCurrency = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value ?? 0);
</script>

<template>
    <AdminLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Products
                </h2>
                <Link :href="route('admin.products.create')" class="rounded-full bg-rose-500 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-600">
                    Tambah Produk
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <div class="space-y-4">
                        <div
                            v-for="product in products"
                            :key="product.id"
                            class="flex flex-col gap-4 rounded-2xl border border-stone-100 p-5 lg:flex-row lg:items-center lg:justify-between"
                        >
                            <div class="flex items-center gap-4">
                                <div v-if="product.image" class="h-20 w-20 overflow-hidden rounded-2xl bg-stone-100">
                                    <img :src="product.image" :alt="product.name" class="h-full w-full object-cover" />
                                </div>
                                <div v-else class="flex h-20 w-20 items-center justify-center rounded-2xl bg-stone-100 text-xs font-semibold uppercase tracking-[0.25em] text-stone-400">
                                    IMG
                                </div>
                                <div>
                                    <div class="font-semibold text-stone-900">{{ product.name }}</div>
                                    <div class="text-sm text-stone-500">{{ product.category }} / {{ product.slug }}</div>
                                    <div class="text-sm text-stone-400">{{ formatCurrency(product.price) }} / stok {{ product.stock }}</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span v-if="product.badge" class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                    {{ product.badge }}
                                </span>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="product.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-600'">
                                    {{ product.is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <Link :href="route('admin.products.edit', product.id)" class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600">
                                    Edit
                                </Link>
                                <button type="button" class="rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100" @click="requestDelete(product)">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-if="products.length === 0" class="py-10 text-center text-sm text-stone-500">
                        Belum ada produk.
                    </div>
                </div>
            </div>
        </div>

        <ConfirmDialog
            :show="!!selectedProduct"
            title="Hapus produk?"
            :message="selectedProduct ? `Produk ${selectedProduct.name} akan dihapus.` : ''"
            confirm-text="Hapus"
            @cancel="closeDialog"
            @confirm="confirmDelete"
        />
    </AdminLayout>
</template>
