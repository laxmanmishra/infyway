<?php

namespace App\Http\Controllers\Ess;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\ProjectTimeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MyTimesheetController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ess.timesheets.view_own')->only(['index']);
        $this->middleware('permission:ess.timesheets.create_own')->only(['store']);
        $this->middleware('permission:ess.timesheets.delete_own')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $employee = Employee::query()->where('user_id', Auth::id())->first();
        abort_unless($employee, 403);

        $from = $request->date('from');
        $to = $request->date('to');
        $projectId = $request->integer('project_id');

        $timeLogs = ProjectTimeLog::query()
            ->with([
                'project:id,code,name',
                'task:id,title,project_id',
            ])
            ->where('employee_id', $employee->id)
            ->when($from, fn ($q) => $q->whereDate('work_date', '>=', $from->toDateString()))
            ->when($to, fn ($q) => $q->whereDate('work_date', '<=', $to->toDateString()))
            ->when($projectId, fn ($q) => $q->where('project_id', $projectId))
            ->orderByDesc('work_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $projects = Project::query()->orderBy('name')->get(['id', 'code', 'name']);
        $tasks = ProjectTask::query()->orderBy('title')->get(['id', 'project_id', 'title']);

        return Inertia::render('ESS/Timesheets/Index', [
            'employee' => $employee->only(['id', 'first_name', 'last_name']),
            'timeLogs' => $timeLogs,
            'projects' => $projects,
            'tasks' => $tasks,
            'filters' => [
                'from' => $from?->toDateString(),
                'to' => $to?->toDateString(),
                'project_id' => $projectId ?: null,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $employee = Employee::query()->where('user_id', Auth::id())->first();
        abort_unless($employee, 403);

        $data = $request->validate([
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'task_id' => ['nullable', 'integer', 'exists:project_tasks,id'],
            'work_date' => ['required', 'date'],
            'hours' => ['required', 'numeric', 'min:0.25', 'max:24'],
            'is_billable' => ['boolean'],
            'bill_rate' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if (!empty($data['task_id'])) {
            $task = ProjectTask::query()->findOrFail($data['task_id']);
            abort_unless($task->project_id === (int) $data['project_id'], 422);
        }

        ProjectTimeLog::query()->create([
            'project_id' => $data['project_id'],
            'task_id' => $data['task_id'] ?? null,
            'employee_id' => $employee->id,
            'work_date' => $data['work_date'],
            'hours' => $data['hours'],
            'is_billable' => (bool) ($data['is_billable'] ?? false),
            'bill_rate' => $data['bill_rate'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('ess.timesheets.index');
    }

    public function destroy(ProjectTimeLog $timeLog)
    {
        $employee = Employee::query()->where('user_id', Auth::id())->first();
        abort_unless($employee, 403);

        abort_unless($timeLog->employee_id === $employee->id, 403);

        $timeLog->delete();

        return redirect()->route('ess.timesheets.index');
    }
}
