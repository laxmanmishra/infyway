<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class WarehouseController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:inventory.warehouses.view')->only(['index', 'show']);
        $this->middleware('permission:inventory.warehouses.create')->only(['create', 'store']);
        $this->middleware('permission:inventory.warehouses.update')->only(['edit', 'update']);
        $this->middleware('permission:inventory.warehouses.delete')->only(['destroy']);
    }

    public function index()
    {
        $warehouses = Warehouse::query()
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Inventory/Warehouses/Index', [
            'warehouses' => $warehouses,
        ]);
    }

    public function create()
    {
        return Inertia::render('Inventory/Warehouses/Create');
    }

    public function store(Request $request)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        $data = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('warehouses', 'code')->where(fn ($q) => $q->where('tenant_id', $tenantId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $warehouse = Warehouse::query()->create($data);

        return redirect()->route('warehouses.show', $warehouse);
    }

    public function show(Warehouse $warehouse)
    {
        return Inertia::render('Inventory/Warehouses/Show', [
            'warehouse' => $warehouse,
        ]);
    }

    public function edit(Warehouse $warehouse)
    {
        return Inertia::render('Inventory/Warehouses/Edit', [
            'warehouse' => $warehouse,
        ]);
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        $data = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('warehouses', 'code')
                    ->ignore($warehouse->id)
                    ->where(fn ($q) => $q->where('tenant_id', $tenantId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $warehouse->update($data);

        return redirect()->route('warehouses.show', $warehouse);
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();

        return redirect()->route('warehouses.index');
    }
}
