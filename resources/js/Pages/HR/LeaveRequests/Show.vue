<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    leaveRequest: Object,
});

const approveForm = useForm({});
const rejectForm = useForm({});

function approve() {
    approveForm.post(route('leave-requests.approve', props.leaveRequest.id));
}

function reject() {
    rejectForm.post(route('leave-requests.reject', props.leaveRequest.id));
}
</script>

<template>
    <Head title="Leave Request" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Leave Request</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('leave-requests.edit', leaveRequest.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('leave-requests.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-2 text-sm">
                            <div>
                                <span class="font-semibold">Employee:</span>
                                {{ leaveRequest.employee?.first_name }}{{ leaveRequest.employee?.last_name ? ' ' + leaveRequest.employee.last_name : '' }}
                            </div>
                            <div><span class="font-semibold">Type:</span> {{ leaveRequest.leave_type?.name || '-' }}</div>
                            <div><span class="font-semibold">From:</span> {{ leaveRequest.start_date }}</div>
                            <div><span class="font-semibold">To:</span> {{ leaveRequest.end_date }}</div>
                            <div><span class="font-semibold">Days:</span> {{ leaveRequest.days }}</div>
                            <div><span class="font-semibold">Status:</span> {{ leaveRequest.status }}</div>
                            <div><span class="font-semibold">Approved By:</span> {{ leaveRequest.approved_by?.name || '-' }}</div>
                            <div><span class="font-semibold">Approved At:</span> {{ leaveRequest.approved_at || '-' }}</div>
                            <div><span class="font-semibold">Reason:</span> {{ leaveRequest.reason || '-' }}</div>
                        </div>

                        <div v-if="leaveRequest.status === 'pending'" class="mt-6 flex items-center gap-3">
                            <button
                                type="button"
                                @click="approve"
                                :disabled="approveForm.processing"
                                class="inline-flex items-center rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 disabled:opacity-50"
                            >
                                Approve
                            </button>
                            <button
                                type="button"
                                @click="reject"
                                :disabled="rejectForm.processing"
                                class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
                            >
                                Reject
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
