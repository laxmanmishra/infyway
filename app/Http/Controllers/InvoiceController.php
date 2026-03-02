<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\TaxCode;
use App\Support\TenantFormatter;
use Illuminate\Support\Str;
use Inertia\Inertia;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:invoices.view')->only(['index', 'show']);
        $this->middleware('permission:invoices.create')->only(['create', 'store']);
        $this->middleware('permission:invoices.update')->only(['edit', 'update']);
        $this->middleware('permission:invoices.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices = Invoice::query()
            ->with(['customer'])
            ->orderByDesc('invoice_date')
            ->paginate(15)
            ->withQueryString();

        $formatter = new TenantFormatter();

        $invoices->getCollection()->transform(function (Invoice $inv) use ($formatter) {
            $inv->invoice_date_label = $formatter->formatDate($inv->invoice_date);
            $inv->due_date_label = $formatter->formatDate($inv->due_date);
            $inv->grand_total_label = $formatter->formatMoney($inv->grand_total, $inv->currency_code);
            return $inv;
        });

        return Inertia::render('Invoices/Index', [
            'invoices' => $invoices,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Invoices/Create', [
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name']),
            'taxCodes' => TaxCode::query()->where('is_active', true)->orderBy('code')->get(['id', 'code', 'name', 'type', 'rate']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'currency_code' => ['required', 'string', 'size:3'],
            'fx_rate' => ['required', 'numeric', 'min:0.00000001'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.description' => ['required', 'string', 'max:255'],
            'lines.*.qty' => ['required', 'numeric', 'min:0.0001'],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
            'lines.*.tax_code_id' => ['nullable', 'integer', 'exists:tax_codes,id'],
        ]);

        $customer = Customer::query()->findOrFail($data['customer_id']);

        $invoiceNumber = $this->generateInvoiceNumber();

        $taxCodes = TaxCode::query()
            ->whereIn('id', collect($data['lines'])->pluck('tax_code_id')->filter()->unique()->values())
            ->get()
            ->keyBy('id');

        $subtotal = 0;
        $taxTotal = 0;

        $linesToCreate = [];

        foreach ($data['lines'] as $line) {
            $lineSubtotal = round(((float) $line['qty']) * ((float) $line['unit_price']), 2);
            $rate = 0;

            if (!empty($line['tax_code_id']) && $taxCodes->has($line['tax_code_id'])) {
                $rate = (float) $taxCodes[$line['tax_code_id']]->rate;
            }

            $lineTax = round($lineSubtotal * ($rate / 100), 2);
            $lineTotal = $lineSubtotal + $lineTax;

            $subtotal += $lineSubtotal;
            $taxTotal += $lineTax;

            $linesToCreate[] = [
                'description' => $line['description'],
                'qty' => $line['qty'],
                'unit_price' => $line['unit_price'],
                'tax_code_id' => $line['tax_code_id'] ?? null,
                'line_subtotal' => $lineSubtotal,
                'line_tax' => $lineTax,
                'line_total' => $lineTotal,
            ];
        }

        $invoice = Invoice::query()->create([
            'customer_id' => $customer->id,
            'invoice_number' => $invoiceNumber,
            'invoice_date' => $data['invoice_date'],
            'due_date' => $data['due_date'] ?? null,
            'currency_code' => strtoupper($data['currency_code']),
            'fx_rate' => $data['fx_rate'],
            'subtotal' => round($subtotal, 2),
            'tax_total' => round($taxTotal, 2),
            'grand_total' => round($subtotal + $taxTotal, 2),
            'status' => 'issued',
        ]);

        $invoice->lines()->createMany($linesToCreate);

        return redirect()->route('invoices.show', $invoice);
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'lines.taxCode']);

        $formatter = new TenantFormatter();

        $invoice->invoice_date_label = $formatter->formatDate($invoice->invoice_date);
        $invoice->due_date_label = $formatter->formatDate($invoice->due_date);
        $invoice->subtotal_label = $formatter->formatMoney($invoice->subtotal, $invoice->currency_code);
        $invoice->tax_total_label = $formatter->formatMoney($invoice->tax_total, $invoice->currency_code);
        $invoice->grand_total_label = $formatter->formatMoney($invoice->grand_total, $invoice->currency_code);

        if ($invoice->relationLoaded('lines')) {
            $invoice->lines->transform(function ($line) use ($formatter, $invoice) {
                $line->unit_price_label = $formatter->formatMoney($line->unit_price, $invoice->currency_code);
                $line->line_total_label = $formatter->formatMoney($line->line_total, $invoice->currency_code);
                return $line;
            });
        }

        return Inertia::render('Invoices/Show', [
            'invoice' => $invoice,
        ]);
    }

    protected function generateInvoiceNumber(): string
    {
        $datePart = now()->format('Ymd');
        $randomPart = Str::upper(Str::random(6));

        return "INV-{$datePart}-{$randomPart}";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        //
    }
}
