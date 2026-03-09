<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    project: Object,
    customers: Array,
    currencies: Array,
    defaultCurrencyCode: String,
    accountManagers: Array,
    employees: Array,
});

const form = useForm({
    customer_id: props.project.customer_id ?? null,
    contact_name: props.project.contact_name ?? null,
    contact_email: props.project.contact_email ?? null,
    code: props.project.code ?? null,
    name: props.project.name,
    description: props.project.description ?? null,
    start_date: props.project.start_date,
    end_date: props.project.end_date,
    status: props.project.status,
    currency_code: props.project.currency_code ?? props.defaultCurrencyCode ?? null,
    conversion_rate: props.project.conversion_rate ?? null,
    budget_amount: props.project.budget_amount,
    cost_amount: props.project.cost_amount,
    outsourcing: {
        audio_cost: props.project.outsourcing?.audio_cost ?? null,
        development_cost: props.project.outsourcing?.development_cost ?? null,
        localization_cost: props.project.outsourcing?.localization_cost ?? null,
    },
    account_manager_id: props.project.account_manager_id ?? null,
    tool: props.project.tool ?? null,
    effort: props.project.effort ?? null,
    yield: props.project.yield ?? null,
    employee_ids: props.project.assigned_employees?.map(e => e.id) ?? [],
});

const costSummary = computed(() => {
    const total = Number(form.budget_amount) || 0;
    const audioCost = Number(form.outsourcing.audio_cost) || 0;
    const devCost = Number(form.outsourcing.development_cost) || 0;
    const locCost = Number(form.outsourcing.localization_cost) || 0;
    const outsourceCost = audioCost + devCost + locCost;
    const finalCost = total - outsourceCost;
    const rate = Number(form.conversion_rate) || 0;
    const finalUsd = rate > 0 ? finalCost / rate : null;
    const currencyCode = form.currency_code || '';

    return {
        total_amount: total,
        outsource_cost: outsourceCost,
        final_cost: finalCost,
        final_cost_usd: finalUsd,
        currency_code: currencyCode,
    };
});

