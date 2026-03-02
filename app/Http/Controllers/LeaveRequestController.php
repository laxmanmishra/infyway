<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LeaveRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:hr.leave_requests.view')->only(['index', 'show']);
        $this->middleware('permission:hr.leave_requests.create')->only(['create', 'store']);
        $this->middleware('permission:hr.leave_requests.update')->only(['edit', 'update']);
        $this->middleware('permission:hr.leave_requests.delete')->only(['destroy']);
        $this->middleware('permission:hr.leave_requests.approve')->only(['approve', 'reject']);
    }

    public function index(Request $request)
    {
        $status = $request->string('status')->toString();

        $leaveRequests = LeaveRequest::query()
            ->with([
                'employee:id,first_name,last_name',
                'leaveType:id,name',
                'approvedBy:id,name',
            ])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('start_date')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('HR/LeaveRequests/Index', [
            'leaveRequests' => $leaveRequests,
            'filters' => [
                'status' => $status,
            ],
        ]);
    }

    public function create()
    {
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        $leaveTypes = LeaveType::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('HR/LeaveRequests/Create', [
            'employees' => $employees,
            'leaveTypes' => $leaveTypes,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days' => ['nullable', 'numeric', 'min:0.5'],
            'reason' => ['nullable', 'string'],
        ]);

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $computedDays = $start->diffInDays($end) + 1;

        $leaveRequest = LeaveRequest::query()->create([
            ...$data,
            'days' => $data['days'] ?? $computedDays,
            'status' => 'pending',
        ]);

        return redirect()->route('leave-requests.show', $leaveRequest);
    }

    public function show(LeaveRequest $leaveRequest)
    {
        $leaveRequest->load([
            'employee:id,first_name,last_name',
            'leaveType:id,name',
            'approvedBy:id,name',
        ]);

        return Inertia::render('HR/LeaveRequests/Show', [
            'leaveRequest' => $leaveRequest,
        ]);
    }

    public function edit(LeaveRequest $leaveRequest)
    {
        $leaveRequest->load(['employee:id,first_name,last_name', 'leaveType:id,name']);

        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        $leaveTypes = LeaveType::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('HR/LeaveRequests/Edit', [
            'leaveRequest' => $leaveRequest,
            'employees' => $employees,
            'leaveTypes' => $leaveTypes,
        ]);
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days' => ['nullable', 'numeric', 'min:0.5'],
            'reason' => ['nullable', 'string'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $computedDays = $start->diffInDays($end) + 1;

        $leaveRequest->update([
            ...$data,
            'days' => $data['days'] ?? $computedDays,
        ]);

        return redirect()->route('leave-requests.show', $leaveRequest);
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        $leaveRequest->delete();

        return redirect()->route('leave-requests.index');
    }

    public function approve(LeaveRequest $leaveRequest)
    {
        $leaveRequest->update([
            'status' => 'approved',
            'approved_by_user_id' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('leave-requests.show', $leaveRequest);
    }

    public function reject(LeaveRequest $leaveRequest)
    {
        $leaveRequest->update([
            'status' => 'rejected',
            'approved_by_user_id' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('leave-requests.show', $leaveRequest);
    }
}
