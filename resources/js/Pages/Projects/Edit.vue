<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    project: Object,
    customers: Array,
});

const form = useForm({
    customer_id: props.project.customer_id ?? null,
    code: props.project.code ?? null,
    name: props.project.name,
    description: props.project.description ?? null,
    start_date: props.project.start_date,
    end_date: props.project.end_date,
    status: props.project.status,
    currency_code: props.project.currency_code,
    budget_amount: props.project.budget_amount,
    cost_amount: props.project.cost_amount,
});

function submit() {
    form.put(route('projects.update', props.project.id));
}
</script>

<template>
    <Head title="Edit Project" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Project</h2>
                <Link :href="route('projects.show', project.id)" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Customer</label>
                                <select v-model="form.customer_id" class="mt-1 w-full rounded border-gray-300">
                                    <option :value="null">None</option>
                                    <option v-for="c in customers" :key="c.id" :value="c.id">{{ c.name }}</option>
                                </select>
                                <div v-if="form.errors.customer_id" class="mt-1 text-sm text-red-600">{{ form.errors.customer_id }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Code</label>
                                <input v-model="form.code" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Name</label>
                                <input v-model="form.name" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Description</label>
                                <textarea v-model="form.description" class="mt-1 w-full rounded border-gray-300" rows="3" />
                                <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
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
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <select v-model="form.status" class="mt-1 w-full rounded border-gray-300">
                                    <option value="planning">planning</option>
                                    <option value="active">active</option>
                                    <option value="on_hold">on_hold</option>
                                    <option value="completed">completed</option>
                                </select>
                                <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Currency</label>
                                <input v-model="form.currency_code" maxlength="3" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.currency_code" class="mt-1 text-sm text-red-600">{{ form.errors.currency_code }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Budget Amount</label>
                                <input v-model="form.budget_amount" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.budget_amount" class="mt-1 text-sm text-red-600">{{ form.errors.budget_amount }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Cost Amount</label>
                                <input v-model="form.cost_amount" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.cost_amount" class="mt-1 text-sm text-red-600">{{ form.errors.cost_amount }}</div>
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
