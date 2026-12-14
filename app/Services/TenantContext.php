<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class TenantContext
{
    public static function clientId(): ?int
    {
        $request = request();

        if ($request && $request->filled('client_id') && Auth::check() && Auth::user()->isSuperAdmin()) {
            $id = (int) $request->query('client_id', $request->input('client_id'));
            if ($id > 0 && Client::on('main')->where('id', $id)->exists()) {
                session(['current_client_id' => $id, 'client_id' => $id]);
                return $id;
            }
        }

        $user = Auth::user();
        if ($user && $user->client_id) {
            return (int) $user->client_id;
        }

        foreach (['current_client_id', 'client_id'] as $key) {
            $value = session($key);
            if (!empty($value)) {
                return (int) $value;
            }
        }

        $defaultId = env('DEFAULT_CLIENT_ID');
        if (!empty($defaultId)) {
            return (int) $defaultId;
        }

        return null;
    }

    public static function remember(?int $clientId): void
    {
        if (!$clientId) {
            return;
        }

        session([
            'current_client_id' => $clientId,
            'client_id' => $clientId,
        ]);
    }

    public static function connectionName(?int $clientId = null): string
    {
        $clientId = $clientId ?? self::clientId();
        if (!$clientId) {
            throw new RuntimeException('No tenant client resolved.');
        }

        $service = app(MultiTenantService::class);
        $service->setClientDatabaseConnection($clientId);
        $connection = $service->getClientConnection($clientId);

        config(['database.default' => $connection]);
        app()->instance('tenant.connection', $connection);

        return $connection;
    }

    public static function client(?int $clientId = null): ?Client
    {
        $clientId = $clientId ?? self::clientId();
        if (!$clientId) {
            return null;
        }

        return Client::on('main')->find($clientId);
    }
}
