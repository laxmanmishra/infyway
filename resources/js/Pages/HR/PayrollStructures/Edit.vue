<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    structure: Object,
});

const form = useForm({
    name: props.structure.name,
    code: props.structure.code || '',
    description: props.structure.description || '',
    currency_code: props.structure.currency_code,
    is_active: !!props.structure.is_active,
});

const deleteForm = useForm({});

function submit() {
    form.put(route('payroll-structures.update', props.structure.id));
}

function destroyStructure() {
    deleteForm.delete(route('payroll-structures.destroy', props.structure.id));
}
</script>

<template>
    <Head title="Edit Payroll Structure" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Payroll Structure</h2>
                <Link :href="route('payroll-structures.show', structure.id)" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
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
                                <label class="text-sm font-medium text-gray-700">Currency</label>
                                <input v-model="form.currency_code" maxlength="3" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.currency_code" class="mt-1 text-sm text-red-600">{{ form.errors.currency_code }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Description</label>
                                <textarea v-model="form.description" rows="3" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                            </div>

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
                                @click="destroyStructure"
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
