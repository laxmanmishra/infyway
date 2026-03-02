<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    record: Object,
    employees: Array,
});

const form = useForm({
    employee_id: props.record.employee_id,
    work_date: props.record.work_date,
    check_in_at: props.record.check_in_at || null,
    check_out_at: props.record.check_out_at || null,
    hours_worked: props.record.hours_worked ?? null,
    status: props.record.status,
    notes: props.record.notes || '',
});

const deleteForm = useForm({});

function submit() {
    form.put(route('attendance-records.update', props.record.id));
}

function destroyRecord() {
    deleteForm.delete(route('attendance-records.destroy', props.record.id));
}
</script>

<template>
    <Head title="Edit Attendance Record" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Attendance Record</h2>
                <Link :href="route('attendance-records.show', record.id)" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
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
                                    <option v-for="e in employees" :key="e.id" :value="e.id">
                                        {{ e.first_name }}{{ e.last_name ? ' ' + e.last_name : '' }}
                                    </option>
                                </select>
                                <div v-if="form.errors.employee_id" class="mt-1 text-sm text-red-600">{{ form.errors.employee_id }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Work Date</label>
                                <input v-model="form.work_date" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.work_date" class="mt-1 text-sm text-red-600">{{ form.errors.work_date }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Check In</label>
                                <input v-model="form.check_in_at" type="time" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.check_in_at" class="mt-1 text-sm text-red-600">{{ form.errors.check_in_at }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Check Out</label>
                                <input v-model="form.check_out_at" type="time" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.check_out_at" class="mt-1 text-sm text-red-600">{{ form.errors.check_out_at }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Hours Worked</label>
                                <input v-model="form.hours_worked" type="number" step="0.25" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.hours_worked" class="mt-1 text-sm text-red-600">{{ form.errors.hours_worked }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <select v-model="form.status" class="mt-1 w-full rounded border-gray-300">
                                    <option value="present">present</option>
                                    <option value="absent">absent</option>
                                    <option value="leave">leave</option>
                                    <option value="holiday">holiday</option>
                                </select>
                                <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Notes</label>
                                <textarea v-model="form.notes" rows="3" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.notes" class="mt-1 text-sm text-red-600">{{ form.errors.notes }}</div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                                >
                                    Save
                                </button>
                                <div v-if="form.recentlySuccessful" class="text-sm text-green-700">Saved.</div>
                            </div>

                            <button
                                type="button"
                                @click="destroyRecord"
                                :disabled="deleteForm.processing"
                                class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
                            >
                                Delete
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
