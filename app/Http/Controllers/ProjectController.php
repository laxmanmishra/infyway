<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Project;
use App\Models\ProjectAttachment;
use App\Models\ProjectMilestone;
use App\Models\ProjectTask;
use App\Models\ProjectTimeLog;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Support\TenantFormatter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:pm.projects.view')->only(['index', 'show', 'report']);
        $this->middleware('permission:pm.projects.create')->only(['create', 'store']);
        $this->middleware('permission:pm.projects.update')->only(['edit', 'update']);
        $this->middleware('permission:pm.projects.delete')->only(['destroy']);

        $this->middleware('permission:pm.tasks.manage')->only(['storeTask', 'updateTaskStatus', 'destroyTask']);
        $this->middleware('permission:pm.milestones.manage')->only(['storeMilestone', 'updateMilestoneStatus', 'destroyMilestone']);
        $this->middleware('permission:pm.time_logs.manage')->only(['storeTimeLog', 'destroyTimeLog']);
        $this->middleware('permission:pm.projects.update')->only(['storeAttachment', 'destroyAttachment']);
        $this->middleware('permission:pm.projects.view')->only(['downloadAttachment']);
    }

    public function index()
    {
        $projects = Project::query()
            ->with(['customer:id,name'])
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $formatter = new TenantFormatter();

        $projects->getCollection()->transform(function (Project $p) use ($formatter) {
            $p->start_date_label = $formatter->formatDate($p->start_date);
            $p->end_date_label = $formatter->formatDate($p->end_date);
            $p->budget_amount_label = $formatter->formatMoney($p->budget_amount, $p->currency_code);
            $p->cost_amount_label = $formatter->formatMoney($p->cost_amount, $p->currency_code);
            return $p;
        });

        return Inertia::render('Projects/Index', [
            'projects' => $projects,
        ]);
    }

    public function create()
    {
        $currencies = Currency::query()->orderBy('code')->get(['code', 'name', 'symbol']);
        $defaultCurrencyCode = app()->bound('tenant') ? app('tenant')->default_currency_code : null;
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;
        $accountManagers = User::query()
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return Inertia::render('Projects/Create', [
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name']),
            'currencies' => $currencies,
            'defaultCurrencyCode' => $defaultCurrencyCode,
            'accountManagers' => $accountManagers,
            'employees' => Employee::query()->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'email']),
        ]);
    }

    public function edit(Project $project)
    {
        $currencies = Currency::query()->orderBy('code')->get(['code', 'name', 'symbol']);
        $defaultCurrencyCode = app()->bound('tenant') ? app('tenant')->default_currency_code : null;
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;
        $accountManagers = User::query()
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return Inertia::render('Projects/Edit', [
            'project' => $project->load([
                'customer:id,name',
                'accountManager:id,name,email',
                'assignedEmployees:id,first_name,last_name,email',
                'attachments',
            ]),
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name']),
            'currencies' => $currencies,
            'defaultCurrencyCode' => $defaultCurrencyCode,
            'accountManagers' => $accountManagers,
            'employees' => Employee::query()->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'email']),
        ]);
    }

    public function store(Request $request)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        $data = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('projects', 'code')->where(fn ($q) => $q->where('tenant_id', $tenantId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'string', 'max:50'],
            'currency_code' => ['nullable', 'string', 'size:3'],
            'conversion_rate' => ['nullable', 'numeric', 'min:0'],
            'conversion_usd' => ['nullable', 'numeric', 'min:0'],
            'budget_amount' => ['required', 'numeric', 'min:0'],
            'outsourcing' => ['nullable', 'array'],
            'outsourcing.audio_cost' => ['nullable', 'numeric', 'min:0'],
            'outsourcing.development_cost' => ['nullable', 'numeric', 'min:0'],
            'outsourcing.localization_cost' => ['nullable', 'numeric', 'min:0'],
            'account_manager_id' => ['nullable', 'integer', 'exists:users,id'],
            'tool' => ['nullable', 'string', 'max:100'],
            'effort' => ['nullable', 'numeric', 'min:0'],
            'yield' => ['nullable', 'numeric', 'min:0'],
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['integer', 'exists:employees,id'],
        ]);

        $audioCost = isset($data['outsourcing']['audio_cost']) ? (float) $data['outsourcing']['audio_cost'] : null;
        $devCost = isset($data['outsourcing']['development_cost']) ? (float) $data['outsourcing']['development_cost'] : null;
        $locCost = isset($data['outsourcing']['localization_cost']) ? (float) $data['outsourcing']['localization_cost'] : null;

        $outsourcing = [
            'audio' => $audioCost !== null && $audioCost > 0,
            'audio_cost' => $audioCost,
            'development' => $devCost !== null && $devCost > 0,
            'development_cost' => $devCost,
            'localization' => $locCost !== null && $locCost > 0,
            'localization_cost' => $locCost,
        ];

        $project = Project::query()->create([
            'customer_id' => $data['customer_id'] ?? null,
            'contact_name' => $data['contact_name'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
            'code' => $data['code'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'status' => $data['status'],
            'currency_code' => $data['currency_code'] ?? (app()->bound('tenant') ? app('tenant')->default_currency_code : null),
            'conversion_rate' => $data['conversion_rate'] ?? null,
            'conversion_usd' => $data['conversion_usd'] ?? null,
            'budget_amount' => $data['budget_amount'],
            'cost_amount' => 0,
            'meta' => [],
            'outsourcing' => $outsourcing,
            'account_manager_id' => $data['account_manager_id'] ?? null,
            'tool' => $data['tool'] ?? null,
            'effort' => $data['effort'] ?? null,
            'yield' => $data['yield'] ?? null,
        ]);

        if (!empty($data['employee_ids'])) {
            $project->assignedEmployees()->sync($data['employee_ids']);
        }

        return redirect()->route('projects.show', $project);
    }

    public function show(Project $project)
    {
        $project->load([
            'customer:id,name',
            'accountManager:id,name,email',
            'assignedEmployees:id,first_name,last_name,email',
            'attachments',
            'tasks.assignedEmployee:id,first_name,last_name',
            'milestones',
            'timeLogs.employee:id,first_name,last_name',
            'timeLogs.task:id,title',
        ]);

        $formatter = new TenantFormatter();

        $project->start_date_label = $formatter->formatDate($project->start_date);
        $project->end_date_label = $formatter->formatDate($project->end_date);
        $project->budget_amount_label = $formatter->formatMoney($project->budget_amount, $project->currency_code);
        $project->cost_amount_label = $formatter->formatMoney($project->cost_amount, $project->currency_code);

        if ($project->relationLoaded('tasks')) {
            $project->tasks->transform(function ($t) use ($formatter) {
                $t->start_date_label = $formatter->formatDate($t->start_date);
                $t->due_date_label = $formatter->formatDate($t->due_date);
                return $t;
            });
        }

        if ($project->relationLoaded('milestones')) {
            $project->milestones->transform(function ($m) use ($formatter) {
                $m->due_date_label = $formatter->formatDate($m->due_date);
                return $m;
            });
        }

        if ($project->relationLoaded('timeLogs')) {
            $project->timeLogs->transform(function ($l) use ($formatter, $project) {
                $l->work_date_label = $formatter->formatDate($l->work_date);
                $l->bill_rate_label = $l->bill_rate !== null ? $formatter->formatMoney($l->bill_rate, $project->currency_code) : null;
                return $l;
            });
        }

        $totalHours = $project->timeLogs->sum('hours');
        $billableHours = $project->timeLogs->where('is_billable', true)->sum('hours');

        $outsourcing = $project->outsourcing ?? [];
        $outsourceCost = (float) (($outsourcing['audio_cost'] ?? 0) + ($outsourcing['development_cost'] ?? 0) + ($outsourcing['localization_cost'] ?? 0));
        $totalAmount = (float) $project->budget_amount;
        $finalCost = $totalAmount - $outsourceCost;
        $conversionRate = $project->conversion_rate ? (float) $project->conversion_rate : null;
        $finalCostUsd = ($conversionRate && $conversionRate > 0) ? ($finalCost / $conversionRate) : null;

        $costSummary = [
            'total_amount' => $totalAmount,
            'total_amount_label' => $formatter->formatMoney($totalAmount, $project->currency_code),
            'outsource_cost' => $outsourceCost,
            'outsource_cost_label' => $formatter->formatMoney($outsourceCost, $project->currency_code),
            'final_cost' => $finalCost,
            'final_cost_label' => $formatter->formatMoney($finalCost, $project->currency_code),
            'final_cost_usd' => $finalCostUsd,
            'final_cost_usd_label' => $finalCostUsd !== null ? $formatter->formatMoney($finalCostUsd, 'USD') : null,
        ];

        return Inertia::render('Projects/Show', [
            'project' => $project,
            'costSummary' => $costSummary,
            'employees' => Employee::query()->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name']),
            'totals' => [
                'total_hours' => $totalHours,
                'billable_hours' => $billableHours,
            ],
        ]);
    }

    public function report(Project $project)
    {
        $project->load([
            'customer:id,name',
            'tasks:id,project_id,status,estimated_hours,actual_hours',
            'timeLogs.employee:id,first_name,last_name',
        ]);

        $formatter = new TenantFormatter();

        $currencyCode = $project->currency_code;

        $totalHours = $project->timeLogs->sum('hours');
        $billableHours = $project->timeLogs->where('is_billable', true)->sum('hours');

        $billableAmount = $project->timeLogs
            ->where('is_billable', true)
            ->sum(function ($l) {
                $rate = $l->bill_rate === null ? 0 : (float) $l->bill_rate;
                return ((float) $l->hours) * $rate;
            });

        $hoursByEmployee = $project->timeLogs
            ->groupBy('employee_id')
            ->map(function ($logs) {
                $employee = $logs->first()?->employee;
                $name = $employee
                    ? trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''))
                    : 'Unknown';

                $total = $logs->sum('hours');
                $billable = $logs->where('is_billable', true)->sum('hours');

                $billableAmount = $logs
                    ->where('is_billable', true)
                    ->sum(function ($l) {
                        $rate = $l->bill_rate === null ? 0 : (float) $l->bill_rate;
                        return ((float) $l->hours) * $rate;
                    });

                return [
                    'employee_id' => $logs->first()?->employee_id,
                    'employee_name' => $name,
                    'total_hours' => (float) $total,
                    'billable_hours' => (float) $billable,
                    'billable_amount' => (float) $billableAmount,
                ];
            })
            ->values();

        $taskCountsByStatus = $project->tasks
            ->groupBy('status')
            ->map(fn ($group) => $group->count());

        $estimatedHoursTotal = (float) $project->tasks->sum('estimated_hours');
        $actualHoursTotal = (float) $project->tasks->sum('actual_hours');

        $kpis = [
            'budget_amount' => (float) $project->budget_amount,
            'cost_amount' => (float) $project->cost_amount,
            'profit_amount' => (float) ($project->budget_amount - $project->cost_amount),
            'total_hours' => (float) $totalHours,
            'billable_hours' => (float) $billableHours,
            'billable_amount' => (float) $billableAmount,
            'estimated_hours_total' => $estimatedHoursTotal,
            'actual_hours_total' => $actualHoursTotal,
        ];

        $labels = [
            'budget_amount_label' => $formatter->formatMoney($kpis['budget_amount'], $currencyCode),
            'cost_amount_label' => $formatter->formatMoney($kpis['cost_amount'], $currencyCode),
            'profit_amount_label' => $formatter->formatMoney($kpis['profit_amount'], $currencyCode),
            'billable_amount_label' => $formatter->formatMoney($kpis['billable_amount'], $currencyCode),
        ];

        $hoursByEmployee = $hoursByEmployee->map(function ($row) use ($formatter, $currencyCode) {
            $row['billable_amount_label'] = $formatter->formatMoney($row['billable_amount'], $currencyCode);
            return $row;
        });

        return Inertia::render('Projects/Report', [
            'project' => [
                'id' => $project->id,
                'code' => $project->code,
                'name' => $project->name,
                'status' => $project->status,
                'currency_code' => $currencyCode,
                'customer' => $project->customer,
            ],
            'kpis' => $kpis,
            'labels' => $labels,
            'taskCountsByStatus' => $taskCountsByStatus,
            'hoursByEmployee' => $hoursByEmployee,
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        $data = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('projects', 'code')
                    ->ignore($project->id)
                    ->where(fn ($q) => $q->where('tenant_id', $tenantId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'string', 'max:50'],
            'currency_code' => ['nullable', 'string', 'size:3'],
            'conversion_rate' => ['nullable', 'numeric', 'min:0'],
            'conversion_usd' => ['nullable', 'numeric', 'min:0'],
            'budget_amount' => ['required', 'numeric', 'min:0'],
            'cost_amount' => ['required', 'numeric', 'min:0'],
            'outsourcing' => ['nullable', 'array'],
            'outsourcing.audio_cost' => ['nullable', 'numeric', 'min:0'],
            'outsourcing.development_cost' => ['nullable', 'numeric', 'min:0'],
            'outsourcing.localization_cost' => ['nullable', 'numeric', 'min:0'],
            'account_manager_id' => ['nullable', 'integer', 'exists:users,id'],
            'tool' => ['nullable', 'string', 'max:100'],
            'effort' => ['nullable', 'numeric', 'min:0'],
            'yield' => ['nullable', 'numeric', 'min:0'],
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['integer', 'exists:employees,id'],
        ]);

        $audioCost = isset($data['outsourcing']['audio_cost']) ? (float) $data['outsourcing']['audio_cost'] : null;
        $devCost = isset($data['outsourcing']['development_cost']) ? (float) $data['outsourcing']['development_cost'] : null;
        $locCost = isset($data['outsourcing']['localization_cost']) ? (float) $data['outsourcing']['localization_cost'] : null;

        $outsourcing = [
            'audio' => $audioCost !== null && $audioCost > 0,
            'audio_cost' => $audioCost,
            'development' => $devCost !== null && $devCost > 0,
            'development_cost' => $devCost,
            'localization' => $locCost !== null && $locCost > 0,
            'localization_cost' => $locCost,
        ];

        $project->update([
            'customer_id' => $data['customer_id'] ?? null,
            'contact_name' => $data['contact_name'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
            'code' => $data['code'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'status' => $data['status'],
            'currency_code' => $data['currency_code'] ?? null,
            'conversion_rate' => $data['conversion_rate'] ?? null,
            'conversion_usd' => $data['conversion_usd'] ?? null,
            'budget_amount' => $data['budget_amount'],
            'cost_amount' => $data['cost_amount'],
            'outsourcing' => $outsourcing,
            'account_manager_id' => $data['account_manager_id'] ?? null,
            'tool' => $data['tool'] ?? null,
            'effort' => $data['effort'] ?? null,
            'yield' => $data['yield'] ?? null,
        ]);

        $project->assignedEmployees()->sync($data['employee_ids'] ?? []);

        return redirect()->route('projects.show', $project);
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index');
    }

    public function storeTask(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'string', Rule::in(['low', 'medium', 'high'])],
            'status' => ['required', 'string', Rule::in(['todo', 'in_progress', 'done'])],
            'assigned_employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        ProjectTask::query()->create([
            'project_id' => $project->id,
            'title' => $data['title'],
            'priority' => $data['priority'],
            'status' => $data['status'],
            'assigned_employee_id' => $data['assigned_employee_id'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'estimated_hours' => $data['estimated_hours'] ?? 0,
        ]);

        return redirect()->route('projects.show', $project);
    }

    public function updateTaskStatus(Request $request, Project $project, ProjectTask $task)
    {
        abort_unless($task->project_id === $project->id, 404);

        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(['todo', 'in_progress', 'done'])],
        ]);

        $task->update([
            'status' => $data['status'],
            'completed_at' => $data['status'] === 'done' ? now() : null,
        ]);

        return redirect()->route('projects.show', $project);
    }

    public function destroyTask(Project $project, ProjectTask $task)
    {
        abort_unless($task->project_id === $project->id, 404);

        $task->delete();

        return redirect()->route('projects.show', $project);
    }

    public function storeMilestone(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in(['pending', 'achieved'])],
        ]);

        ProjectMilestone::query()->create([
            'project_id' => $project->id,
            'title' => $data['title'],
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()->route('projects.show', $project);
    }

    public function updateMilestoneStatus(Request $request, Project $project, ProjectMilestone $milestone)
    {
        abort_unless($milestone->project_id === $project->id, 404);

        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(['pending', 'achieved'])],
        ]);

        $milestone->update(['status' => $data['status']]);

        return redirect()->route('projects.show', $project);
    }

    public function destroyMilestone(Project $project, ProjectMilestone $milestone)
    {
        abort_unless($milestone->project_id === $project->id, 404);

        $milestone->delete();

        return redirect()->route('projects.show', $project);
    }

    public function storeTimeLog(Request $request, Project $project)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'task_id' => ['nullable', 'integer', 'exists:project_tasks,id'],
            'work_date' => ['required', 'date'],
            'hours' => ['required', 'numeric', 'min:0.25'],
            'is_billable' => ['boolean'],
            'bill_rate' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if (!empty($data['task_id'])) {
            $task = ProjectTask::query()->findOrFail($data['task_id']);
            abort_unless($task->project_id === $project->id, 422);
        }

        ProjectTimeLog::query()->create([
            'project_id' => $project->id,
            'task_id' => $data['task_id'] ?? null,
            'employee_id' => $data['employee_id'],
            'work_date' => $data['work_date'],
            'hours' => $data['hours'],
            'is_billable' => (bool) ($data['is_billable'] ?? false),
            'bill_rate' => $data['bill_rate'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('projects.show', $project);
    }

    public function destroyTimeLog(Project $project, ProjectTimeLog $timeLog)
    {
        abort_unless($timeLog->project_id === $project->id, 404);

        $timeLog->delete();

        return redirect()->route('projects.show', $project);
    }

    public function storeAttachment(Request $request, Project $project)
    {
        $request->validate([
            'attachment' => ['required', 'file', 'max:10240'],
        ]);

        $file = $request->file('attachment');
        $path = $file->store('project-attachments/' . $project->id, 'local');

        ProjectAttachment::query()->create([
            'project_id' => $project->id,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        return redirect()->route('projects.show', $project);
    }

    public function destroyAttachment(Project $project, ProjectAttachment $attachment)
    {
        abort_unless($attachment->project_id === $project->id, 404);

        Storage::disk('local')->delete($attachment->path);
        $attachment->delete();

        return redirect()->route('projects.show', $project);
    }

    public function downloadAttachment(Project $project, ProjectAttachment $attachment)
    {
        abort_unless($attachment->project_id === $project->id, 404);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download(
            $attachment->path,
            $attachment->original_name,
            ['Content-Type' => $attachment->mime_type ?? 'application/octet-stream']
        );
    }
}
