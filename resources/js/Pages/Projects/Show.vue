<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    project: Object,
    employees: Array,
    totals: Object,
    costSummary: Object,
});

const taskForm = useForm({
    title: '',
    priority: 'medium',
    status: 'todo',
    assigned_employee_id: null,
    start_date: null,
    due_date: null,
    estimated_hours: 0,
});

const milestoneForm = useForm({
    title: '',
    due_date: null,
    status: 'pending',
});

const timeLogForm = useForm({
    employee_id: props.employees?.[0]?.id || null,
    task_id: null,
    work_date: new Date().toISOString().slice(0, 10),
    hours: 1,
    is_billable: false,
    bill_rate: null,
    notes: null,
});

const deleteForm = useForm({});

function addTask() {
    taskForm.post(route('projects.tasks.store', props.project.id), {
        onSuccess: () => taskForm.reset('title', 'assigned_employee_id', 'start_date', 'due_date', 'estimated_hours'),
    });
}

function addMilestone() {
    milestoneForm.post(route('projects.milestones.store', props.project.id), {
        onSuccess: () => milestoneForm.reset('title', 'due_date'),
    });
}

function addTimeLog() {
    timeLogForm.post(route('projects.time-logs.store', props.project.id), {
        onSuccess: () => timeLogForm.reset('hours', 'is_billable', 'bill_rate', 'notes'),
    });
}

function updateTaskStatus(task, status) {
    useForm({ status }).put(route('projects.tasks.status', { project: props.project.id, task: task.id }));
}

function deleteTask(task) {
    useForm({}).delete(route('projects.tasks.destroy', { project: props.project.id, task: task.id }));
}

function updateMilestoneStatus(m, status) {
    useForm({ status }).put(route('projects.milestones.status', { project: props.project.id, milestone: m.id }));
}

function deleteMilestone(m) {
    useForm({}).delete(route('projects.milestones.destroy', { project: props.project.id, milestone: m.id }));
}

function deleteTimeLog(l) {
    useForm({}).delete(route('projects.time-logs.destroy', { project: props.project.id, timeLog: l.id }));
}

function destroyProject() {
    deleteForm.delete(route('projects.destroy', props.project.id));
}
</script>

