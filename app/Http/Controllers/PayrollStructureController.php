<?php

namespace App\Http\Controllers;

use App\Models\PayrollStructure;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PayrollStructureController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:hr.payroll_structures.view')->only(['index', 'show']);
        $this->middleware('permission:hr.payroll_structures.create')->only(['create', 'store']);
        $this->middleware('permission:hr.payroll_structures.update')->only(['edit', 'update']);
        $this->middleware('permission:hr.payroll_structures.delete')->only(['destroy']);
    }

    public function index()
    {
        $structures = PayrollStructure::query()
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('HR/PayrollStructures/Index', [
            'structures' => $structures,
        ]);
    }

    public function create()
    {
        return Inertia::render('HR/PayrollStructures/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'currency_code' => ['required', 'string', 'size:3'],
            'is_active' => ['boolean'],
        ]);

        $structure = PayrollStructure::query()->create([
            ...$data,
            'currency_code' => strtoupper($data['currency_code']),
        ]);

        return redirect()->route('payroll-structures.show', $structure);
    }

    public function show(PayrollStructure $payrollStructure)
    {
        return Inertia::render('HR/PayrollStructures/Show', [
            'structure' => $payrollStructure,
        ]);
    }

    public function edit(PayrollStructure $payrollStructure)
    {
        return Inertia::render('HR/PayrollStructures/Edit', [
            'structure' => $payrollStructure,
        ]);
    }

    public function update(Request $request, PayrollStructure $payrollStructure)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'currency_code' => ['required', 'string', 'size:3'],
            'is_active' => ['boolean'],
        ]);

        $payrollStructure->update([
            ...$data,
            'currency_code' => strtoupper($data['currency_code']),
        ]);

        return redirect()->route('payroll-structures.show', $payrollStructure);
    }

    public function destroy(PayrollStructure $payrollStructure)
    {
        $payrollStructure->delete();

        return redirect()->route('payroll-structures.index');
    }
}
