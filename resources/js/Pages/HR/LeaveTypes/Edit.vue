<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    leaveType: Object,
});

const form = useForm({
    name: props.leaveType.name,
    code: props.leaveType.code || '',
    description: props.leaveType.description || '',
    is_paid: !!props.leaveType.is_paid,
    max_days_per_year: props.leaveType.max_days_per_year ?? null,
    is_active: !!props.leaveType.is_active,
});

const deleteForm = useForm({});

function submit() {
    form.put(route('leave-types.update', props.leaveType.id));
}

function destroyLeaveType() {
    deleteForm.delete(route('leave-types.destroy', props.leaveType.id));
}
</script>

<template>
    <Head title="Edit Leave Type" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Leave Type</h2>
                <Link :href="route('leave-types.show', leaveType.id)" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Name</label>
                                <input v-model="form.name" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Code</label>
                                <input v-model="form.code" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Description</label>
                                <textarea v-model="form.description" rows="3" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Max days per year</label>
                                <input v-model="form.max_days_per_year" type="number" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.max_days_per_year" class="mt-1 text-sm text-red-600">{{ form.errors.max_days_per_year }}</div>
                            </div>

                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" v-model="form.is_paid" />
                                <span>Paid</span>
                            </label>

                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" v-model="form.is_active" />
                                <span>Active</span>
                            </label>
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
                                @click="destroyLeaveType"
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
