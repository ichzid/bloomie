<script setup>
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    settings: {
        type: Object,
        required: true,
    },
    settingMeta: {
        type: Object,
        required: true,
    },
    paymentAccounts: {
        type: Array,
        required: true,
    },
});

const page = usePage();

const settingsForm = useForm({
    shop: {
        name: props.settings.shop.name ?? '',
        tagline: props.settings.shop.tagline ?? '',
        whatsapp_number: props.settings.shop.whatsapp_number ?? '',
        address: props.settings.shop.address ?? '',
        instagram: props.settings.shop.instagram ?? '',
        facebook: props.settings.shop.facebook ?? '',
    },
});

const accountForm = useForm({
    bank_name: '',
    account_number: '',
    account_name: '',
    is_active: true,
    sort_order: 0,
});

const editingAccountId = ref(null);
const deletingAccount = ref(null);

const shopFields = computed(() => [
    { key: 'name', label: 'Nama toko', type: 'text', rows: null },
    { key: 'tagline', label: 'Tagline', type: 'text', rows: null },
    { key: 'whatsapp_number', label: 'Nomor WhatsApp toko', type: 'text', rows: null },
    { key: 'address', label: 'Alamat toko', type: 'textarea', rows: 4 },
    { key: 'instagram', label: 'Instagram', type: 'text', rows: null },
    { key: 'facebook', label: 'Facebook', type: 'text', rows: null },
]);

const saveSettings = () => {
    settingsForm.patch(route('admin.settings.update'), {
        preserveScroll: true,
    });
};

const startCreateAccount = () => {
    editingAccountId.value = null;
    accountForm.reset();
    accountForm.clearErrors();
    accountForm.is_active = true;
    accountForm.sort_order = props.paymentAccounts.length + 1;
};

const startEditAccount = (account) => {
    editingAccountId.value = account.id;
    accountForm.bank_name = account.bank_name;
    accountForm.account_number = account.account_number;
    accountForm.account_name = account.account_name;
    accountForm.is_active = account.is_active;
    accountForm.sort_order = account.sort_order;
    accountForm.clearErrors();
};

const cancelAccountForm = () => {
    editingAccountId.value = null;
    accountForm.reset();
    accountForm.clearErrors();
    accountForm.is_active = true;
    accountForm.sort_order = 0;
};

const submitAccount = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => cancelAccountForm(),
    };

    if (editingAccountId.value) {
        accountForm
            .transform((data) => ({
                ...data,
                _method: 'put',
            }))
            .post(route('admin.payment-accounts.update', editingAccountId.value), options);

        return;
    }

    accountForm.post(route('admin.payment-accounts.store'), options);
};

const requestDeleteAccount = (account) => {
    deletingAccount.value = account;
};

const closeDeleteDialog = () => {
    deletingAccount.value = null;
};

const confirmDeleteAccount = () => {
    if (!deletingAccount.value) {
        return;
    }

    accountForm.delete(route('admin.payment-accounts.destroy', deletingAccount.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            if (editingAccountId.value === deletingAccount.value.id) {
                cancelAccountForm();
            }

            closeDeleteDialog();
        },
        onFinish: () => {
            closeDeleteDialog();
        },
    });
};
</script>

