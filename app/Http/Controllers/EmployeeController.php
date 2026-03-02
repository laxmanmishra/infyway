<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:hr.employees.view')->only(['index', 'show', 'exportCsv']);
        $this->middleware('permission:hr.employees.create')->only(['create', 'store']);
        $this->middleware('permission:hr.employees.update')->only(['edit', 'update']);
        $this->middleware('permission:hr.employees.delete')->only(['destroy']);
    }

    public function index()
    {
        $employees = Employee::query()
            ->with(['department:id,name'])
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('HR/Employees/Index', [
            'employees' => $employees,
        ]);
    }

    public function exportCsv()
    {
        $fileName = 'employees.csv';

        $employees = Employee::query()
            ->with(['department:id,name'])
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $columns = [
            'Employee ID',
            'Name',
            'Email',
            'Date of Hiring (DD/MM/YYYY)',
            'Professional Tax Location (State)',
            'Title',
            'Department',
            'Annual CTC',
            'PAN',
            'Provident Fund? (Y/N)',
            'PF UAN',
            'ESIC Number',
            'Taxable salary paid in current F.Y. till now by current employer outside XPayroll',
            'Exemptions in current F.Y. till now',
            'TDS deducted in current F.Y. till now',
            'Past Taxable Salary',
            'Past TDS',
            'Phone Number',
            'Gender (M/F/Other)',
            'Date of Birth (DD/MM/YYYY)',
            'Bank Account Number',
            'Bank IFSC Code',
        ];

        return response()->stream(function () use ($employees, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);

            foreach ($employees as $e) {
                $name = trim(($e->first_name ?? '') . ' ' . ($e->last_name ?? ''));
                $joinDate = $e->join_date ? Carbon::parse($e->join_date)->format('d/m/Y') : '';
                $dob = $e->date_of_birth ? Carbon::parse($e->date_of_birth)->format('d/m/Y') : '';

                fputcsv($handle, [
                    $e->employee_code ?? $e->id,
                    $name,
                    $e->email ?? '',
                    $joinDate,
                    $e->professional_tax_state ?? '',
                    $e->title ?? '',
                    $e->department?->name ?? '',
                    $e->annual_ctc ?? '',
                    $e->pan ?? '',
                    $e->provident_fund === null ? '' : ($e->provident_fund ? 'Y' : 'N'),
                    $e->pf_uan ?? '',
                    $e->esic_number ?? '',
                    $e->taxable_salary_current_fy_outside ?? '',
                    $e->exemptions_current_fy ?? '',
                    $e->tds_deducted_current_fy ?? '',
                    $e->past_taxable_salary ?? '',
                    $e->past_tds ?? '',
                    $e->phone ?? '',
                    $e->gender ?? '',
                    $dob,
                    $e->bank_account_number ?? '',
                    $e->bank_ifsc_code ?? '',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function create()
    {
        $departments = Department::query()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('HR/Employees/Create', [
            'departments' => $departments,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'employee_code' => ['nullable', 'string', 'max:50'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'join_date' => ['required', 'string', 'regex:/^\d{2}\/\d{2}\/\d{4}$/'],
            'professional_tax_state' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'annual_ctc' => ['required', 'numeric', 'min:0'],
            'pan' => ['required', 'string', 'max:50'],
            'provident_fund' => ['required', 'boolean'],
            'pf_uan' => ['nullable', 'string', 'max:50'],
            'esic_number' => ['nullable', 'string', 'max:50'],
            'taxable_salary_current_fy_outside' => ['nullable', 'numeric', 'min:0'],
            'exemptions_current_fy' => ['nullable', 'numeric', 'min:0'],
            'tds_deducted_current_fy' => ['nullable', 'numeric', 'min:0'],
            'past_taxable_salary' => ['nullable', 'numeric', 'min:0'],
            'past_tds' => ['nullable', 'numeric', 'min:0'],
            'gender' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'string', 'regex:/^\d{2}\/\d{2}\/\d{4}$/'],
            'bank_account_number' => ['nullable', 'string', 'max:100'],
            'bank_ifsc_code' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        $data['join_date'] = Carbon::createFromFormat('d/m/Y', $data['join_date'])->toDateString();
        if (!empty($data['date_of_birth'])) {
            $data['date_of_birth'] = Carbon::createFromFormat('d/m/Y', $data['date_of_birth'])->toDateString();
        }

        $employee = Employee::query()->create($data);

        return redirect()->route('employees.show', $employee);
    }

    public function show(Employee $employee)
    {
        $employee->load(['department:id,name']);

        $employee->join_date_label = $employee->join_date ? Carbon::parse($employee->join_date)->format('d/m/Y') : null;
        $employee->date_of_birth_label = $employee->date_of_birth ? Carbon::parse($employee->date_of_birth)->format('d/m/Y') : null;

        return Inertia::render('HR/Employees/Show', [
            'employee' => $employee,
        ]);
    }

    public function edit(Employee $employee)
    {
        $departments = Department::query()->orderBy('name')->get(['id', 'name']);

        $employee->join_date_label = $employee->join_date ? Carbon::parse($employee->join_date)->format('d/m/Y') : null;
        $employee->date_of_birth_label = $employee->date_of_birth ? Carbon::parse($employee->date_of_birth)->format('d/m/Y') : null;

        return Inertia::render('HR/Employees/Edit', [
            'employee' => $employee,
            'departments' => $departments,
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'employee_code' => ['nullable', 'string', 'max:50'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'join_date' => ['required', 'string', 'regex:/^\d{2}\/\d{2}\/\d{4}$/'],
            'professional_tax_state' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'annual_ctc' => ['required', 'numeric', 'min:0'],
            'pan' => ['required', 'string', 'max:50'],
            'provident_fund' => ['required', 'boolean'],
            'pf_uan' => ['nullable', 'string', 'max:50'],
            'esic_number' => ['nullable', 'string', 'max:50'],
            'taxable_salary_current_fy_outside' => ['nullable', 'numeric', 'min:0'],
            'exemptions_current_fy' => ['nullable', 'numeric', 'min:0'],
            'tds_deducted_current_fy' => ['nullable', 'numeric', 'min:0'],
            'past_taxable_salary' => ['nullable', 'numeric', 'min:0'],
            'past_tds' => ['nullable', 'numeric', 'min:0'],
            'gender' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'string', 'regex:/^\d{2}\/\d{2}\/\d{4}$/'],
            'bank_account_number' => ['nullable', 'string', 'max:100'],
            'bank_ifsc_code' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        $data['join_date'] = Carbon::createFromFormat('d/m/Y', $data['join_date'])->toDateString();
        if (!empty($data['date_of_birth'])) {
            $data['date_of_birth'] = Carbon::createFromFormat('d/m/Y', $data['date_of_birth'])->toDateString();
        }

        $employee->update($data);

        return redirect()->route('employees.show', $employee);
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index');
    }
}
