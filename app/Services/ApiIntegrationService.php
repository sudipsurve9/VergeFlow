<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\Client;

class ApiIntegrationService
{
    public static function forType(string $type, ?int $clientId = null): ?ApiIntegration
    {
        $clientId = $clientId ?? TenantContext::clientId();

        if ($clientId) {
            $scoped = ApiIntegration::query()
                ->where('type', $type)
                ->where('client_id', $clientId)
                ->latest()
                ->first();

            if ($scoped) {
                return $scoped;
            }
        }

        return ApiIntegration::query()
            ->where('type', $type)
            ->whereNull('client_id')
            ->latest()
            ->first()
            ?? ApiIntegration::query()->where('type', $type)->latest()->first();
    }

    public static function stripeSecret(?int $clientId = null): ?string
    {
        $integration = self::forType('stripe', $clientId);

        return $integration?->password
            ?: data_get($integration?->meta, 'secret')
            ?: config('services.stripe.secret');
    }

    public static function stripePublishableKey(?int $clientId = null): ?string
    {
        $integration = self::forType('stripe', $clientId);

        return data_get($integration?->meta, 'publishable_key')
            ?: data_get($integration?->meta, 'key')
            ?: config('services.stripe.key');
    }

    public static function shiprocketSettings(?int $clientId = null): array
    {
        $integration = self::forType('shiprocket', $clientId);
        $client = $clientId ? Client::on('main')->find($clientId) : TenantContext::client();
        $settings = $client?->settings ?? [];

        return [
            'email' => $integration?->email ?: config('services.shiprocket.email'),
            'password' => $integration?->password ?: config('services.shiprocket.password'),
            'login_url' => data_get($integration?->meta, 'login_url', config('services.shiprocket.login_url', 'https://apiv2.shiprocket.in/v1/external/auth/login')),
            'tracking_url' => data_get($integration?->meta, 'tracking_url', config('services.shiprocket.tracking_url', 'https://apiv2.shiprocket.in/v1/external/courier/track/awb/{awb}')),
            'pickup_location' => data_get($integration?->meta, 'pickup_location', data_get($settings, 'shiprocket.pickup_location', 'Primary')),
            'pickup_pincode' => data_get($integration?->meta, 'pickup_pincode', data_get($settings, 'shiprocket.pickup_pincode', '110001')),
            'length' => (float) data_get($integration?->meta, 'length', data_get($settings, 'shiprocket.length', 10)),
            'breadth' => (float) data_get($integration?->meta, 'breadth', data_get($settings, 'shiprocket.breadth', 10)),
            'height' => (float) data_get($integration?->meta, 'height', data_get($settings, 'shiprocket.height', 10)),
            'weight' => (float) data_get($integration?->meta, 'weight', data_get($settings, 'shiprocket.weight', 1)),
        ];
    }
}
