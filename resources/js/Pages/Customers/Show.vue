<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    customer: Object,
});
</script>

<template>
    <Head :title="customer.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Customer</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('customers.edit', customer.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('customers.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-3">
                            <div>
                                <div class="text-sm text-gray-600">Name</div>
                                <div class="font-medium">{{ customer.name }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">County (Region)</div>
                                <div class="font-medium">{{ customer.region || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Email</div>
                                <div class="font-medium">{{ customer.email || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Phone</div>
                                <div class="font-medium">{{ customer.phone || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Billing Address</div>
                                <div class="font-medium">{{ customer.billing_address || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Shipping Address</div>
                                <div class="font-medium">{{ customer.shipping_address || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Tax Number</div>
                                <div class="font-medium">{{ customer.tax_number || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Currency</div>
                                <div class="font-medium">{{ customer.currency_code || '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
