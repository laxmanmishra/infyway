<?php

namespace App\Http\Controllers;

use App\Models\PurchaseInvoice;
use App\Models\TaxCode;
use App\Models\Vendor;
use App\Support\TenantFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PurchaseInvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:purchases.invoices.view')->only(['index', 'show', 'exportCsv']);
        $this->middleware('permission:purchases.invoices.create')->only(['create', 'store']);
        $this->middleware('permission:purchases.invoices.update')->only(['edit', 'update']);
        $this->middleware('permission:purchases.invoices.delete')->only(['destroy']);
    }

    public function index()
    {
        $vendorId = request()->query('vendor_id');

        $invoices = PurchaseInvoice::query()
            ->with(['vendor:id,name'])
            ->when($vendorId, fn ($q) => $q->where('vendor_id', $vendorId))
            ->orderByDesc('invoice_date')
            ->paginate(15)
            ->withQueryString();

        $formatter = new TenantFormatter();

        $invoices->getCollection()->transform(function (PurchaseInvoice $inv) use ($formatter) {
            $inv->invoice_date_label = $formatter->formatDate($inv->invoice_date);
            $inv->due_date_label = $formatter->formatDate($inv->due_date);
            $inv->grand_total_label = $formatter->formatMoney($inv->grand_total, $inv->currency_code);
            return $inv;
        });

        return Inertia::render('Purchases/PurchaseInvoices/Index', [
            'invoices' => $invoices,
            'vendorId' => $vendorId,
        ]);
    }

    public function create()
    {
        $defaultCurrencyCode = app()->bound('tenant') ? app('tenant')->default_currency_code : 'INR';
        $vendorId = request()->query('vendor_id');

        return Inertia::render('Purchases/PurchaseInvoices/Create', [
            'vendors' => Vendor::query()->orderBy('name')->get(['id', 'name']),
            'taxCodes' => TaxCode::query()->where('is_active', true)->orderBy('code')->get(['id', 'code', 'name', 'type', 'rate']),
            'defaultCurrencyCode' => $defaultCurrencyCode,
            'vendorId' => $vendorId,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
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

        $vendor = Vendor::query()->findOrFail($data['vendor_id']);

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

        $invoice = PurchaseInvoice::query()->create([
            'vendor_id' => $vendor->id,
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

        return redirect()->route('purchase-invoices.show', $invoice);
    }

    public function exportCsv(Request $request)
    {
        $vendorId = $request->query('vendor_id');

        $invoices = PurchaseInvoice::query()
            ->with(['vendor:id,name'])
            ->when($vendorId, fn ($q) => $q->where('vendor_id', $vendorId))
            ->orderByDesc('invoice_date')
            ->get();

        $fileName = $vendorId ? "purchase_invoices_vendor_{$vendorId}.csv" : 'purchase_invoices.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $columns = [
            'Bill Number',
            'Invoice Date',
            'Due Date',
            'Vendor',
            'Currency',
            'FX Rate',
            'Subtotal',
            'Tax Total',
            'Grand Total',
            'Status',
        ];

        $formatter = new TenantFormatter();

        return response()->stream(function () use ($invoices, $columns, $formatter) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);

            foreach ($invoices as $inv) {
                fputcsv($handle, [
                    $inv->invoice_number,
                    $formatter->formatDate($inv->invoice_date),
                    $formatter->formatDate($inv->due_date),
                    $inv->vendor?->name ?? '',
                    $inv->currency_code,
                    $inv->fx_rate,
                    $inv->subtotal,
                    $inv->tax_total,
                    $inv->grand_total,
                    $inv->status,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function show(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->load(['vendor:id,name', 'lines.taxCode']);

        $formatter = new TenantFormatter();

        $purchaseInvoice->invoice_date_label = $formatter->formatDate($purchaseInvoice->invoice_date);
        $purchaseInvoice->due_date_label = $formatter->formatDate($purchaseInvoice->due_date);
        $purchaseInvoice->subtotal_label = $formatter->formatMoney($purchaseInvoice->subtotal, $purchaseInvoice->currency_code);
        $purchaseInvoice->tax_total_label = $formatter->formatMoney($purchaseInvoice->tax_total, $purchaseInvoice->currency_code);
        $purchaseInvoice->grand_total_label = $formatter->formatMoney($purchaseInvoice->grand_total, $purchaseInvoice->currency_code);

        if ($purchaseInvoice->relationLoaded('lines')) {
            $purchaseInvoice->lines->transform(function ($line) use ($formatter, $purchaseInvoice) {
                $line->unit_price_label = $formatter->formatMoney($line->unit_price, $purchaseInvoice->currency_code);
                $line->line_total_label = $formatter->formatMoney($line->line_total, $purchaseInvoice->currency_code);
                return $line;
            });
        }

        return Inertia::render('Purchases/PurchaseInvoices/Show', [
            'invoice' => $purchaseInvoice,
        ]);
    }

    protected function generateInvoiceNumber(): string
    {
        $datePart = now()->format('Ymd');
        $randomPart = Str::upper(Str::random(6));

        return "BILL-{$datePart}-{$randomPart}";
    }

    public function edit(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->load(['lines']);
        $defaultCurrencyCode = app()->bound('tenant') ? app('tenant')->default_currency_code : 'INR';

        return Inertia::render('Purchases/PurchaseInvoices/Edit', [
            'invoice' => $purchaseInvoice,
            'vendors' => Vendor::query()->orderBy('name')->get(['id', 'name']),
            'taxCodes' => TaxCode::query()->where('is_active', true)->orderBy('code')->get(['id', 'code', 'name', 'type', 'rate']),
            'defaultCurrencyCode' => $defaultCurrencyCode,
        ]);
    }

    public function update(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'currency_code' => ['required', 'string', 'size:3'],
            'fx_rate' => ['required', 'numeric', 'min:0.00000001'],
            'status' => ['required', 'string', 'max:50'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.description' => ['required', 'string', 'max:255'],
            'lines.*.qty' => ['required', 'numeric', 'min:0.0001'],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
            'lines.*.tax_code_id' => ['nullable', 'integer', 'exists:tax_codes,id'],
        ]);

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

        $purchaseInvoice->update([
            'vendor_id' => $data['vendor_id'],
            'invoice_date' => $data['invoice_date'],
            'due_date' => $data['due_date'] ?? null,
            'currency_code' => strtoupper($data['currency_code']),
            'fx_rate' => $data['fx_rate'],
            'subtotal' => round($subtotal, 2),
            'tax_total' => round($taxTotal, 2),
            'grand_total' => round($subtotal + $taxTotal, 2),
            'status' => $data['status'],
        ]);

        $purchaseInvoice->lines()->delete();
        $purchaseInvoice->lines()->createMany($linesToCreate);

        return redirect()->route('purchase-invoices.show', $purchaseInvoice);
    }

    public function destroy(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->delete();

        return redirect()->route('purchase-invoices.index');
    }
}
