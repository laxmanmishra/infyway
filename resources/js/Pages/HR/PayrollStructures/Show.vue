<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    structure: Object,
});
</script>

<template>
    <Head title="Payroll Structure" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Payroll Structure</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('payroll-structures.edit', structure.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('payroll-structures.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-2 text-sm">
                            <div><span class="font-semibold">Name:</span> {{ structure.name }}</div>
                            <div><span class="font-semibold">Code:</span> {{ structure.code || '-' }}</div>
                            <div><span class="font-semibold">Currency:</span> {{ structure.currency_code }}</div>
                            <div><span class="font-semibold">Active:</span> {{ structure.is_active ? 'Yes' : 'No' }}</div>
                            <div><span class="font-semibold">Description:</span> {{ structure.description || '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
