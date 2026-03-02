<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    vendor: Object,
});
</script>

<template>
    <Head title="Vendor" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Vendor</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('purchase-invoices.index', { vendor_id: vendor.id })" class="text-sm text-gray-600 hover:text-gray-900">Bills</Link>
                    <Link :href="route('purchase-invoices.create', { vendor_id: vendor.id })" class="text-sm text-gray-600 hover:text-gray-900">New Bill</Link>
                    <Link :href="route('vendors.edit', vendor.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('vendors.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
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
                                <div class="font-medium">{{ vendor.name }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Code</div>
                                <div class="font-medium">{{ vendor.code || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Email</div>
                                <div class="font-medium">{{ vendor.email || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Phone</div>
                                <div class="font-medium">{{ vendor.phone || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Billing Address</div>
                                <div class="font-medium">{{ vendor.billing_address || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Tax Number</div>
                                <div class="font-medium">{{ vendor.tax_number || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Active</div>
                                <div class="font-medium">{{ vendor.is_active ? 'Yes' : 'No' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
