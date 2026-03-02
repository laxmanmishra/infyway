<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    warehouse: Object,
});
</script>

<template>
    <Head title="Warehouse" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Warehouse</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('warehouses.edit', warehouse.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('warehouses.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-2 text-sm">
                            <div><span class="font-semibold">Code:</span> {{ warehouse.code || '-' }}</div>
                            <div><span class="font-semibold">Name:</span> {{ warehouse.name }}</div>
                            <div><span class="font-semibold">Active:</span> {{ warehouse.is_active ? 'Yes' : 'No' }}</div>
                            <div><span class="font-semibold">Address:</span> {{ warehouse.address || '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