<template>
    <Head :title="project.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Project</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('projects.edit', project.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('projects.report', project.id)" class="text-sm text-gray-600 hover:text-gray-900">Report</Link>
                    <Link :href="route('projects.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div>
                                <div class="text-sm text-gray-600">Code</div>
                                <div class="font-medium">{{ project.code || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Customer</div>
                                <div class="font-medium">{{ project.customer?.name || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Contact</div>
                                <div class="font-medium">{{ project.contact_name || '-' }}</div>
                                <div v-if="project.contact_email" class="text-xs text-gray-500">{{ project.contact_email }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Status</div>
                                <div class="font-medium">{{ project.status }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Local Currency</div>
                                <div class="font-medium">{{ project.currency_code || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Conversion Rate</div>
                                <div class="font-medium">{{ project.conversion_rate ? project.conversion_rate + ' (local per 1 USD)' : '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Account Manager</div>
                                <div class="font-medium">{{ project.account_manager?.name || '-' }}</div>
                                <div v-if="project.account_manager?.email" class="text-xs text-gray-500">{{ project.account_manager.email }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Tool</div>
                                <div class="font-medium">{{ project.tool || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Effort / Yield</div>
                                <div class="font-medium">{{ project.effort ?? '-' }} / {{ project.yield ?? '-' }}</div>
                            </div>
                            <div class="sm:col-span-3">
                                <div class="text-sm text-gray-600">Outsourcing</div>
                                <div class="mt-1 space-y-1">
                                    <div v-if="project.outsourcing?.audio_cost != null && project.outsourcing?.audio_cost > 0" class="flex items-center gap-2">
                                        <span class="rounded bg-gray-100 px-2 py-0.5 text-xs">Audio</span>
                                        <span class="text-sm font-medium">{{ project.currency_code || '' }} {{ project.outsourcing.audio_cost }}</span>
                                    </div>
                                    <div v-if="project.outsourcing?.development_cost != null && project.outsourcing?.development_cost > 0" class="flex items-center gap-2">
                                        <span class="rounded bg-gray-100 px-2 py-0.5 text-xs">Development</span>
                                        <span class="text-sm font-medium">{{ project.currency_code || '' }} {{ project.outsourcing.development_cost }}</span>
                                    </div>
                                    <div v-if="project.outsourcing?.localization_cost != null && project.outsourcing?.localization_cost > 0" class="flex items-center gap-2">
                                        <span class="rounded bg-gray-100 px-2 py-0.5 text-xs">Localization</span>
                                        <span class="text-sm font-medium">{{ project.currency_code || '' }} {{ project.outsourcing.localization_cost }}</span>
                                    </div>
                                    <div v-if="!(project.outsourcing?.audio_cost > 0) && !(project.outsourcing?.development_cost > 0) && !(project.outsourcing?.localization_cost > 0)" class="text-gray-500">-</div>
                                </div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Start</div>
                                <div class="font-medium">{{ project.start_date_label || project.start_date || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">End</div>
                                <div class="font-medium">{{ project.end_date_label || project.end_date || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Budget</div>
                                <div class="font-medium">{{ project.budget_amount_label || `${project.currency_code || ''} ${project.budget_amount}` }}</div>
                            </div>

                            <div v-if="costSummary" class="sm:col-span-3 rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <div class="text-sm font-semibold text-gray-700 mb-3">Cost Summary</div>
                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
                                    <div>
                                        <div class="text-xs text-gray-500">Total Amount</div>
                                        <div class="font-semibold text-gray-900">{{ costSummary.total_amount_label }}</div>
                                        <div class="text-xs text-gray-500">{{ project.currency_code || '' }} (local)</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Outsource Cost</div>
                                        <div class="font-semibold text-gray-900">{{ costSummary.outsource_cost_label }}</div>
                                        <div class="text-xs text-gray-500">{{ project.currency_code || '' }} (local)</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Final Cost</div>
                                        <div class="font-semibold text-emerald-700">{{ costSummary.final_cost_label }}</div>
                                        <div class="text-xs text-gray-500">{{ project.currency_code || '' }} (local)</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Final Cost (USD)</div>
                                        <div class="font-semibold text-emerald-700">{{ costSummary.final_cost_usd_label || '-' }}</div>
                                        <div class="text-xs text-gray-500">Converted</div>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-3">
                                <div class="text-sm text-gray-600">Resources (Assigned)</div>
                                <div class="mt-1 flex flex-wrap gap-2">
                                    <span
                                        v-for="e in project.assigned_employees"
                                        :key="e.id"
                                        class="rounded bg-blue-50 px-2 py-1 text-sm text-blue-800"
                                    >
                                        {{ e.first_name }}{{ e.last_name ? ' ' + e.last_name : '' }}
                                    </span>
                                    <span v-if="!project.assigned_employees?.length" class="text-gray-500">None</span>
                                </div>
                            </div>
                        </div>

                        <div v-if="project.attachments?.length" class="mt-6">
                            <div class="text-sm font-semibold text-gray-700">Attachments</div>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <div
                                    v-for="a in project.attachments"
                                    :key="a.id"
                                    class="flex items-center gap-2 rounded border bg-gray-50 px-3 py-2"
                                >
                                    <a
                                        :href="route('projects.attachments.download', { project: project.id, attachment: a.id })"
                                        class="text-sm text-blue-600 hover:text-blue-800"
                                    >
                                        {{ a.original_name }}
                                    </a>
                                    <form :action="route('projects.attachments.destroy', { project: project.id, attachment: a.id })" method="POST" class="inline">
                                        <input type="hidden" name="_method" value="DELETE" />
                                        <input type="hidden" name="_token" :value="$page.props.auth?.csrf_token || ''" />
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="text-sm font-semibold text-gray-700">Add Attachment</div>
                            <form
                                :action="route('projects.attachments.store', { project: project.id })"
                                method="POST"
                                enctype="multipart/form-data"
                                class="mt-2 flex items-center gap-2"
                            >
                                <input type="hidden" name="_token" :value="$page.props.auth?.csrf_token || ''" />
                                <input type="file" name="attachment" class="rounded border-gray-300 text-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" />
                                <button
                                    type="submit"
                                    class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                                >
                                    Upload
                                </button>
                            </form>
                        </div>

                        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
                            <div class="rounded-lg border p-4">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-semibold text-gray-700">Tasks</div>
                                </div>

                                <form class="mt-3 space-y-2" @submit.prevent="addTask">
                                    <input v-model="taskForm.title" class="w-full rounded border-gray-300" placeholder="Task title" />
                                    <div v-if="taskForm.errors.title" class="text-sm text-red-600">{{ taskForm.errors.title }}</div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <select v-model="taskForm.status" class="w-full rounded border-gray-300">
                                            <option value="todo">todo</option>
                                            <option value="in_progress">in_progress</option>
                                            <option value="done">done</option>
                                        </select>
                                        <select v-model="taskForm.priority" class="w-full rounded border-gray-300">
                                            <option value="low">low</option>
                                            <option value="medium">medium</option>
                                            <option value="high">high</option>
                                        </select>
                                    </div>

                                    <select v-model="taskForm.assigned_employee_id" class="w-full rounded border-gray-300">
                                        <option :value="null">Unassigned</option>
                                        <option v-for="e in employees" :key="e.id" :value="e.id">
                                            {{ e.first_name }}{{ e.last_name ? ' ' + e.last_name : '' }}
                                        </option>
                                    </select>

                                    <div class="grid grid-cols-2 gap-2">
                                        <input v-model="taskForm.start_date" type="date" class="w-full rounded border-gray-300" />
                                        <input v-model="taskForm.due_date" type="date" class="w-full rounded border-gray-300" />
                                    </div>

                                    <input v-model="taskForm.estimated_hours" type="number" step="0.25" min="0" class="w-full rounded border-gray-300" />

                                    <button
                                        type="submit"
                                        :disabled="taskForm.processing"
                                        class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                                    >
                                        Add Task
                                    </button>
                                </form>

                                <div class="mt-4 space-y-2">
                                    <div v-for="t in project.tasks" :key="t.id" class="rounded border p-2">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="text-sm font-semibold">{{ t.title }}</div>
                                                <div class="mt-1 text-xs text-gray-600">
                                                    {{ t.assigned_employee?.first_name || 'Unassigned' }}
                                                    <span v-if="t.due_date_label || t.due_date">· due {{ t.due_date_label || t.due_date }}</span>
                                                </div>
                                            </div>
                                            <button class="text-xs text-red-600 hover:text-red-800" type="button" @click="deleteTask(t)">Delete</button>
                                        </div>

                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <button
                                                type="button"
                                                class="rounded border px-2 py-1 text-xs hover:bg-gray-50"
                                                @click="updateTaskStatus(t, 'todo')"
                                            >
                                                todo
                                            </button>
                                            <button
                                                type="button"
                                                class="rounded border px-2 py-1 text-xs hover:bg-gray-50"
                                                @click="updateTaskStatus(t, 'in_progress')"
                                            >
                                                in_progress
                                            </button>
                                            <button
                                                type="button"
                                                class="rounded border px-2 py-1 text-xs hover:bg-gray-50"
                                                @click="updateTaskStatus(t, 'done')"
                                            >
                                                done
                                            </button>
                                            <span class="text-xs text-gray-600">{{ t.status }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-lg border p-4">
                                <div class="text-sm font-semibold text-gray-700">Milestones</div>

                                <form class="mt-3 space-y-2" @submit.prevent="addMilestone">
                                    <input v-model="milestoneForm.title" class="w-full rounded border-gray-300" placeholder="Milestone title" />
                                    <div v-if="milestoneForm.errors.title" class="text-sm text-red-600">{{ milestoneForm.errors.title }}</div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <input v-model="milestoneForm.due_date" type="date" class="w-full rounded border-gray-300" />
                                        <select v-model="milestoneForm.status" class="w-full rounded border-gray-300">
                                            <option value="pending">pending</option>
                                            <option value="achieved">achieved</option>
                                        </select>
                                    </div>

                                    <button
                                        type="submit"
                                        :disabled="milestoneForm.processing"
                                        class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                                    >
                                        Add Milestone
                                    </button>
                                </form>

                                <div class="mt-4 space-y-2">
                                    <div v-for="m in project.milestones" :key="m.id" class="rounded border p-2">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="text-sm font-semibold">{{ m.title }}</div>
                                                <div class="mt-1 text-xs text-gray-600">
                                                    <span v-if="m.due_date_label || m.due_date">due {{ m.due_date_label || m.due_date }}</span>
                                                    <span v-else>No due date</span>
                                                </div>
                                            </div>
                                            <button class="text-xs text-red-600 hover:text-red-800" type="button" @click="deleteMilestone(m)">Delete</button>
                                        </div>

                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <button
                                                type="button"
                                                class="rounded border px-2 py-1 text-xs hover:bg-gray-50"
                                                @click="updateMilestoneStatus(m, 'pending')"
                                            >
                                                pending
                                            </button>
                                            <button
                                                type="button"
                                                class="rounded border px-2 py-1 text-xs hover:bg-gray-50"
                                                @click="updateMilestoneStatus(m, 'achieved')"
                                            >
                                                achieved
                                            </button>
                                            <span class="text-xs text-gray-600">{{ m.status }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-lg border p-4">
                                <div class="text-sm font-semibold text-gray-700">Time Logs</div>
                                <div class="mt-1 text-xs text-gray-600">
                                    Total {{ totals?.total_hours || 0 }}h · Billable {{ totals?.billable_hours || 0 }}h
                                </div>

                                <form class="mt-3 space-y-2" @submit.prevent="addTimeLog">
                                    <select v-model="timeLogForm.employee_id" class="w-full rounded border-gray-300">
                                        <option v-for="e in employees" :key="e.id" :value="e.id">
                                            {{ e.first_name }}{{ e.last_name ? ' ' + e.last_name : '' }}
                                        </option>
                                    </select>

                                    <select v-model="timeLogForm.task_id" class="w-full rounded border-gray-300">
                                        <option :value="null">No task</option>
                                        <option v-for="t in project.tasks" :key="t.id" :value="t.id">{{ t.title }}</option>
                                    </select>

                                    <div class="grid grid-cols-2 gap-2">
                                        <input v-model="timeLogForm.work_date" type="date" class="w-full rounded border-gray-300" />
                                        <input v-model="timeLogForm.hours" type="number" step="0.25" min="0.25" class="w-full rounded border-gray-300" />
                                    </div>

                                    <label class="flex items-center gap-2 text-sm text-gray-700">
                                        <input v-model="timeLogForm.is_billable" type="checkbox" class="rounded border-gray-300" />
                                        Billable
                                    </label>

                                    <input v-model="timeLogForm.bill_rate" type="number" step="0.01" min="0" class="w-full rounded border-gray-300" placeholder="Bill rate (optional)" />
                                    <input v-model="timeLogForm.notes" class="w-full rounded border-gray-300" placeholder="Notes (optional)" />

                                    <button
                                        type="submit"
                                        :disabled="timeLogForm.processing"
                                        class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                                    >
                                        Add Log
                                    </button>
                                </form>

                                <div class="mt-4 space-y-2">
                                    <div v-for="l in project.time_logs" :key="l.id" class="rounded border p-2">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="text-sm font-semibold">
                                                    {{ l.employee?.first_name }}{{ l.employee?.last_name ? ' ' + l.employee.last_name : '' }}
                                                    <span class="text-xs font-normal text-gray-600">· {{ l.hours }}h</span>
                                                </div>
                                                <div class="mt-1 text-xs text-gray-600">
                                                    {{ l.work_date_label || l.work_date }}
                                                    <span v-if="l.task">· {{ l.task.title }}</span>
                                                    <span v-if="l.is_billable" class="ms-1 rounded bg-emerald-50 px-1.5 py-0.5 text-emerald-700">billable</span>
                                                </div>
                                                <div v-if="l.notes" class="mt-1 text-xs text-gray-600">{{ l.notes }}</div>
                                            </div>
                                            <button class="text-xs text-red-600 hover:text-red-800" type="button" @click="deleteTimeLog(l)">Delete</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end">
                            <button
                                type="button"
                                @click="destroyProject"
                                :disabled="deleteForm.processing"
                                class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
                            >
                                Delete Project
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
