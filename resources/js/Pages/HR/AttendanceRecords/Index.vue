<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    records: Object,
    filters: Object,
});

const filterForm = useForm({
    from: props.filters?.from || '',
    to: props.filters?.to || '',
    status: props.filters?.status || '',
});

function applyFilters() {
    filterForm.get(route('attendance-records.index'), {
        preserveState: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Attendance" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Attendance</h2>
                <Link
                    :href="route('attendance-records.create')"
                    class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                >
                    New Record
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-4 grid grid-cols-1 items-end gap-3 sm:grid-cols-4">
                            <div>
                                <label class="text-sm font-medium text-gray-700">From</label>
                                <input v-model="filterForm.from" type="date" class="mt-1 w-full rounded border-gray-300" />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">To</label>
                                <input v-model="filterForm.to" type="date" class="mt-1 w-full rounded border-gray-300" />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <select v-model="filterForm.status" class="mt-1 w-full rounded border-gray-300">
                                    <option value="">All</option>
                                    <option value="present">present</option>
                                    <option value="absent">absent</option>
                                    <option value="leave">leave</option>
                                    <option value="holiday">holiday</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-3">
                                <button
                                    type="button"
                                    @click="applyFilters"
                                    :disabled="filterForm.processing"
                                    class="inline-flex items-center rounded-md border px-3 py-2 text-sm font-medium hover:bg-gray-50 disabled:opacity-50"
                                >
                                    Apply
                                </button>
                                <Link
                                    :href="route('attendance-records.index')"
                                    class="text-sm text-gray-600 hover:text-gray-900"
                                >
                                    Reset
                                </Link>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-sm font-semibold text-gray-700">
                                        <th class="px-3 py-2">Date</th>
                                        <th class="px-3 py-2">Employee</th>
                                        <th class="px-3 py-2">Check In</th>
                                        <th class="px-3 py-2">Check Out</th>
                                        <th class="px-3 py-2">Hours</th>
                                        <th class="px-3 py-2">Status</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="r in records.data" :key="r.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ r.work_date }}</td>
                                        <td class="px-3 py-2">
                                            {{ r.employee?.first_name }}{{ r.employee?.last_name ? ' ' + r.employee.last_name : '' }}
                                        </td>
                                        <td class="px-3 py-2">{{ r.check_in_at || '-' }}</td>
                                        <td class="px-3 py-2">{{ r.check_out_at || '-' }}</td>
                                        <td class="px-3 py-2">{{ r.hours_worked ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ r.status }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <Link :href="route('attendance-records.show', r.id)" class="text-indigo-600 hover:text-indigo-900">View</Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ records.from || 0 }} to {{ records.to || 0 }} of {{ records.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link v-if="records.prev_page_url" :href="records.prev_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Prev</Link>
                                <Link v-if="records.next_page_url" :href="records.next_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Next</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
