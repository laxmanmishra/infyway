<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    record: Object,
});
</script>

<template>
    <Head title="Attendance Record" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Attendance Record</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('attendance-records.edit', record.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('attendance-records.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-2 text-sm">
                            <div>
                                <span class="font-semibold">Employee:</span>
                                {{ record.employee?.first_name }}{{ record.employee?.last_name ? ' ' + record.employee.last_name : '' }}
                            </div>
                            <div><span class="font-semibold">Date:</span> {{ record.work_date }}</div>
                            <div><span class="font-semibold">Check In:</span> {{ record.check_in_at || '-' }}</div>
                            <div><span class="font-semibold">Check Out:</span> {{ record.check_out_at || '-' }}</div>
                            <div><span class="font-semibold">Hours:</span> {{ record.hours_worked ?? '-' }}</div>
                            <div><span class="font-semibold">Status:</span> {{ record.status }}</div>
                            <div><span class="font-semibold">Notes:</span> {{ record.notes || '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
