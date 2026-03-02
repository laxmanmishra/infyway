<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    employee: Object,
    leaveRequests: Object,
});
</script>

<template>
    <Head title="My Leave" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">My Leave</h2>
                <Link
                    :href="route('ess.leave.create')"
                    class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                >
                    Apply Leave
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
                                        <th class="px-3 py-2">Type</th>
                                        <th class="px-3 py-2">From</th>
                                        <th class="px-3 py-2">To</th>
                                        <th class="px-3 py-2">Days</th>
                                        <th class="px-3 py-2">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="r in leaveRequests.data" :key="r.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ r.leave_type?.name || '-' }}</td>
                                        <td class="px-3 py-2">{{ r.start_date }}</td>
                                        <td class="px-3 py-2">{{ r.end_date }}</td>
                                        <td class="px-3 py-2">{{ r.days }}</td>
                                        <td class="px-3 py-2">{{ r.status }}</td>
                                    </tr>

                                    <tr v-if="!leaveRequests.data?.length" class="text-sm">
                                        <td class="px-3 py-3 text-gray-500" colspan="5">No leave requests.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ leaveRequests.from || 0 }} to {{ leaveRequests.to || 0 }} of {{ leaveRequests.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link v-if="leaveRequests.prev_page_url" :href="leaveRequests.prev_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Prev</Link>
                                <Link v-if="leaveRequests.next_page_url" :href="leaveRequests.next_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Next</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
