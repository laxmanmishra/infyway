<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:customers.view')->only(['index', 'show']);
        $this->middleware('permission:customers.create')->only(['create', 'store']);
        $this->middleware('permission:customers.update')->only(['edit', 'update']);
        $this->middleware('permission:customers.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::query()
            ->select(['id', 'tenant_id', 'name', 'region', 'email', 'phone', 'billing_address', 'shipping_address', 'tax_number', 'currency_code', 'created_at'])
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Customers/Index', [
            'customers' => $customers,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $currencies = Currency::query()->orderBy('code')->get(['code', 'name', 'symbol']);
        $defaultCurrencyCode = app()->bound('tenant') ? app('tenant')->default_currency_code : null;

        return Inertia::render('Customers/Create', [
            'currencies' => $currencies,
            'defaultCurrencyCode' => $defaultCurrencyCode,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'billing_address' => ['nullable', 'string', 'max:500'],
            'shipping_address' => ['nullable', 'string'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'currency_code' => ['nullable', 'string', 'size:3', 'exists:currencies,code'],
        ]);

        if (empty($data['currency_code'])) {
            $data['currency_code'] = app()->bound('tenant') ? app('tenant')->default_currency_code : null;
        }

        $customer = Customer::query()->create($data);

        return redirect()->route('customers.show', $customer);
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return Inertia::render('Customers/Show', [
            'customer' => $customer,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        $currencies = Currency::query()->orderBy('code')->get(['code', 'name', 'symbol']);
        $defaultCurrencyCode = app()->bound('tenant') ? app('tenant')->default_currency_code : null;

        return Inertia::render('Customers/Edit', [
            'customer' => $customer,
            'currencies' => $currencies,
            'defaultCurrencyCode' => $defaultCurrencyCode,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'billing_address' => ['nullable', 'string', 'max:500'],
            'shipping_address' => ['nullable', 'string'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'currency_code' => ['nullable', 'string', 'size:3', 'exists:currencies,code'],
        ]);

        if (empty($data['currency_code'])) {
            $data['currency_code'] = app()->bound('tenant') ? app('tenant')->default_currency_code : null;
        }

        $customer->update($data);

        return redirect()->route('customers.show', $customer);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index');
    }
}
