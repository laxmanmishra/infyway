<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\PayrollRun;
use App\Models\PayrollStructure;
use App\Models\Product;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\ProjectTask;
use App\Models\ProjectTimeLog;
use App\Models\PurchaseInvoice;
use App\Models\TaxCode;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Warehouse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $india = Tenant::query()->firstOrCreate(
            ['code' => 'india'],
            [
                'name' => 'India',
                'default_currency_code' => 'INR',
                'default_locale' => 'hi',
                'timezone' => 'Asia/Kolkata',
                'settings' => [
                    'tax_regime' => 'gst',
                ],
            ]
        );

        $uae = Tenant::query()->firstOrCreate(
            ['code' => 'uae'],
            [
                'name' => 'UAE',
                'default_currency_code' => 'AED',
                'default_locale' => 'ar',
                'timezone' => 'Asia/Dubai',
                'settings' => [
                    'tax_regime' => 'vat',
                ],
            ]
        );

        Currency::query()->firstOrCreate(
            ['code' => 'INR'],
            ['name' => 'Indian Rupee', 'symbol' => '₹', 'precision' => 2]
        );
        Currency::query()->firstOrCreate(
            ['code' => 'AED'],
            ['name' => 'UAE Dirham', 'symbol' => 'د.إ', 'precision' => 2]
        );

        foreach ([0, 5, 12, 18, 28] as $rate) {
            TaxCode::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $india->id, 'code' => 'GST_' . $rate],
                [
                    'name' => 'GST ' . $rate . '%',
                    'type' => 'gst',
                    'rate' => $rate,
                    'meta' => [],
                    'is_active' => true,
                ]
            );
        }

        foreach ([0, 5] as $rate) {
            TaxCode::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $uae->id, 'code' => 'VAT_' . $rate],
                [
                    'name' => 'VAT ' . $rate . '%',
                    'type' => 'vat',
                    'rate' => $rate,
                    'meta' => [],
                    'is_active' => true,
                ]
            );
        }

        User::query()->firstOrCreate(
            ['email' => 'india.admin@example.com'],
            [
                'tenant_id' => $india->id,
                'name' => 'India Admin',
                'password' => Hash::make('password'),
                'locale' => 'hi',
                'timezone' => 'Asia/Kolkata',
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'uae.admin@example.com'],
            [
                'tenant_id' => $uae->id,
                'name' => 'UAE Admin',
                'password' => Hash::make('password'),
                'locale' => 'ar',
                'timezone' => 'Asia/Dubai',
            ]
        );

        setPermissionsTeamId($india->id);
        $indiaAdminRole = Role::query()->firstOrCreate(['name' => 'india:Admin', 'guard_name' => 'web']);

        setPermissionsTeamId($uae->id);
        $uaeAdminRole = Role::query()->firstOrCreate(['name' => 'uae:Admin', 'guard_name' => 'web']);

        $permissions = [
            'admin.rbac.manage',
            'admin.users.manage',
            'admin.tenant_settings.manage',

            'ess.timesheets.view_own',
            'ess.timesheets.create_own',
            'ess.timesheets.delete_own',
            'ess.leave_requests.view_own',
            'ess.leave_requests.create_own',

            'pm.projects.view',
            'pm.projects.create',
            'pm.projects.update',
            'pm.projects.delete',
            'pm.tasks.manage',
            'pm.milestones.manage',
            'pm.time_logs.manage',
            'inventory.products.view',
            'inventory.products.create',
            'inventory.products.update',
            'inventory.products.delete',
            'inventory.warehouses.view',
            'inventory.warehouses.create',
            'inventory.warehouses.update',
            'inventory.warehouses.delete',
            'hr.departments.view',
            'hr.departments.create',
            'hr.departments.update',
            'hr.departments.delete',
            'hr.employees.view',
            'hr.employees.create',
            'hr.employees.update',
            'hr.employees.delete',
            'hr.leave_types.view',
            'hr.leave_types.create',
            'hr.leave_types.update',
            'hr.leave_types.delete',
            'hr.leave_requests.view',
            'hr.leave_requests.create',
            'hr.leave_requests.update',
            'hr.leave_requests.delete',
            'hr.leave_requests.approve',
            'hr.attendance.view',
            'hr.attendance.create',
            'hr.attendance.update',
            'hr.attendance.delete',
            'hr.payroll_structures.view',
            'hr.payroll_structures.create',
            'hr.payroll_structures.update',
            'hr.payroll_structures.delete',
            'hr.payroll_runs.view',
            'hr.payroll_runs.create',
            'hr.payroll_runs.update',
            'hr.payroll_runs.delete',
            'customers.view',
            'customers.create',
            'customers.update',
            'customers.delete',
            'invoices.view',
            'invoices.create',
            'invoices.update',
            'invoices.delete',

            'vendors.view',
            'vendors.create',
            'vendors.update',
            'vendors.delete',

            'purchases.invoices.view',
            'purchases.invoices.create',
            'purchases.invoices.update',
            'purchases.invoices.delete',
        ];

        foreach ($permissions as $permissionName) {
            Permission::query()->firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        $allPermissions = Permission::query()->whereIn('name', $permissions)->get();
        $indiaAdminRole->syncPermissions($allPermissions);
        $uaeAdminRole->syncPermissions($allPermissions);

        setPermissionsTeamId($india->id);
        $indiaEmployeeRole = Role::query()->firstOrCreate(['name' => 'india:Employee', 'guard_name' => 'web']);
        $indiaEmployeeRole->syncPermissions(Permission::query()->whereIn('name', [
            'ess.timesheets.view_own',
            'ess.timesheets.create_own',
            'ess.timesheets.delete_own',
            'ess.leave_requests.view_own',
            'ess.leave_requests.create_own',
        ])->get());

        setPermissionsTeamId($uae->id);
        $uaeEmployeeRole = Role::query()->firstOrCreate(['name' => 'uae:Employee', 'guard_name' => 'web']);
        $uaeEmployeeRole->syncPermissions(Permission::query()->whereIn('name', [
            'ess.timesheets.view_own',
            'ess.timesheets.create_own',
            'ess.timesheets.delete_own',
            'ess.leave_requests.view_own',
            'ess.leave_requests.create_own',
        ])->get());

        setPermissionsTeamId($india->id);
        User::query()->where('email', 'india.admin@example.com')->first()?->syncRoles([$indiaAdminRole]);

        setPermissionsTeamId($uae->id);
        User::query()->where('email', 'uae.admin@example.com')->first()?->syncRoles([$uaeAdminRole]);

        $seedTenantData = function (Tenant $tenant, string $currencyCode, string $adminEmail): void {
            $adminUser = User::query()->where('email', $adminEmail)->first();

            $warehouses = collect([
                ['code' => 'MAIN', 'name' => 'Main Warehouse', 'address' => 'Head Office'],
                ['code' => 'BR-01', 'name' => 'Branch Warehouse', 'address' => 'Branch Location'],
            ])->map(fn ($w) => Warehouse::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $w['code']],
                [
                    'name' => $w['name'],
                    'address' => $w['address'],
                    'is_active' => true,
                ]
            ));

            $products = collect([
                ['sku' => 'P-1001', 'name' => 'Office Chair', 'unit' => 'pcs', 'sale_price' => 4500, 'cost_price' => 3000],
                ['sku' => 'P-1002', 'name' => 'Office Desk', 'unit' => 'pcs', 'sale_price' => 9000, 'cost_price' => 6500],
                ['sku' => 'P-1003', 'name' => 'Laptop', 'unit' => 'pcs', 'sale_price' => 75000, 'cost_price' => 68000],
                ['sku' => 'P-1004', 'name' => 'Mouse', 'unit' => 'pcs', 'sale_price' => 600, 'cost_price' => 350],
                ['sku' => 'P-1005', 'name' => 'Keyboard', 'unit' => 'pcs', 'sale_price' => 1200, 'cost_price' => 800],
                ['sku' => 'P-1006', 'name' => 'Printer', 'unit' => 'pcs', 'sale_price' => 18000, 'cost_price' => 15000],
            ])->map(fn ($p) => Product::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'sku' => $p['sku']],
                [
                    'name' => $p['name'],
                    'description' => null,
                    'unit' => $p['unit'],
                    'sale_price' => $p['sale_price'],
                    'cost_price' => $p['cost_price'],
                    'is_active' => true,
                ]
            ));

            $departments = collect([
                ['code' => 'HR', 'name' => 'Human Resources'],
                ['code' => 'SALES', 'name' => 'Sales'],
                ['code' => 'FIN', 'name' => 'Finance'],
            ])->map(fn ($d) => Department::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $d['code']],
                [
                    'name' => $d['name'],
                    'is_active' => true,
                ]
            ));

            $employees = collect([
                ['employee_code' => 'EMP-001', 'first_name' => 'Amit', 'last_name' => 'Shah', 'email' => 'emp1+' . $tenant->code . '@example.com', 'phone' => '9000000001', 'job_title' => 'Manager'],
                ['employee_code' => 'EMP-002', 'first_name' => 'Neha', 'last_name' => 'Patel', 'email' => 'emp2+' . $tenant->code . '@example.com', 'phone' => '9000000002', 'job_title' => 'Executive'],
                ['employee_code' => 'EMP-003', 'first_name' => 'Rahul', 'last_name' => 'Mehta', 'email' => 'emp3+' . $tenant->code . '@example.com', 'phone' => '9000000003', 'job_title' => 'Accountant'],
                ['employee_code' => 'EMP-004', 'first_name' => 'Sara', 'last_name' => 'Khan', 'email' => 'emp4+' . $tenant->code . '@example.com', 'phone' => '9000000004', 'job_title' => 'HR Officer'],
                ['employee_code' => 'EMP-005', 'first_name' => 'Vikram', 'last_name' => 'Singh', 'email' => 'emp5+' . $tenant->code . '@example.com', 'phone' => '9000000005', 'job_title' => 'Sales Rep'],
            ])->map(function ($e, $idx) use ($tenant, $departments) {
                $department = $departments[$idx % $departments->count()];

                return Employee::query()->withoutGlobalScopes()->firstOrCreate(
                    ['tenant_id' => $tenant->id, 'employee_code' => $e['employee_code']],
                    [
                        'department_id' => $department->id,
                        'first_name' => $e['first_name'],
                        'last_name' => $e['last_name'],
                        'email' => $e['email'],
                        'phone' => $e['phone'],
                        'job_title' => $e['job_title'],
                        'join_date' => now()->subMonths(6)->toDateString(),
                        'status' => 'active',
                    ]
                );
            });

            $employeeUsers = collect([
                ['email' => 'employee1+' . $tenant->code . '@example.com', 'name' => 'Employee One', 'employee_code' => 'EMP-002'],
                ['email' => 'employee2+' . $tenant->code . '@example.com', 'name' => 'Employee Two', 'employee_code' => 'EMP-003'],
            ])->map(function ($u) use ($tenant) {
                return User::query()->firstOrCreate(
                    ['email' => $u['email']],
                    [
                        'tenant_id' => $tenant->id,
                        'name' => $u['name'],
                        'password' => Hash::make('password'),
                        'locale' => $tenant->default_locale ?? 'en',
                        'timezone' => $tenant->timezone ?? 'UTC',
                    ]
                );
            });

            setPermissionsTeamId($tenant->id);
            $employeeRole = Role::query()->where('name', $tenant->code . ':Employee')->first();
            foreach ($employeeUsers as $idx => $user) {
                $user->syncRoles([$employeeRole]);

                $employee = $employees->firstWhere('employee_code', $idx === 0 ? 'EMP-002' : 'EMP-003');
                if ($employee) {
                    $employee->update(['user_id' => $user->id]);
                }
            }

            $leaveTypes = collect([
                ['code' => 'CL', 'name' => 'Casual Leave', 'is_paid' => true, 'max_days_per_year' => 12],
                ['code' => 'SL', 'name' => 'Sick Leave', 'is_paid' => true, 'max_days_per_year' => 10],
                ['code' => 'UL', 'name' => 'Unpaid Leave', 'is_paid' => false, 'max_days_per_year' => null],
            ])->map(fn ($lt) => LeaveType::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $lt['code']],
                [
                    'name' => $lt['name'],
                    'description' => null,
                    'is_paid' => $lt['is_paid'],
                    'max_days_per_year' => $lt['max_days_per_year'],
                    'is_active' => true,
                ]
            ));

            foreach (range(1, 6) as $dayOffset) {
                $employee = $employees[($dayOffset - 1) % $employees->count()];
                AttendanceRecord::query()->withoutGlobalScopes()->firstOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'employee_id' => $employee->id,
                        'work_date' => now()->subDays($dayOffset)->toDateString(),
                    ],
                    [
                        'check_in_at' => '09:30:00',
                        'check_out_at' => '18:30:00',
                        'hours_worked' => 8.50,
                        'status' => 'present',
                        'notes' => null,
                    ]
                );
            }

            $leaveEmployee = $employees->first();
            $leaveType = $leaveTypes->first();
            LeaveRequest::query()->withoutGlobalScopes()->firstOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'employee_id' => $leaveEmployee->id,
                    'leave_type_id' => $leaveType->id,
                    'start_date' => now()->addDays(3)->toDateString(),
                    'end_date' => now()->addDays(4)->toDateString(),
                ],
                [
                    'approved_by_user_id' => $adminUser?->id,
                    'days' => 2,
                    'status' => 'approved',
                    'reason' => 'Personal work',
                    'approved_at' => now(),
                ]
            );

            $payrollStructure = PayrollStructure::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'code' => 'DEFAULT'],
                [
                    'name' => 'Default Payroll',
                    'description' => null,
                    'currency_code' => $currencyCode,
                    'is_active' => true,
                    'meta' => [],
                ]
            );

            $payrollRun = PayrollRun::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'run_code' => 'RUN-' . now()->format('Ym')],
                [
                    'payroll_structure_id' => $payrollStructure->id,
                    'period_start' => now()->startOfMonth()->toDateString(),
                    'period_end' => now()->endOfMonth()->toDateString(),
                    'run_date' => now()->toDateString(),
                    'currency_code' => $currencyCode,
                    'gross_total' => 0,
                    'deductions_total' => 0,
                    'net_total' => 0,
                    'status' => 'draft',
                    'meta' => [],
                ]
            );

            $grossTotal = 0;
            $deductionsTotal = 0;

            foreach ($employees as $idx => $employee) {
                $gross = 50000 + ($idx * 2500);
                $deductions = round($gross * 0.05, 2);
                $net = $gross - $deductions;

                $grossTotal += $gross;
                $deductionsTotal += $deductions;

                $payrollRun->items()->firstOrCreate(
                    ['employee_id' => $employee->id],
                    [
                        'gross' => $gross,
                        'deductions' => $deductions,
                        'net' => $net,
                        'meta' => [],
                    ]
                );
            }

            $payrollRun->update([
                'gross_total' => round($grossTotal, 2),
                'deductions_total' => round($deductionsTotal, 2),
                'net_total' => round($grossTotal - $deductionsTotal, 2),
            ]);

            $customers = collect([
                ['name' => 'Acme Trading', 'email' => 'billing+' . $tenant->code . '@acme.test', 'phone' => '8000000001'],
                ['name' => 'Blue Ocean LLC', 'email' => 'billing+' . $tenant->code . '@blueocean.test', 'phone' => '8000000002'],
                ['name' => 'Sunrise Retail', 'email' => 'billing+' . $tenant->code . '@sunrise.test', 'phone' => '8000000003'],
                ['name' => 'NextGen Services', 'email' => 'billing+' . $tenant->code . '@nextgen.test', 'phone' => '8000000004'],
                ['name' => 'Metro Supplies', 'email' => 'billing+' . $tenant->code . '@metro.test', 'phone' => '8000000005'],
            ])->map(fn ($c) => Customer::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $c['name']],
                [
                    'email' => $c['email'],
                    'phone' => $c['phone'],
                    'billing_address' => 'Sample address',
                    'tax_number' => null,
                ]
            ));

            $taxCode = TaxCode::query()->withoutGlobalScopes()->where('tenant_id', $tenant->id)->where('is_active', true)->orderBy('rate')->first();

            foreach (range(1, 3) as $i) {
                $customer = $customers[($i - 1) % $customers->count()];
                $invoiceDate = now()->subDays(10 - $i)->toDateString();
                $dueDate = now()->addDays(15)->toDateString();

                $invoice = Invoice::query()->withoutGlobalScopes()->firstOrCreate(
                    ['tenant_id' => $tenant->id, 'invoice_number' => $tenant->code . '-INV-' . now()->format('ym') . '-' . $i],
                    [
                        'customer_id' => $customer->id,
                        'invoice_date' => $invoiceDate,
                        'due_date' => $dueDate,
                        'currency_code' => $currencyCode,
                        'fx_rate' => 1,
                        'subtotal' => 0,
                        'tax_total' => 0,
                        'grand_total' => 0,
                        'status' => 'issued',
                    ]
                );

                $lines = [
                    ['description' => $products[0]->name, 'qty' => 2, 'unit_price' => (float) $products[0]->sale_price],
                    ['description' => $products[3]->name, 'qty' => 5, 'unit_price' => (float) $products[3]->sale_price],
                ];

                $subtotal = 0;
                $taxTotal = 0;

                foreach ($lines as $line) {
                    $lineSubtotal = round(((float) $line['qty']) * ((float) $line['unit_price']), 2);
                    $rate = $taxCode ? (float) $taxCode->rate : 0;
                    $lineTax = round($lineSubtotal * ($rate / 100), 2);
                    $lineTotal = $lineSubtotal + $lineTax;

                    $subtotal += $lineSubtotal;
                    $taxTotal += $lineTax;

                    $invoice->lines()->firstOrCreate(
                        ['description' => $line['description']],
                        [
                            'qty' => $line['qty'],
                            'unit_price' => $line['unit_price'],
                            'tax_code_id' => $taxCode?->id,
                            'line_subtotal' => $lineSubtotal,
                            'line_tax' => $lineTax,
                            'line_total' => $lineTotal,
                        ]
                    );
                }

                $invoice->update([
                    'subtotal' => round($subtotal, 2),
                    'tax_total' => round($taxTotal, 2),
                    'grand_total' => round($subtotal + $taxTotal, 2),
                ]);
            }

            $vendors = collect([
                [
                    'code' => 'SUP-001',
                    'name' => 'Metro Stationery',
                    'email' => 'accounts+' . $tenant->code . '@metrostationery.test',
                    'phone' => '7000000001',
                    'billing_address' => 'Sample vendor address',
                    'tax_number' => $tenant->code === 'india' ? '27AAAAA0000A1Z5' : 'TRN-0000000000',
                    'is_active' => true,
                ],
                [
                    'code' => 'SUP-002',
                    'name' => 'Tech Distributors',
                    'email' => 'billing+' . $tenant->code . '@techdistributors.test',
                    'phone' => '7000000002',
                    'billing_address' => 'Sample vendor address',
                    'tax_number' => null,
                    'is_active' => true,
                ],
                [
                    'code' => 'SUP-003',
                    'name' => 'Office Furnishings Co.',
                    'email' => 'billing+' . $tenant->code . '@officefurnishings.test',
                    'phone' => '7000000003',
                    'billing_address' => 'Sample vendor address',
                    'tax_number' => null,
                    'is_active' => true,
                ],
            ])->map(fn ($v) => Vendor::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $v['code']],
                [
                    'name' => $v['name'],
                    'email' => $v['email'],
                    'phone' => $v['phone'],
                    'billing_address' => $v['billing_address'],
                    'tax_number' => $v['tax_number'],
                    'is_active' => $v['is_active'],
                    'meta' => [],
                ]
            ));

            $purchaseTaxCode = TaxCode::query()->withoutGlobalScopes()
                ->where('tenant_id', $tenant->id)
                ->where('is_active', true)
                ->orderBy('rate')
                ->first();

            foreach (range(1, 3) as $i) {
                $vendor = $vendors[($i - 1) % $vendors->count()];
                $billNumber = $tenant->code . '-BILL-' . now()->format('ym') . '-' . $i;
                $invoiceDate = now()->subDays(14 - $i)->toDateString();
                $dueDate = now()->addDays(10)->toDateString();

                $bill = PurchaseInvoice::query()->withoutGlobalScopes()->firstOrCreate(
                    ['tenant_id' => $tenant->id, 'invoice_number' => $billNumber],
                    [
                        'vendor_id' => $vendor->id,
                        'invoice_date' => $invoiceDate,
                        'due_date' => $dueDate,
                        'currency_code' => $currencyCode,
                        'fx_rate' => 1,
                        'subtotal' => 0,
                        'tax_total' => 0,
                        'grand_total' => 0,
                        'status' => 'issued',
                    ]
                );

                $lines = [
                    ['description' => 'Supplies - ' . ($products[4]->name ?? 'Keyboard'), 'qty' => 3, 'unit_price' => (float) ($products[4]->cost_price ?? 0)],
                    ['description' => 'Supplies - ' . ($products[3]->name ?? 'Mouse'), 'qty' => 5, 'unit_price' => (float) ($products[3]->cost_price ?? 0)],
                ];

                $subtotal = 0;
                $taxTotal = 0;

                foreach ($lines as $line) {
                    $lineSubtotal = round(((float) $line['qty']) * ((float) $line['unit_price']), 2);
                    $rate = $purchaseTaxCode ? (float) $purchaseTaxCode->rate : 0;
                    $lineTax = round($lineSubtotal * ($rate / 100), 2);
                    $lineTotal = $lineSubtotal + $lineTax;

                    $subtotal += $lineSubtotal;
                    $taxTotal += $lineTax;

                    $bill->lines()->firstOrCreate(
                        ['description' => $line['description']],
                        [
                            'qty' => $line['qty'],
                            'unit_price' => $line['unit_price'],
                            'tax_code_id' => $purchaseTaxCode?->id,
                            'line_subtotal' => $lineSubtotal,
                            'line_tax' => $lineTax,
                            'line_total' => $lineTotal,
                        ]
                    );
                }

                $bill->update([
                    'subtotal' => round($subtotal, 2),
                    'tax_total' => round($taxTotal, 2),
                    'grand_total' => round($subtotal + $taxTotal, 2),
                ]);
            }

            $projectCustomer = $customers->first();
            $projectCurrency = $currencyCode;

            $project = Project::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'code' => 'PRJ-001'],
                [
                    'customer_id' => $projectCustomer?->id,
                    'name' => 'Website Revamp',
                    'description' => 'Revamp customer website with new design and performance improvements.',
                    'start_date' => now()->subDays(14)->toDateString(),
                    'end_date' => now()->addDays(30)->toDateString(),
                    'status' => 'active',
                    'currency_code' => $projectCurrency,
                    'budget_amount' => 250000,
                    'cost_amount' => 0,
                    'meta' => [],
                ]
            );

            $task1 = ProjectTask::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'project_id' => $project->id, 'title' => 'Requirements & Scope'],
                [
                    'assigned_employee_id' => $employees->first()?->id,
                    'description' => null,
                    'priority' => 'high',
                    'status' => 'done',
                    'start_date' => now()->subDays(14)->toDateString(),
                    'due_date' => now()->subDays(7)->toDateString(),
                    'completed_at' => now()->subDays(7),
                    'estimated_hours' => 12,
                    'actual_hours' => 10,
                    'sort_order' => 1,
                ]
            );

            $task2 = ProjectTask::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'project_id' => $project->id, 'title' => 'UI Design'],
                [
                    'assigned_employee_id' => $employees->get(1)?->id,
                    'description' => null,
                    'priority' => 'medium',
                    'status' => 'in_progress',
                    'start_date' => now()->subDays(6)->toDateString(),
                    'due_date' => now()->addDays(10)->toDateString(),
                    'completed_at' => null,
                    'estimated_hours' => 24,
                    'actual_hours' => 8,
                    'sort_order' => 2,
                ]
            );

            ProjectMilestone::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'project_id' => $project->id, 'title' => 'Design Sign-off'],
                [
                    'due_date' => now()->addDays(12)->toDateString(),
                    'status' => 'pending',
                    'sort_order' => 1,
                ]
            );

            ProjectMilestone::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'project_id' => $project->id, 'title' => 'Go Live'],
                [
                    'due_date' => now()->addDays(30)->toDateString(),
                    'status' => 'pending',
                    'sort_order' => 2,
                ]
            );

            $logs = [
                ['employee' => $employees->first(), 'task' => $task1, 'days_ago' => 10, 'hours' => 3.5, 'billable' => true],
                ['employee' => $employees->first(), 'task' => $task1, 'days_ago' => 9, 'hours' => 6.5, 'billable' => true],
                ['employee' => $employees->get(1), 'task' => $task2, 'days_ago' => 2, 'hours' => 4.0, 'billable' => true],
                ['employee' => $employees->get(1), 'task' => $task2, 'days_ago' => 1, 'hours' => 4.0, 'billable' => true],
            ];

            $billRate = $projectCurrency === 'AED' ? 150 : 2500;

            foreach ($logs as $log) {
                if (!$log['employee']) {
                    continue;
                }

                ProjectTimeLog::query()->withoutGlobalScopes()->firstOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'project_id' => $project->id,
                        'employee_id' => $log['employee']->id,
                        'task_id' => $log['task']?->id,
                        'work_date' => now()->subDays($log['days_ago'])->toDateString(),
                    ],
                    [
                        'hours' => $log['hours'],
                        'is_billable' => $log['billable'],
                        'bill_rate' => $log['billable'] ? $billRate : null,
                        'notes' => null,
                    ]
                );
            }

            $totalCost = ProjectTimeLog::query()->withoutGlobalScopes()
                ->where('tenant_id', $tenant->id)
                ->where('project_id', $project->id)
                ->sum('hours') * ($billRate * 0.4);

            $project->update([
                'cost_amount' => round((float) $totalCost, 2),
            ]);

            $project2Customer = $customers->get(1) ?? $customers->first();
            $project2 = Project::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'code' => 'PRJ-002'],
                [
                    'customer_id' => $project2Customer?->id,
                    'name' => 'Mobile App Phase 1',
                    'description' => 'Build MVP mobile app: auth, profile, and basic reporting.',
                    'start_date' => now()->subDays(21)->toDateString(),
                    'end_date' => now()->addDays(45)->toDateString(),
                    'status' => 'active',
                    'currency_code' => $projectCurrency,
                    'budget_amount' => 600000,
                    'cost_amount' => 0,
                    'meta' => [],
                ]
            );

            $p2Tasks = collect([
                ['title' => 'Project kickoff', 'priority' => 'high', 'status' => 'done', 'assignee' => $employees->first(), 'start' => 21, 'due' => 18, 'est' => 4, 'act' => 3.5],
                ['title' => 'API design', 'priority' => 'high', 'status' => 'done', 'assignee' => $employees->get(2), 'start' => 18, 'due' => 14, 'est' => 10, 'act' => 9],
                ['title' => 'Mobile UI screens', 'priority' => 'medium', 'status' => 'in_progress', 'assignee' => $employees->get(1), 'start' => 10, 'due' => -5, 'est' => 28, 'act' => 12],
                ['title' => 'Authentication flow', 'priority' => 'high', 'status' => 'in_progress', 'assignee' => $employees->first(), 'start' => 7, 'due' => -2, 'est' => 16, 'act' => 6],
                ['title' => 'QA & bug fixing', 'priority' => 'medium', 'status' => 'todo', 'assignee' => $employees->get(3), 'start' => -1, 'due' => -10, 'est' => 20, 'act' => 0],
            ])->map(function ($t, $idx) use ($tenant, $project2) {
                return ProjectTask::query()->withoutGlobalScopes()->firstOrCreate(
                    ['tenant_id' => $tenant->id, 'project_id' => $project2->id, 'title' => $t['title']],
                    [
                        'assigned_employee_id' => $t['assignee']?->id,
                        'description' => null,
                        'priority' => $t['priority'],
                        'status' => $t['status'],
                        'start_date' => now()->subDays((int) $t['start'])->toDateString(),
                        'due_date' => now()->addDays((int) (-1 * (int) $t['due']))->toDateString(),
                        'completed_at' => $t['status'] === 'done' ? now()->subDays(14) : null,
                        'estimated_hours' => $t['est'],
                        'actual_hours' => $t['act'],
                        'sort_order' => $idx + 1,
                    ]
                );
            });

            ProjectMilestone::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'project_id' => $project2->id, 'title' => 'MVP Scope Freeze'],
                [
                    'due_date' => now()->subDays(14)->toDateString(),
                    'status' => 'achieved',
                    'sort_order' => 1,
                ]
            );

            ProjectMilestone::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'project_id' => $project2->id, 'title' => 'Beta Release'],
                [
                    'due_date' => now()->addDays(20)->toDateString(),
                    'status' => 'pending',
                    'sort_order' => 2,
                ]
            );

            ProjectMilestone::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenant->id, 'project_id' => $project2->id, 'title' => 'Production Release'],
                [
                    'due_date' => now()->addDays(45)->toDateString(),
                    'status' => 'pending',
                    'sort_order' => 3,
                ]
            );

            $p2BillRate = $projectCurrency === 'AED' ? 180 : 3000;

            $p2Logs = [
                ['employee' => $employees->first(), 'task' => $p2Tasks->first(), 'days_ago' => 19, 'hours' => 2.0, 'billable' => true],
                ['employee' => $employees->get(2), 'task' => $p2Tasks->get(1), 'days_ago' => 16, 'hours' => 5.0, 'billable' => true],
                ['employee' => $employees->get(1), 'task' => $p2Tasks->get(2), 'days_ago' => 3, 'hours' => 4.0, 'billable' => true],
                ['employee' => $employees->get(1), 'task' => $p2Tasks->get(2), 'days_ago' => 2, 'hours' => 4.0, 'billable' => true],
                ['employee' => $employees->first(), 'task' => $p2Tasks->get(3), 'days_ago' => 2, 'hours' => 2.5, 'billable' => true],
                ['employee' => $employees->get(3), 'task' => null, 'days_ago' => 1, 'hours' => 1.5, 'billable' => false],
            ];

            foreach ($p2Logs as $log) {
                if (!$log['employee']) {
                    continue;
                }

                ProjectTimeLog::query()->withoutGlobalScopes()->firstOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'project_id' => $project2->id,
                        'employee_id' => $log['employee']->id,
                        'task_id' => $log['task']?->id,
                        'work_date' => now()->subDays($log['days_ago'])->toDateString(),
                    ],
                    [
                        'hours' => $log['hours'],
                        'is_billable' => $log['billable'],
                        'bill_rate' => $log['billable'] ? $p2BillRate : null,
                        'notes' => $log['billable'] ? null : 'Internal sync / non-billable',
                    ]
                );
            }

            $project2Cost = ProjectTimeLog::query()->withoutGlobalScopes()
                ->where('tenant_id', $tenant->id)
                ->where('project_id', $project2->id)
                ->sum('hours') * ($p2BillRate * 0.4);

            $project2->update([
                'cost_amount' => round((float) $project2Cost, 2),
            ]);

            $warehouses->count();
        };

        $seedTenantData($india, 'INR', 'india.admin@example.com');
        $seedTenantData($uae, 'AED', 'uae.admin@example.com');
    }
}
