<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:hr.departments.view')->only(['index', 'show']);
        $this->middleware('permission:hr.departments.create')->only(['create', 'store']);
        $this->middleware('permission:hr.departments.update')->only(['edit', 'update']);
        $this->middleware('permission:hr.departments.delete')->only(['destroy']);
    }

    public function index()
    {
        $departments = Department::query()
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('HR/Departments/Index', [
            'departments' => $departments,
        ]);
    }

    public function create()
    {
        return Inertia::render('HR/Departments/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ]);

        $department = Department::query()->create($data);

        return redirect()->route('departments.show', $department);
    }

    public function show(Department $department)
    {
        return Inertia::render('HR/Departments/Show', [
            'department' => $department,
        ]);
    }

    public function edit(Department $department)
    {
        return Inertia::render('HR/Departments/Edit', [
            'department' => $department,
        ]);
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ]);

        $department->update($data);

        return redirect()->route('departments.show', $department);
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('departments.index');
    }
}
