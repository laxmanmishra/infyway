<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PayrollRun;
use App\Models\PayrollStructure;
use App\Support\TenantFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PayrollRunController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:hr.payroll_runs.view')->only(['index', 'show']);
        $this->middleware('permission:hr.payroll_runs.create')->only(['create', 'store']);
        $this->middleware('permission:hr.payroll_runs.update')->only(['edit', 'update']);
        $this->middleware('permission:hr.payroll_runs.delete')->only(['destroy']);
    }

    public function index()
    {
        $runs = PayrollRun::query()
            ->with(['payrollStructure:id,name'])
            ->orderByDesc('run_date')
            ->paginate(20)
            ->withQueryString();

        $formatter = new TenantFormatter();

        $runs->getCollection()->transform(function (PayrollRun $run) use ($formatter) {
            $run->run_date_label = $formatter->formatDate($run->run_date);
            $run->period_start_label = $formatter->formatDate($run->period_start);
            $run->period_end_label = $formatter->formatDate($run->period_end);
            $run->gross_total_label = $formatter->formatMoney($run->gross_total, $run->currency_code);
            $run->deductions_total_label = $formatter->formatMoney($run->deductions_total, $run->currency_code);
            $run->net_total_label = $formatter->formatMoney($run->net_total, $run->currency_code);
            return $run;
        });

        return Inertia::render('HR/PayrollRuns/Index', [
            'runs' => $runs,
        ]);
    }

    public function create()
    {
        return Inertia::render('HR/PayrollRuns/Create', [
            'structures' => PayrollStructure::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'currency_code']),
            'employees' => Employee::query()->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'payroll_structure_id' => ['nullable', 'integer', 'exists:payroll_structures,id'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'run_date' => ['required', 'date'],
            'currency_code' => ['required', 'string', 'size:3'],
            'status' => ['required', 'string', 'max:50'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.employee_id' => ['required', 'integer', 'exists:employees,id'],
            'items.*.gross' => ['required', 'numeric', 'min:0'],
            'items.*.deductions' => ['required', 'numeric', 'min:0'],
        ]);

        $runCode = $this->generateRunCode();

        $grossTotal = 0;
        $deductionsTotal = 0;
        $itemsToCreate = [];

        foreach ($data['items'] as $item) {
            $gross = round((float) $item['gross'], 2);
            $deductions = round((float) $item['deductions'], 2);
            $net = round($gross - $deductions, 2);

            $grossTotal += $gross;
            $deductionsTotal += $deductions;

            $itemsToCreate[] = [
                'employee_id' => $item['employee_id'],
                'gross' => $gross,
                'deductions' => $deductions,
                'net' => $net,
            ];
        }

        $run = PayrollRun::query()->create([
            'payroll_structure_id' => $data['payroll_structure_id'] ?? null,
            'run_code' => $runCode,
            'period_start' => $data['period_start'],
            'period_end' => $data['period_end'],
            'run_date' => $data['run_date'],
            'currency_code' => strtoupper($data['currency_code']),
            'gross_total' => round($grossTotal, 2),
            'deductions_total' => round($deductionsTotal, 2),
            'net_total' => round($grossTotal - $deductionsTotal, 2),
            'status' => $data['status'],
        ]);

        $run->items()->createMany($itemsToCreate);

        return redirect()->route('payroll-runs.show', $run);
    }

    public function show(PayrollRun $payrollRun)
    {
        $payrollRun->load([
            'payrollStructure:id,name',
            'items.employee:id,first_name,last_name',
        ]);

        $formatter = new TenantFormatter();

        $payrollRun->run_date_label = $formatter->formatDate($payrollRun->run_date);
        $payrollRun->period_start_label = $formatter->formatDate($payrollRun->period_start);
        $payrollRun->period_end_label = $formatter->formatDate($payrollRun->period_end);

        $payrollRun->gross_total_label = $formatter->formatMoney($payrollRun->gross_total, $payrollRun->currency_code);
        $payrollRun->deductions_total_label = $formatter->formatMoney($payrollRun->deductions_total, $payrollRun->currency_code);
        $payrollRun->net_total_label = $formatter->formatMoney($payrollRun->net_total, $payrollRun->currency_code);

        if ($payrollRun->relationLoaded('items')) {
            $payrollRun->items->transform(function ($item) use ($formatter, $payrollRun) {
                $item->gross_label = $formatter->formatMoney($item->gross, $payrollRun->currency_code);
                $item->deductions_label = $formatter->formatMoney($item->deductions, $payrollRun->currency_code);
                $item->net_label = $formatter->formatMoney($item->net, $payrollRun->currency_code);
                return $item;
            });
        }

        return Inertia::render('HR/PayrollRuns/Show', [
            'run' => $payrollRun,
        ]);
    }

    public function edit(PayrollRun $payrollRun)
    {
        $payrollRun->load(['items']);

        return Inertia::render('HR/PayrollRuns/Edit', [
            'run' => $payrollRun,
            'structures' => PayrollStructure::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'currency_code']),
            'employees' => Employee::query()->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name']),
        ]);
    }

    public function update(Request $request, PayrollRun $payrollRun)
    {
        $data = $request->validate([
            'payroll_structure_id' => ['nullable', 'integer', 'exists:payroll_structures,id'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'run_date' => ['required', 'date'],
            'currency_code' => ['required', 'string', 'size:3'],
            'status' => ['required', 'string', 'max:50'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.employee_id' => ['required', 'integer', 'exists:employees,id'],
            'items.*.gross' => ['required', 'numeric', 'min:0'],
            'items.*.deductions' => ['required', 'numeric', 'min:0'],
        ]);

        $grossTotal = 0;
        $deductionsTotal = 0;
        $itemsToCreate = [];

        foreach ($data['items'] as $item) {
            $gross = round((float) $item['gross'], 2);
            $deductions = round((float) $item['deductions'], 2);
            $net = round($gross - $deductions, 2);

            $grossTotal += $gross;
            $deductionsTotal += $deductions;

            $itemsToCreate[] = [
                'employee_id' => $item['employee_id'],
                'gross' => $gross,
                'deductions' => $deductions,
                'net' => $net,
            ];
        }

        $payrollRun->update([
            'payroll_structure_id' => $data['payroll_structure_id'] ?? null,
            'period_start' => $data['period_start'],
            'period_end' => $data['period_end'],
            'run_date' => $data['run_date'],
            'currency_code' => strtoupper($data['currency_code']),
            'gross_total' => round($grossTotal, 2),
            'deductions_total' => round($deductionsTotal, 2),
            'net_total' => round($grossTotal - $deductionsTotal, 2),
            'status' => $data['status'],
        ]);

        $payrollRun->items()->delete();
        $payrollRun->items()->createMany($itemsToCreate);

        return redirect()->route('payroll-runs.show', $payrollRun);
    }

    public function destroy(PayrollRun $payrollRun)
    {
        $payrollRun->delete();

        return redirect()->route('payroll-runs.index');
    }

    protected function generateRunCode(): string
    {
        $datePart = now()->format('Ymd');
        $randomPart = Str::upper(Str::random(6));

        return "PAY-{$datePart}-{$randomPart}";
    }
}
