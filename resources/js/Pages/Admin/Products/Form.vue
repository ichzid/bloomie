<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    product: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        required: true,
    },
    badgeOptions: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    category_id: props.product?.category_id ?? '',
    name: props.product?.name ?? '',
    slug: props.product?.slug ?? '',
    description: props.product?.description ?? '',
    price: props.product?.price ?? 0,
    stock: props.product?.stock ?? 0,
    weight: props.product?.weight ?? 0,
    is_active: props.product?.is_active ?? true,
    is_featured: props.product?.is_featured ?? false,
    badge: props.product?.badge ?? '',
    images: [],
    replace_images: false,
    variants: props.product?.variants?.length
        ? props.product.variants
        : [{ type: 'size', value: '', price_modifier: 0, stock: 0 }],
});

const addVariant = () => {
    form.variants.push({
        type: 'size',
        value: '',
        price_modifier: 0,
        stock: 0,
    });
};

const removeVariant = (index) => {
    form.variants.splice(index, 1);
};

const submit = () => {
    const options = {
        forceFormData: true,
    };

    if (props.product) {
        form
            .transform((data) => ({
                ...data,
                _method: 'put',
            }))
            .post(route('admin.products.update', props.product.id), options);

        return;
    }

    form.post(route('admin.products.store'), options);
};
</script>

<template>
    <AdminLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ product ? 'Edit Product' : 'Create Product' }}
            </h2>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <form class="space-y-6 rounded-3xl bg-white p-6 shadow-sm" @submit.prevent="submit">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Kategori</label>
                            <select v-model="form.category_id" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200">
                                <option value="">Pilih kategori</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                            </select>
                            <p v-if="form.errors.category_id" class="text-sm text-rose-600">{{ form.errors.category_id }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Nama</label>
                            <input v-model="form.name" type="text" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <p v-if="form.errors.name" class="text-sm text-rose-600">{{ form.errors.name }}</p>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Slug</label>
                            <input v-model="form.slug" type="text" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <p v-if="form.errors.slug" class="text-sm text-rose-600">{{ form.errors.slug }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Badge</label>
                            <select v-model="form.badge" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200">
                                <option value="">Tanpa badge</option>
                                <option v-for="badge in badgeOptions" :key="badge" :value="badge">{{ badge }}</option>
                            </select>
                            <p v-if="form.errors.badge" class="text-sm text-rose-600">{{ form.errors.badge }}</p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-stone-700">Deskripsi</label>
                        <textarea v-model="form.description" rows="5" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                        <p v-if="form.errors.description" class="text-sm text-rose-600">{{ form.errors.description }}</p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Harga</label>
                            <input v-model.number="form.price" type="number" min="0" step="0.01" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <p v-if="form.errors.price" class="text-sm text-rose-600">{{ form.errors.price }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Stok</label>
                            <input v-model.number="form.stock" type="number" min="0" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <p v-if="form.errors.stock" class="text-sm text-rose-600">{{ form.errors.stock }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-stone-700">Berat (gram)</label>
                            <input v-model.number="form.weight" type="number" min="0" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <p v-if="form.errors.weight" class="text-sm text-rose-600">{{ form.errors.weight }}</p>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <label class="flex items-center gap-3 rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm font-semibold text-stone-700">
                            <input v-model="form.is_active" type="checkbox" class="rounded border-stone-300 text-rose-500 focus:ring-rose-300" />
                            Produk aktif
                        </label>
                        <label class="flex items-center gap-3 rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm font-semibold text-stone-700">
                            <input v-model="form.is_featured" type="checkbox" class="rounded border-stone-300 text-rose-500 focus:ring-rose-300" />
                            Tampilkan sebagai featured
                        </label>
                    </div>

                    <div class="space-y-4 rounded-3xl border border-stone-100 p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div class="text-lg font-semibold text-stone-900">Variants</div>
                            <button type="button" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600" @click="addVariant">
                                Tambah Variant
                            </button>
                        </div>

                        <div v-for="(variant, index) in form.variants" :key="index" class="grid gap-4 rounded-2xl border border-stone-100 p-4 md:grid-cols-[10rem_1fr_10rem_10rem_auto]">
                            <select v-model="variant.type" class="rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200">
                                <option value="size">Size</option>
                                <option value="color">Color</option>
                            </select>
                            <input v-model="variant.value" type="text" placeholder="Contoh: Large / Pink" class="rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <input v-model.number="variant.price_modifier" type="number" min="0" step="0.01" placeholder="Modifier" class="rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <input v-model.number="variant.stock" type="number" min="0" placeholder="Stok" class="rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                            <button type="button" class="rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100" @click="removeVariant(index)">
                                Hapus
                            </button>
                        </div>

                        <p v-if="form.errors.variants" class="text-sm text-rose-600">{{ form.errors.variants }}</p>
                        <p v-if="form.errors['variants.0.type']" class="text-sm text-rose-600">{{ form.errors['variants.0.type'] }}</p>
                        <p v-if="form.errors['variants.0.value']" class="text-sm text-rose-600">{{ form.errors['variants.0.value'] }}</p>
                    </div>

                    <div class="space-y-3">
                        <label class="text-sm font-semibold text-stone-700">Gallery produk</label>
                        <input type="file" multiple accept="image/*" @input="form.images = Array.from($event.target.files)" class="block w-full text-sm text-stone-500" />
                        <label v-if="product?.images?.length" class="flex items-center gap-2 text-sm text-stone-600">
                            <input v-model="form.replace_images" type="checkbox" class="rounded border-stone-300 text-rose-500 focus:ring-rose-300" />
                            Ganti gallery lama dengan upload baru
                        </label>
                        <div v-if="product?.images?.length" class="flex flex-wrap gap-3">
                            <img v-for="image in product.images" :key="image.id" :src="image.url" alt="" class="h-20 w-20 rounded-2xl object-cover" />
                        </div>
                        <p v-if="form.errors.images" class="text-sm text-rose-600">{{ form.errors.images }}</p>
                        <p v-if="form.errors['images.0']" class="text-sm text-rose-600">{{ form.errors['images.0'] }}</p>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" :disabled="form.processing" class="rounded-full bg-rose-500 px-5 py-3 text-sm font-semibold text-white hover:bg-rose-600 disabled:opacity-70">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Product' }}
                        </button>
                        <Link :href="route('admin.products.index')" class="rounded-full border border-stone-200 bg-white px-5 py-3 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600">
                            Kembali
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
