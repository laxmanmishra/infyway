<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    employees: Object,
});
</script>

<template>
    <Head title="Employees" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Employees</h2>
                <div class="flex items-center gap-2">
                    <a
                        :href="route('employees.export.csv')"
                        class="inline-flex items-center rounded-md border px-3 py-2 text-sm font-medium hover:bg-gray-50"
                    >
                        Export CSV
                    </a>
                    <Link
                        :href="route('employees.create')"
                        class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                    >
                        New Employee
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-sm font-semibold text-gray-700">
                                        <th class="px-3 py-2">Name</th>
                                        <th class="px-3 py-2">Code</th>
                                        <th class="px-3 py-2">Department</th>
                                        <th class="px-3 py-2">Status</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="e in employees.data" :key="e.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">
                                            {{ e.first_name }}{{ e.last_name ? ' ' + e.last_name : '' }}
                                        </td>
                                        <td class="px-3 py-2">{{ e.employee_code || '-' }}</td>
                                        <td class="px-3 py-2">{{ e.department?.name || '-' }}</td>
                                        <td class="px-3 py-2">{{ e.status }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <Link :href="route('employees.show', e.id)" class="text-indigo-600 hover:text-indigo-900">View</Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ employees.from || 0 }} to {{ employees.to || 0 }} of {{ employees.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link v-if="employees.prev_page_url" :href="employees.prev_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Prev</Link>
                                <Link v-if="employees.next_page_url" :href="employees.next_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Next</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
