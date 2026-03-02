<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    vendor: Object,
});

const form = useForm({
    name: props.vendor.name || '',
    code: props.vendor.code || '',
    email: props.vendor.email || '',
    phone: props.vendor.phone || '',
    billing_address: props.vendor.billing_address || '',
    tax_number: props.vendor.tax_number || '',
    is_active: !!props.vendor.is_active,
});

const deleteForm = useForm({});

function submit() {
    form.put(route('vendors.update', props.vendor.id));
}

function destroyVendor() {
    deleteForm.delete(route('vendors.destroy', props.vendor.id));
}
</script>

<template>
    <Head title="Edit Vendor" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Vendor</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('vendors.show', vendor.id)" class="text-sm text-gray-600 hover:text-gray-900">View</Link>
                    <Link :href="route('vendors.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Name</label>
                                <input v-model="form.name" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Code</label>
                                <input v-model="form.code" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Email</label>
                                <input v-model="form.email" type="email" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Phone</label>
                                <input v-model="form.phone" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Billing Address</label>
                                <textarea v-model="form.billing_address" class="mt-1 w-full rounded border-gray-300" rows="3" />
                                <div v-if="form.errors.billing_address" class="mt-1 text-sm text-red-600">{{ form.errors.billing_address }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Tax Number (GSTIN/TRN)</label>
                                <input v-model="form.tax_number" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.tax_number" class="mt-1 text-sm text-red-600">{{ form.errors.tax_number }}</div>
                            </div>

                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" v-model="form.is_active" />
                                <span>Active</span>
                            </label>
                        </div>

                        <div class="mt-6 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                                >
                                    Save
                                </button>
                                <div v-if="form.recentlySuccessful" class="text-sm text-green-700">Saved.</div>
                            </div>

                            <button
                                type="button"
                                @click="destroyVendor"
                                :disabled="deleteForm.processing"
                                class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
                            >
                                Delete
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
