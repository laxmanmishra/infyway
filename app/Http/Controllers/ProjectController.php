<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\ProjectTask;
use App\Models\ProjectTimeLog;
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
        return Inertia::render('Projects/Create', [
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function edit(Project $project)
    {
        return Inertia::render('Projects/Edit', [
            'project' => $project->load(['customer:id,name']),
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        $data = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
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
            'budget_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $project = Project::query()->create([
            'customer_id' => $data['customer_id'] ?? null,
            'code' => $data['code'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'status' => $data['status'],
            'currency_code' => $data['currency_code'] ?? (app()->bound('tenant') ? app('tenant')->default_currency_code : null),
            'budget_amount' => $data['budget_amount'],
            'cost_amount' => 0,
            'meta' => [],
        ]);

        return redirect()->route('projects.show', $project);
    }

    public function show(Project $project)
    {
        $project->load([
            'customer:id,name',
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

        return Inertia::render('Projects/Show', [
            'project' => $project,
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
            'budget_amount' => ['required', 'numeric', 'min:0'],
            'cost_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $project->update([
            'customer_id' => $data['customer_id'] ?? null,
            'code' => $data['code'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'status' => $data['status'],
            'currency_code' => $data['currency_code'] ?? null,
            'budget_amount' => $data['budget_amount'],
            'cost_amount' => $data['cost_amount'],
        ]);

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
}
