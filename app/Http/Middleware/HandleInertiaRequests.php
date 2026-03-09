<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\Tenant;
use Illuminate\Support\Facades\Storage;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $tenant = $user?->tenant_id ? Tenant::query()->find($user->tenant_id) : null;

        $isEmployee = false;
        if ($user) {
            $isEmployee = $user->roles()->where('name', 'like', '%:Employee')->exists();
        }

        $locale = $user?->locale
            ?? $tenant?->default_locale
            ?? config('app.locale');

        $rtl = $locale === 'ar';

        $logoPath = $tenant?->settings['logo_path'] ?? null;
        $logoUrl = $logoPath ? Storage::disk('public')->url($logoPath) : null;

        $tenantSettings = $tenant ? [
            'timezone' => $tenant->timezone,
            'currency_code' => $tenant->default_currency_code,
            'date_format' => $tenant->settings['date_format'] ?? 'd-m-Y',
            'logo_url' => $logoUrl,
        ] : null;

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
                'is_employee' => $isEmployee,
                'csrf_token' => csrf_token(),
            ],
            'tenant' => $tenant,
            'tenantSettings' => $tenantSettings,
            'locale' => $locale,
            'rtl' => $rtl,
            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ];
    }
}