function formatMoney(val, code) {
    if (val == null || isNaN(val)) return '-';
    return `${code || ''} ${Number(val).toLocaleString('en', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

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
                <div class="flex items-center gap-3">
                    <Link :href="route('projects.show', props.project.id)" class="text-sm text-gray-600 hover:text-gray-900">View</Link>
                    <Link :href="route('projects.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <!-- Project Details -->
                        <div class="mb-8">
                            <h3 class="mb-4 text-base font-semibold text-gray-800">Project Details</h3>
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
                                    <label class="text-sm font-medium text-gray-700">Contact For Project</label>
                                    <input v-model="form.contact_name" class="mt-1 w-full rounded border-gray-300" placeholder="Contact name" />
                                    <div v-if="form.errors.contact_name" class="mt-1 text-sm text-red-600">{{ form.errors.contact_name }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Contact Email</label>
                                    <input v-model="form.contact_email" type="email" class="mt-1 w-full rounded border-gray-300" placeholder="contact@example.com" />
                                    <div v-if="form.errors.contact_email" class="mt-1 text-sm text-red-600">{{ form.errors.contact_email }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Code</label>
                                    <input v-model="form.code" class="mt-1 w-full rounded border-gray-300" placeholder="Project code" />
                                    <div v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</div>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="text-sm font-medium text-gray-700">Name <span class="text-red-500">*</span></label>
                                    <input v-model="form.name" class="mt-1 w-full rounded border-gray-300" placeholder="Project name" />
                                    <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="text-sm font-medium text-gray-700">Description</label>
                                    <textarea v-model="form.description" class="mt-1 w-full rounded border-gray-300" rows="3" placeholder="Project description" />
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
                            </div>
                        </div>

                        <!-- Financial -->
                        <div class="mb-8">
                            <h3 class="mb-4 text-base font-semibold text-gray-800">Financial</h3>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Total Amount (Budget)</label>
                                    <input v-model="form.budget_amount" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" placeholder="0.00" />
                                    <div v-if="form.errors.budget_amount" class="mt-1 text-sm text-red-600">{{ form.errors.budget_amount }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Cost Amount</label>
                                    <input v-model="form.cost_amount" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" placeholder="0.00" />
                                    <div v-if="form.errors.cost_amount" class="mt-1 text-sm text-red-600">{{ form.errors.cost_amount }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Local Currency</label>
                                    <select v-model="form.currency_code" class="mt-1 w-full rounded border-gray-300">
                                        <option :value="null">Select currency</option>
                                        <option v-for="c in currencies" :key="c.code" :value="c.code">
                                            {{ c.code }} - {{ c.name }}
                                        </option>
                                    </select>
                                    <div v-if="form.errors.currency_code" class="mt-1 text-sm text-red-600">{{ form.errors.currency_code }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Conversion Rate</label>
                                    <input v-model="form.conversion_rate" type="number" step="0.000001" min="0" class="mt-1 w-full rounded border-gray-300" placeholder="Local units per 1 USD (e.g. 83 for INR)" />
                                    <p class="mt-1 text-xs text-gray-500">Used to convert final cost to USD automatically</p>
                                    <div v-if="form.errors.conversion_rate" class="mt-1 text-sm text-red-600">{{ form.errors.conversion_rate }}</div>
                                </div>
                            </div>

                            <!-- Cost Summary Preview -->
                            <div class="mt-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <div class="text-sm font-semibold text-gray-700 mb-3">Cost Summary Preview</div>
                                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                                    <div>
                                        <div class="text-xs text-gray-500">Total Amount</div>
                                        <div class="font-semibold">{{ formatMoney(costSummary.total_amount, costSummary.currency_code) }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Outsource Cost</div>
                                        <div class="font-semibold">{{ formatMoney(costSummary.outsource_cost, costSummary.currency_code) }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Final Cost (Local)</div>
                                        <div class="font-semibold text-emerald-700">{{ formatMoney(costSummary.final_cost, costSummary.currency_code) }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Final Cost (USD)</div>
                                        <div class="font-semibold text-emerald-700">{{ costSummary.final_cost_usd != null ? formatMoney(costSummary.final_cost_usd, 'USD') : '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Outsourcing -->
                        <div class="mb-8">
                            <h3 class="mb-4 text-base font-semibold text-gray-800">Outsourcing</h3>
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center gap-3 rounded border p-3">
                                    <label class="w-28 text-sm font-medium text-gray-700">Audio</label>
                                    <input
                                        v-model="form.outsourcing.audio_cost"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        placeholder="Cost"
                                        class="w-32 rounded border-gray-300 text-sm"
                                    />
                                </div>
                                <div class="flex flex-wrap items-center gap-3 rounded border p-3">
                                    <label class="w-28 text-sm font-medium text-gray-700">Development</label>
                                    <input
                                        v-model="form.outsourcing.development_cost"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        placeholder="Cost"
                                        class="w-32 rounded border-gray-300 text-sm"
                                    />
                                </div>
                                <div class="flex flex-wrap items-center gap-3 rounded border p-3">
                                    <label class="w-28 text-sm font-medium text-gray-700">Localization</label>
                                    <input
                                        v-model="form.outsourcing.localization_cost"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        placeholder="Cost"
                                        class="w-32 rounded border-gray-300 text-sm"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Team & Resources -->
                        <div class="mb-8">
                            <h3 class="mb-4 text-base font-semibold text-gray-800">Team & Resources</h3>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Account Manager</label>
                                    <select v-model="form.account_manager_id" class="mt-1 w-full rounded border-gray-300">
                                        <option :value="null">None</option>
                                        <option v-for="u in accountManagers" :key="u.id" :value="u.id">
                                            {{ u.name }} ({{ u.email }})
                                        </option>
                                    </select>
                                    <div v-if="form.errors.account_manager_id" class="mt-1 text-sm text-red-600">{{ form.errors.account_manager_id }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Tool</label>
                                    <select v-model="form.tool" class="mt-1 w-full rounded border-gray-300">
                                        <option :value="null">Select tool</option>
                                        <option value="HTML5">HTML5</option>
                                        <option value="Storyline">Storyline</option>
                                        <option value="Articulate">Articulate</option>
                                        <option value="Rise">Rise</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <div v-if="form.errors.tool" class="mt-1 text-sm text-red-600">{{ form.errors.tool }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Effort</label>
                                    <input v-model="form.effort" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" placeholder="0" />
                                    <div v-if="form.errors.effort" class="mt-1 text-sm text-red-600">{{ form.errors.effort }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Yield</label>
                                    <input v-model="form.yield" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" placeholder="0" />
                                    <div v-if="form.errors.yield" class="mt-1 text-sm text-red-600">{{ form.errors.yield }}</div>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="text-sm font-medium text-gray-700">Resources (Assign to people)</label>
                                    <select v-model="form.employee_ids" multiple class="mt-1 w-full rounded border-gray-300" size="4">
                                        <option v-for="e in employees" :key="e.id" :value="e.id">
                                            {{ e.first_name }}{{ e.last_name ? ' ' + e.last_name : '' }} ({{ e.email || '-' }})
                                        </option>
                                    </select>
                                    <p class="mt-1 text-xs text-gray-500">Hold Ctrl/Cmd to select multiple</p>
                                    <div v-if="form.errors.employee_ids" class="mt-1 text-sm text-red-600">{{ form.errors.employee_ids }}</div>
                                </div>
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
