<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    employee: Object,
    timeLogs: Object,
    projects: Array,
    tasks: Array,
    filters: Object,
});

const filterForm = useForm({
    from: props.filters?.from || '',
    to: props.filters?.to || '',
    project_id: props.filters?.project_id || '',
});

function applyFilters() {
    filterForm.get(route('ess.timesheets.index'), {
        preserveState: true,
        preserveScroll: true,
    });
}

const createForm = useForm({
    project_id: null,
    task_id: null,
    work_date: null,
    hours: 1,
    is_billable: false,
    bill_rate: null,
    notes: '',
});

function submit() {
    createForm.post(route('ess.timesheets.store'));
}

function destroyLog(id) {
    if (!confirm('Delete this time log?')) return;
    createForm.delete(route('ess.timesheets.destroy', id));
}
</script>

<template>
    <Head title="My Timesheet" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">My Timesheet</h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm font-semibold text-gray-800">Add Entry</div>
                        <form class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-6" @submit.prevent="submit">
                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Project</label>
                                <select v-model="createForm.project_id" class="mt-1 w-full rounded border-gray-300">
                                    <option :value="null" disabled>Select</option>
                                    <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.code ? p.code + ' - ' : '' }}{{ p.name }}</option>
                                </select>
                                <div v-if="createForm.errors.project_id" class="mt-1 text-sm text-red-600">{{ createForm.errors.project_id }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Task (optional)</label>
                                <select v-model="createForm.task_id" class="mt-1 w-full rounded border-gray-300">
                                    <option :value="null">None</option>
                                    <option v-for="t in tasks.filter(x => !createForm.project_id || x.project_id === createForm.project_id)" :key="t.id" :value="t.id">
                                        {{ t.title }}
                                    </option>
                                </select>
                                <div v-if="createForm.errors.task_id" class="mt-1 text-sm text-red-600">{{ createForm.errors.task_id }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Date</label>
                                <input v-model="createForm.work_date" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="createForm.errors.work_date" class="mt-1 text-sm text-red-600">{{ createForm.errors.work_date }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Hours</label>
                                <input v-model="createForm.hours" type="number" step="0.25" min="0.25" max="24" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="createForm.errors.hours" class="mt-1 text-sm text-red-600">{{ createForm.errors.hours }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Notes</label>
                                <input v-model="createForm.notes" type="text" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="createForm.errors.notes" class="mt-1 text-sm text-red-600">{{ createForm.errors.notes }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                    <input v-model="createForm.is_billable" type="checkbox" class="rounded border-gray-300" />
                                    Billable
                                </label>
                                <div class="mt-2">
                                    <label class="text-sm font-medium text-gray-700">Bill Rate (optional)</label>
                                    <input v-model="createForm.bill_rate" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                    <div v-if="createForm.errors.bill_rate" class="mt-1 text-sm text-red-600">{{ createForm.errors.bill_rate }}</div>
                                </div>
                            </div>

                            <div class="sm:col-span-6 flex items-center gap-3">
                                <button
                                    type="submit"
                                    :disabled="createForm.processing"
                                    class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                                >
                                    Save
                                </button>
                                <div v-if="createForm.recentlySuccessful" class="text-sm text-green-700">Saved.</div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="mb-4 flex flex-wrap items-end gap-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">From</label>
                                <input v-model="filterForm.from" type="date" class="mt-1 w-44 rounded border-gray-300" />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">To</label>
                                <input v-model="filterForm.to" type="date" class="mt-1 w-44 rounded border-gray-300" />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Project</label>
                                <select v-model="filterForm.project_id" class="mt-1 w-64 rounded border-gray-300">
                                    <option value="">All</option>
                                    <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.code ? p.code + ' - ' : '' }}{{ p.name }}</option>
                                </select>
                            </div>
                            <button
                                type="button"
                                @click="applyFilters"
                                :disabled="filterForm.processing"
                                class="inline-flex items-center rounded-md border px-3 py-2 text-sm font-medium hover:bg-gray-50 disabled:opacity-50"
                            >
                                Apply
                            </button>
                            <Link :href="route('ess.timesheets.index')" class="text-sm text-gray-600 hover:text-gray-900">Reset</Link>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-sm font-semibold text-gray-700">
                                        <th class="px-3 py-2">Date</th>
                                        <th class="px-3 py-2">Project</th>
                                        <th class="px-3 py-2">Task</th>
                                        <th class="px-3 py-2">Hours</th>
                                        <th class="px-3 py-2">Billable</th>
                                        <th class="px-3 py-2">Notes</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="r in timeLogs.data" :key="r.id" class="text-sm">
                                        <td class="px-3 py-2">{{ r.work_date }}</td>
                                        <td class="px-3 py-2">{{ r.project?.code ? r.project.code + ' - ' : '' }}{{ r.project?.name }}</td>
                                        <td class="px-3 py-2">{{ r.task?.title || '-' }}</td>
                                        <td class="px-3 py-2">{{ r.hours }}</td>
                                        <td class="px-3 py-2">{{ r.is_billable ? 'Yes' : 'No' }}</td>
                                        <td class="px-3 py-2">{{ r.notes || '-' }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <button type="button" class="text-sm text-red-600 hover:text-red-800" @click="destroyLog(r.id)">Delete</button>
                                        </td>
                                    </tr>

                                    <tr v-if="!timeLogs.data?.length" class="text-sm">
                                        <td class="px-3 py-3 text-gray-500" colspan="7">No entries.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ timeLogs.from || 0 }} to {{ timeLogs.to || 0 }} of {{ timeLogs.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link v-if="timeLogs.prev_page_url" :href="timeLogs.prev_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Prev</Link>
                                <Link v-if="timeLogs.next_page_url" :href="timeLogs.next_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Next</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
