<?php

namespace App\Http\Controllers\Ess;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MyLeaveController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ess.leave_requests.view_own')->only(['index']);
        $this->middleware('permission:ess.leave_requests.create_own')->only(['create', 'store']);
    }

    public function index()
    {
        $employee = Employee::query()->where('user_id', Auth::id())->first();
        abort_unless($employee, 403);

        $leaveRequests = LeaveRequest::query()
            ->with(['leaveType:id,name'])
            ->where('employee_id', $employee->id)
            ->orderByDesc('start_date')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('ESS/Leave/Index', [
            'employee' => $employee->only(['id', 'first_name', 'last_name']),
            'leaveRequests' => $leaveRequests,
        ]);
    }

    public function create()
    {
        $employee = Employee::query()->where('user_id', Auth::id())->first();
        abort_unless($employee, 403);

        $leaveTypes = LeaveType::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('ESS/Leave/Create', [
            'employee' => $employee->only(['id', 'first_name', 'last_name']),
            'leaveTypes' => $leaveTypes,
        ]);
    }

    public function store(Request $request)
    {
        $employee = Employee::query()->where('user_id', Auth::id())->first();
        abort_unless($employee, 403);

        $data = $request->validate([
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days' => ['nullable', 'numeric', 'min:0.5'],
            'reason' => ['nullable', 'string'],
        ]);

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $computedDays = $start->diffInDays($end) + 1;

        LeaveRequest::query()->create([
            'employee_id' => $employee->id,
            ...$data,
            'days' => $data['days'] ?? $computedDays,
            'status' => 'approved',
            'approved_by_user_id' => null,
            'approved_at' => now(),
        ]);

        return redirect()->route('ess.leave.index');
    }
}
