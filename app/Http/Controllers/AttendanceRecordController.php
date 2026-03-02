<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class AttendanceRecordController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:hr.attendance.view')->only(['index', 'show']);
        $this->middleware('permission:hr.attendance.create')->only(['create', 'store']);
        $this->middleware('permission:hr.attendance.update')->only(['edit', 'update']);
        $this->middleware('permission:hr.attendance.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();
        $status = $request->string('status')->toString();

        $records = AttendanceRecord::query()
            ->with(['employee:id,first_name,last_name'])
            ->when($from !== '', fn ($q) => $q->whereDate('work_date', '>=', $from))
            ->when($to !== '', fn ($q) => $q->whereDate('work_date', '<=', $to))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('work_date')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('HR/AttendanceRecords/Index', [
            'records' => $records,
            'filters' => [
                'from' => $from,
                'to' => $to,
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

        return Inertia::render('HR/AttendanceRecords/Create', [
            'employees' => $employees,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'work_date' => ['required', 'date'],
            'check_in_at' => ['nullable', 'date_format:H:i'],
            'check_out_at' => ['nullable', 'date_format:H:i'],
            'hours_worked' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        if (empty($data['hours_worked']) && !empty($data['check_in_at']) && !empty($data['check_out_at'])) {
            $in = Carbon::createFromFormat('H:i', $data['check_in_at']);
            $out = Carbon::createFromFormat('H:i', $data['check_out_at']);
            $minutes = $in->diffInMinutes($out, false);
            if ($minutes >= 0) {
                $data['hours_worked'] = round($minutes / 60, 2);
            }
        }

        $record = AttendanceRecord::query()->create($data);

        return redirect()->route('attendance-records.show', $record);
    }

    public function show(AttendanceRecord $attendanceRecord)
    {
        $attendanceRecord->load(['employee:id,first_name,last_name']);

        return Inertia::render('HR/AttendanceRecords/Show', [
            'record' => $attendanceRecord,
        ]);
    }

    public function edit(AttendanceRecord $attendanceRecord)
    {
        $attendanceRecord->load(['employee:id,first_name,last_name']);

        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        return Inertia::render('HR/AttendanceRecords/Edit', [
            'record' => $attendanceRecord,
            'employees' => $employees,
        ]);
    }

    public function update(Request $request, AttendanceRecord $attendanceRecord)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'work_date' => ['required', 'date'],
            'check_in_at' => ['nullable', 'date_format:H:i'],
            'check_out_at' => ['nullable', 'date_format:H:i'],
            'hours_worked' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        if (empty($data['hours_worked']) && !empty($data['check_in_at']) && !empty($data['check_out_at'])) {
            $in = Carbon::createFromFormat('H:i', $data['check_in_at']);
            $out = Carbon::createFromFormat('H:i', $data['check_out_at']);
            $minutes = $in->diffInMinutes($out, false);
            if ($minutes >= 0) {
                $data['hours_worked'] = round($minutes / 60, 2);
            }
        }

        $attendanceRecord->update($data);

        return redirect()->route('attendance-records.show', $attendanceRecord);
    }

    public function destroy(AttendanceRecord $attendanceRecord)
    {
        $attendanceRecord->delete();

        return redirect()->route('attendance-records.index');
    }
}
