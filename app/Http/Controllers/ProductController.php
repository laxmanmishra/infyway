<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:inventory.products.view')->only(['index', 'show']);
        $this->middleware('permission:inventory.products.create')->only(['create', 'store']);
        $this->middleware('permission:inventory.products.update')->only(['edit', 'update']);
        $this->middleware('permission:inventory.products.delete')->only(['destroy']);
    }

    public function index()
    {
        $products = Product::query()
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Inventory/Products/Index', [
            'products' => $products,
        ]);
    }

    public function create()
    {
        return Inertia::render('Inventory/Products/Create');
    }

    public function store(Request $request)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        $data = $request->validate([
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->where(fn ($q) => $q->where('tenant_id', $tenantId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'unit' => ['nullable', 'string', 'max:50'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $product = Product::query()->create($data);

        return redirect()->route('products.show', $product);
    }

    public function show(Product $product)
    {
        return Inertia::render('Inventory/Products/Show', [
            'product' => $product,
        ]);
    }

    public function edit(Product $product)
    {
        return Inertia::render('Inventory/Products/Edit', [
            'product' => $product,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        $data = $request->validate([
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')
                    ->ignore($product->id)
                    ->where(fn ($q) => $q->where('tenant_id', $tenantId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'unit' => ['nullable', 'string', 'max:50'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $product->update($data);

        return redirect()->route('products.show', $product);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index');
    }
}
