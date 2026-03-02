<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class TenantSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.tenant_settings.manage');
    }

    public function edit(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->tenant_id, 403);

        $tenant = Tenant::query()->findOrFail($user->tenant_id);

        return Inertia::render('Admin/TenantSettings/Edit', [
            'tenant' => $tenant,
            'settings' => [
                'logo_path' => $tenant->settings['logo_path'] ?? null,
                'date_format' => $tenant->settings['date_format'] ?? 'd-m-Y',
            ],
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->tenant_id, 403);

        $tenant = Tenant::query()->findOrFail($user->tenant_id);

        $data = $request->validate([
            'timezone' => ['required', 'string', 'max:100'],
            'default_currency_code' => ['required', 'string', Rule::in(['INR', 'AED'])],
            'date_format' => ['required', 'string', Rule::in(['d-m-Y', 'Y-m-d', 'd/m/Y', 'm/d/Y'])],
            'logo' => ['nullable', 'file', 'image', 'max:2048'],
        ]);

        $settings = $tenant->settings ?? [];
        $settings['date_format'] = $data['date_format'];

        if ($request->hasFile('logo')) {
            if (!empty($settings['logo_path'])) {
                Storage::disk('public')->delete($settings['logo_path']);
            }

            $path = $request->file('logo')->storePublicly('tenant-logos', 'public');
            $settings['logo_path'] = $path;
        }

        $tenant->update([
            'timezone' => $data['timezone'],
            'default_currency_code' => $data['default_currency_code'],
            'settings' => $settings,
        ]);

        return redirect()->route('admin.tenant-settings.edit');
    }
}