<template>
    <AdminLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        Settings
                    </h2>
                    <p class="mt-1 text-sm text-stone-500">
                        Kelola profil toko dan rekening pembayaran manual Bloome.
                    </p>
                </div>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div
                    v-if="page.props.flash.success"
                    class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700"
                >
                    {{ page.props.flash.success }}
                </div>
                <div
                    v-if="page.props.flash.error"
                    class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-700"
                >
                    {{ page.props.flash.error }}
                </div>

                <form class="rounded-3xl bg-white p-6 shadow-sm" @submit.prevent="saveSettings">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-lg font-semibold text-stone-900">Profil toko</div>
                            <div class="text-sm text-stone-500">Informasi ini dipakai di storefront, checkout, dan link WhatsApp konfirmasi.</div>
                        </div>
                        <button
                            type="submit"
                            :disabled="settingsForm.processing"
                            class="rounded-full bg-rose-500 px-5 py-3 text-sm font-semibold text-white hover:bg-rose-600 disabled:opacity-70"
                        >
                            {{ settingsForm.processing ? 'Menyimpan...' : 'Simpan Settings' }}
                        </button>
                    </div>

                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        <div
                            v-for="field in shopFields"
                            :key="field.key"
                            class="space-y-2"
                            :class="field.type === 'textarea' ? 'md:col-span-2' : ''"
                        >
                            <label class="text-sm font-semibold text-stone-700">
                                {{ field.label }}
                            </label>
                            <input
                                v-if="field.type === 'text'"
                                v-model="settingsForm.shop[field.key]"
                                type="text"
                                class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200"
                            />
                            <textarea
                                v-else
                                v-model="settingsForm.shop[field.key]"
                                :rows="field.rows"
                                class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200"
                            />
                            <p class="text-xs leading-6 text-stone-400">
                                {{ settingMeta.shop[field.key].description }}
                            </p>
                            <p v-if="settingsForm.errors[`shop.${field.key}`]" class="text-sm text-rose-600">
                                {{ settingsForm.errors[`shop.${field.key}`] }}
                            </p>
                        </div>
                    </div>
                </form>

                <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
                    <div class="rounded-3xl bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <div class="text-lg font-semibold text-stone-900">Rekening pembayaran</div>
                                <div class="text-sm text-stone-500">Daftar rekening aktif ini akan tampil otomatis di checkout dan halaman sukses order.</div>
                            </div>
                            <button
                                type="button"
                                class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600"
                                @click="startCreateAccount"
                            >
                                Tambah Rekening
                            </button>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div
                                v-for="account in paymentAccounts"
                                :key="account.id"
                                class="flex flex-col gap-4 rounded-2xl border border-stone-100 p-5 md:flex-row md:items-center md:justify-between"
                            >
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <div class="font-semibold text-stone-900">{{ account.bank_name }}</div>
                                        <span
                                            class="rounded-full px-3 py-1 text-xs font-semibold"
                                            :class="account.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-600'"
                                        >
                                            {{ account.is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <div class="mt-2 text-sm text-stone-500">{{ account.account_number }}</div>
                                    <div class="text-sm text-stone-500">a.n {{ account.account_name }}</div>
                                    <div class="mt-1 text-xs uppercase tracking-[0.2em] text-stone-400">Sort {{ account.sort_order }}</div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <button
                                        type="button"
                                        class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600"
                                        @click="startEditAccount(account)"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        class="rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100"
                                        @click="requestDeleteAccount(account)"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-if="paymentAccounts.length === 0" class="py-10 text-center text-sm text-stone-500">
                            Belum ada rekening pembayaran.
                        </div>
                    </div>

                    <form class="rounded-3xl bg-white p-6 shadow-sm" @submit.prevent="submitAccount">
                        <div class="text-lg font-semibold text-stone-900">
                            {{ editingAccountId ? 'Edit rekening' : 'Form rekening baru' }}
                        </div>
                        <div class="mt-1 text-sm text-stone-500">
                            Isi rekening transfer yang ingin ditampilkan ke customer.
                        </div>

                        <div class="mt-6 space-y-4">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-stone-700">Nama bank / e-wallet</label>
                                <input v-model="accountForm.bank_name" type="text" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                                <p v-if="accountForm.errors.bank_name" class="text-sm text-rose-600">{{ accountForm.errors.bank_name }}</p>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-stone-700">Nomor rekening</label>
                                <input v-model="accountForm.account_number" type="text" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                                <p v-if="accountForm.errors.account_number" class="text-sm text-rose-600">{{ accountForm.errors.account_number }}</p>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-stone-700">Nama pemilik rekening</label>
                                <input v-model="accountForm.account_name" type="text" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                                <p v-if="accountForm.errors.account_name" class="text-sm text-rose-600">{{ accountForm.errors.account_name }}</p>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-stone-700">Urutan tampil</label>
                                <input v-model.number="accountForm.sort_order" type="number" min="0" class="w-full rounded-2xl border-stone-200 bg-stone-50 text-sm focus:border-rose-300 focus:ring-rose-200" />
                                <p v-if="accountForm.errors.sort_order" class="text-sm text-rose-600">{{ accountForm.errors.sort_order }}</p>
                            </div>

                            <label class="flex items-center gap-3 rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm font-semibold text-stone-700">
                                <input v-model="accountForm.is_active" type="checkbox" class="rounded border-stone-300 text-rose-500 focus:ring-rose-300" />
                                Tampilkan rekening ini ke customer
                            </label>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <button
                                type="submit"
                                :disabled="accountForm.processing"
                                class="rounded-full bg-rose-500 px-5 py-3 text-sm font-semibold text-white hover:bg-rose-600 disabled:opacity-70"
                            >
                                {{ accountForm.processing ? 'Menyimpan...' : editingAccountId ? 'Update Rekening' : 'Simpan Rekening' }}
                            </button>
                            <button
                                type="button"
                                class="rounded-full border border-stone-200 bg-white px-5 py-3 text-sm font-semibold text-stone-700 hover:border-rose-200 hover:text-rose-600"
                                @click="cancelAccountForm"
                            >
                                Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <ConfirmDialog
            :show="!!deletingAccount"
            title="Hapus rekening?"
            :message="deletingAccount ? `Rekening ${deletingAccount.bank_name} ${deletingAccount.account_number} akan dihapus.` : ''"
            confirm-text="Hapus"
            @cancel="closeDeleteDialog"
            @confirm="confirmDeleteAccount"
        />
    </AdminLayout>
</template>
