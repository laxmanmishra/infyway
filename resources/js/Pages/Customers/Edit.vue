<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    customer: Object,
    currencies: Array,
    defaultCurrencyCode: String,
});

const form = useForm({
    name: props.customer.name || '',
    region: props.customer.region || '',
    email: props.customer.email || '',
    phone: props.customer.phone || '',
    billing_address: props.customer.billing_address || '',
    shipping_address: props.customer.shipping_address || '',
    tax_number: props.customer.tax_number || '',
    currency_code: props.customer.currency_code || props.defaultCurrencyCode || '',
});

function submit() {
    form.put(route('customers.update', props.customer.id));
}
</script>

<template>
    <Head title="Edit Customer" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Customer</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('customers.show', customer.id)" class="text-sm text-gray-600 hover:text-gray-900">View</Link>
                    <Link :href="route('customers.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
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
                                <label class="text-sm font-medium text-gray-700">County (Region)</label>
                                <input v-model="form.region" class="mt-1 w-full rounded border-gray-300" placeholder="e.g. North America, EMEA" />
                                <div v-if="form.errors.region" class="mt-1 text-sm text-red-600">{{ form.errors.region }}</div>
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
                                <label class="text-sm font-medium text-gray-700">Shipping Address</label>
                                <textarea v-model="form.shipping_address" class="mt-1 w-full rounded border-gray-300" rows="3" placeholder="Add shipping address if different from billing" />
                                <div v-if="form.errors.shipping_address" class="mt-1 text-sm text-red-600">{{ form.errors.shipping_address }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Tax Number (GSTIN/TRN)</label>
                                <input v-model="form.tax_number" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.tax_number" class="mt-1 text-sm text-red-600">{{ form.errors.tax_number }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Currency</label>
                                <select v-model="form.currency_code" class="mt-1 w-full rounded border-gray-300">
                                    <option value="">Select currency</option>
                                    <option v-for="c in props.currencies" :key="c.code" :value="c.code">
                                        {{ c.code }} - {{ c.name }}
                                    </option>
                                </select>
                                <div v-if="form.errors.currency_code" class="mt-1 text-sm text-red-600">{{ form.errors.currency_code }}</div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center gap-3">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                            >
                                Save
                            </button>
                            <div v-if="form.recentlySuccessful" class="text-sm text-green-700">Saved.</div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
