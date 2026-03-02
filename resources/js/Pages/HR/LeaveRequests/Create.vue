<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    employees: Array,
    leaveTypes: Array,
});

const form = useForm({
    employee_id: null,
    leave_type_id: null,
    start_date: null,
    end_date: null,
    days: null,
    reason: '',
});

function submit() {
    form.post(route('leave-requests.store'));
}
</script>

<template>
    <Head title="Create Leave Request" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Create Leave Request</h2>
                <Link :href="route('leave-requests.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Employee</label>
                                <select v-model="form.employee_id" class="mt-1 w-full rounded border-gray-300">
                                    <option :value="null" disabled>Select</option>
                                    <option v-for="e in employees" :key="e.id" :value="e.id">
                                        {{ e.first_name }}{{ e.last_name ? ' ' + e.last_name : '' }}
                                    </option>
                                </select>
                                <div v-if="form.errors.employee_id" class="mt-1 text-sm text-red-600">{{ form.errors.employee_id }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Leave Type</label>
                                <select v-model="form.leave_type_id" class="mt-1 w-full rounded border-gray-300">
                                    <option :value="null" disabled>Select</option>
                                    <option v-for="t in leaveTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
                                </select>
                                <div v-if="form.errors.leave_type_id" class="mt-1 text-sm text-red-600">{{ form.errors.leave_type_id }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Start Date</label>
                                <input v-model="form.start_date" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.start_date" class="mt-1 text-sm text-red-600">{{ form.errors.start_date }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">End Date</label>
                                <input v-model="form.end_date" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.end_date" class="mt-1 text-sm text-red-600">{{ form.errors.end_date }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Days (optional)</label>
                                <input v-model="form.days" type="number" step="0.5" min="0.5" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.days" class="mt-1 text-sm text-red-600">{{ form.errors.days }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Reason</label>
                                <textarea v-model="form.reason" rows="3" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.reason" class="mt-1 text-sm text-red-600">{{ form.errors.reason }}</div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center gap-3">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                            >
                                Save
                            </button>
                            <div v-if="form.recentlySuccessful" class="text-sm text-green-700">Saved.</div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
