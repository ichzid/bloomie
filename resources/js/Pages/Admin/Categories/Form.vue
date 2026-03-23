<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    category: {
        type: Object,
        default: null,
    },
});

const form = useForm({
    name: props.category?.name ?? '',
    slug: props.category?.slug ?? '',
    description: props.category?.description ?? '',
    sort_order: props.category?.sort_order ?? 0,
    is_active: props.category?.is_active ?? true,
    image: null,
    remove_image: false,
});

const submit = () => {
    const options = {
        forceFormData: true,
    };

    if (props.category) {
        form
            .transform((data) => ({
                ...data,
                _method: 'put',
            }))
            .post(route('admin.categories.update', props.category.id), options);

        return;
    }

    form.post(route('admin.categories.store'), options);
};
</script>

<template>
    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ category ? 'Edit Category' : 'Create Category' }}
            </h2>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <form class="space-y-6 rounded-3xl bg-white p-6 shadow-sm" @submit.prevent="submit">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Nama</label>
                            <input v-model="form.name" type="text" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <p v-if="form.errors.name" class="text-sm text-rose-600">{{ form.errors.name }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Slug</label>
                            <input v-model="form.slug" type="text" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <p v-if="form.errors.slug" class="text-sm text-rose-600">{{ form.errors.slug }}</p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-stone-700">Deskripsi</label>
                        <textarea v-model="form.description" rows="4" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                        <p v-if="form.errors.description" class="text-sm text-rose-600">{{ form.errors.description }}</p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Urutan</label>
                            <input v-model.number="form.sort_order" type="number" min="0" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <p v-if="form.errors.sort_order" class="text-sm text-rose-600">{{ form.errors.sort_order }}</p>
                        </div>
                        <label class="flex items-center gap-3 rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm font-semibold text-stone-700">
                            <input v-model="form.is_active" type="checkbox" class="rounded border-stone-300 text-rose-500 focus:ring-rose-300" />
                            Aktifkan kategori
                        </label>
                    </div>

                    <div class="space-y-3">
                        <label class="text-sm font-semibold text-stone-700">Foto kategori</label>
                        <input type="file" accept="image/*" @input="form.image = $event.target.files[0]" class="block w-full text-sm text-stone-500" />
                        <div v-if="category?.image" class="flex items-center gap-4">
                            <img :src="category.image" :alt="category.name" class="h-20 w-20 rounded-2xl object-cover" />
                            <label class="flex items-center gap-2 text-sm text-stone-600">
                                <input v-model="form.remove_image" type="checkbox" class="rounded border-stone-300 text-rose-500 focus:ring-rose-300" />
                                Hapus gambar lama
                            </label>
                        </div>
                        <p v-if="form.errors.image" class="text-sm text-rose-600">{{ form.errors.image }}</p>
                    </div>

                    <p v-if="form.errors.remove_image" class="text-sm text-rose-600">{{ form.errors.remove_image }}</p>

                    <div class="flex gap-3">
                        <button type="submit" :disabled="form.processing" class="rounded-full bg-rose-500 px-5 py-3 text-sm font-semibold text-white hover:bg-rose-600 disabled:opacity-70">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Category' }}
                        </button>
                        <Link :href="route('admin.categories.index')" class="rounded-full border border-stone-200 bg-white px-5 py-3 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600">
                            Kembali
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
