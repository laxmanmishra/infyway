<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LeaveTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:hr.leave_types.view')->only(['index', 'show']);
        $this->middleware('permission:hr.leave_types.create')->only(['create', 'store']);
        $this->middleware('permission:hr.leave_types.update')->only(['edit', 'update']);
        $this->middleware('permission:hr.leave_types.delete')->only(['destroy']);
    }

    public function index()
    {
        $leaveTypes = LeaveType::query()
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('HR/LeaveTypes/Index', [
            'leaveTypes' => $leaveTypes,
        ]);
    }

    public function create()
    {
        return Inertia::render('HR/LeaveTypes/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'is_paid' => ['boolean'],
            'max_days_per_year' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $leaveType = LeaveType::query()->create($data);

        return redirect()->route('leave-types.show', $leaveType);
    }

    public function show(LeaveType $leaveType)
    {
        return Inertia::render('HR/LeaveTypes/Show', [
            'leaveType' => $leaveType,
        ]);
    }

    public function edit(LeaveType $leaveType)
    {
        return Inertia::render('HR/LeaveTypes/Edit', [
            'leaveType' => $leaveType,
        ]);
    }

    public function update(Request $request, LeaveType $leaveType)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'is_paid' => ['boolean'],
            'max_days_per_year' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $leaveType->update($data);

        return redirect()->route('leave-types.show', $leaveType);
    }

    public function destroy(LeaveType $leaveType)
    {
        $leaveType->delete();

        return redirect()->route('leave-types.index');
    }
}
