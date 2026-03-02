<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:vendors.view')->only(['index', 'show', 'exportCsv']);
        $this->middleware('permission:vendors.create')->only(['create', 'store']);
        $this->middleware('permission:vendors.update')->only(['edit', 'update']);
        $this->middleware('permission:vendors.delete')->only(['destroy']);
    }

    public function index()
    {
        $vendors = Vendor::query()
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Vendors/Index', [
            'vendors' => $vendors,
        ]);
    }

    public function exportCsv()
    {
        $fileName = 'vendors.csv';

        $vendors = Vendor::query()
            ->orderBy('name')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $columns = [
            'Vendor ID',
            'Code',
            'Name',
            'Email',
            'Phone',
            'Tax Number',
            'Billing Address',
            'Active? (Y/N)',
        ];

        return response()->stream(function () use ($vendors, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);

            foreach ($vendors as $v) {
                fputcsv($handle, [
                    $v->code ?? $v->id,
                    $v->code ?? '',
                    $v->name ?? '',
                    $v->email ?? '',
                    $v->phone ?? '',
                    $v->tax_number ?? '',
                    $v->billing_address ?? '',
                    $v->is_active === null ? '' : ($v->is_active ? 'Y' : 'N'),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function create()
    {
        return Inertia::render('Vendors/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'billing_address' => ['nullable', 'string', 'max:500'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $vendor = Vendor::query()->create($data);

        return redirect()->route('vendors.show', $vendor);
    }

    public function show(Vendor $vendor)
    {
        return Inertia::render('Vendors/Show', [
            'vendor' => $vendor,
        ]);
    }

    public function edit(Vendor $vendor)
    {
        return Inertia::render('Vendors/Edit', [
            'vendor' => $vendor,
        ]);
    }

    public function update(Request $request, Vendor $vendor)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'billing_address' => ['nullable', 'string', 'max:500'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $vendor->update($data);

        return redirect()->route('vendors.show', $vendor);
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();

        return redirect()->route('vendors.index');
    }
}
