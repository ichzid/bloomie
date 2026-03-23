<script setup>
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    categories: {
        type: Array,
        required: true,
    },
});

const selectedCategory = ref(null);

const requestDelete = (category) => {
    selectedCategory.value = category;
};

const closeDialog = () => {
    selectedCategory.value = null;
};

const confirmDelete = () => {
    router.delete(route('admin.categories.destroy', selectedCategory.value.id), {
        preserveScroll: true,
        onFinish: closeDialog,
    });
};
</script>

<template>
    <AdminLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Categories
                </h2>
                <Link :href="route('admin.categories.create')" class="rounded-full bg-rose-500 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-600">
                    Tambah Kategori
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <div class="space-y-4">
                        <div
                            v-for="category in categories"
                            :key="category.id"
                            class="flex flex-col gap-4 rounded-2xl border border-stone-100 p-5 lg:flex-row lg:items-center lg:justify-between"
                        >
                            <div class="flex items-center gap-4">
                                <div v-if="category.image" class="h-16 w-16 overflow-hidden rounded-2xl bg-stone-100">
                                    <img :src="category.image" :alt="category.name" class="h-full w-full object-cover" />
                                </div>
                                <div v-else class="flex h-16 w-16 items-center justify-center rounded-2xl bg-stone-100 text-xs font-semibold uppercase tracking-[0.25em] text-stone-400">
                                    CAT
                                </div>
                                <div>
                                    <div class="font-semibold text-stone-900">{{ category.name }}</div>
                                    <div class="text-sm text-stone-500">{{ category.slug }}</div>
                                    <div class="text-sm text-stone-400">{{ category.products_count }} produk</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="category.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-600'">
                                    {{ category.is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <Link :href="route('admin.categories.edit', category.id)" class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600">
                                    Edit
                                </Link>
                                <button type="button" class="rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100" @click="requestDelete(category)">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-if="categories.length === 0" class="py-10 text-center text-sm text-stone-500">
                        Belum ada kategori.
                    </div>
                </div>
            </div>
        </div>

        <ConfirmDialog
            :show="!!selectedCategory"
            title="Hapus kategori?"
            :message="selectedCategory ? `Kategori ${selectedCategory.name} akan dihapus.` : ''"
            confirm-text="Hapus"
            @cancel="closeDialog"
            @confirm="confirmDelete"
        />
    </AdminLayout>
</template>
