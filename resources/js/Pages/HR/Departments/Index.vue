<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    departments: Object,
});
</script>

<template>
    <Head title="Departments" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Departments</h2>
                <Link
                    :href="route('departments.create')"
                    class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                >
                    New Department
                </Link>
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
                                        <th class="px-3 py-2">Active</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="d in departments.data" :key="d.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ d.name }}</td>
                                        <td class="px-3 py-2">{{ d.code || '-' }}</td>
                                        <td class="px-3 py-2">{{ d.is_active ? 'Yes' : 'No' }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <Link :href="route('departments.show', d.id)" class="text-indigo-600 hover:text-indigo-900">View</Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ departments.from || 0 }} to {{ departments.to || 0 }} of {{ departments.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link v-if="departments.prev_page_url" :href="departments.prev_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Prev</Link>
                                <Link v-if="departments.next_page_url" :href="departments.next_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Next</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
