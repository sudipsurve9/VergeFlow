<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\MultiTenantService;
use App\Services\TenantContext;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class TenantMiddleware
{
    protected $multiTenantService;

    public function __construct(MultiTenantService $multiTenantService)
    {
        $this->multiTenantService = $multiTenantService;
    }

    public function handle(Request $request, Closure $next)
    {
        $this->setDatabaseContext($request);

        return $next($request);
    }

    private function setDatabaseContext(Request $request): void
    {
        if ($this->isSuperAdminRoute($request) || $this->isAdminRoute($request)) {
            $this->multiTenantService->switchToMainDatabase();
            return;
        }

        $clientId = $this->determineClientId($request);

        if ($clientId) {
            TenantContext::remember($clientId);
            $this->multiTenantService->switchToClientDatabase($clientId);
            return;
        }

        if ($this->isPlatformRoute($request)) {
            $this->multiTenantService->switchToMainDatabase();
            return;
        }

        abort(404, 'Store not found.');
    }

    private function isSuperAdminRoute(Request $request): bool
    {
        return $request->is('super-admin*') ||
               $request->is('api/super-admin*');
    }

    private function isAdminRoute(Request $request): bool
    {
        return $request->is('admin*') ||
               $request->is('api/admin*');
    }

    private function isPlatformRoute(Request $request): bool
    {
        return $request->is('/')
            || $request->is('home')
            || $request->is('health')
            || $request->is('health/*')
            || $request->is('login')
            || $request->is('logout')
            || $request->is('register')
            || $request->is('forgot-password')
            || $request->is('reset-password*')
            || $request->is('stripe/webhook');
    }

    private function determineClientId(Request $request): ?int
    {
        if (Auth::check() && Auth::user()->client_id) {
            return (int) Auth::user()->client_id;
        }

        $subdomain = $this->getSubdomain($request);
        if ($subdomain && $subdomain !== 'www') {
            $client = Client::on('main')->where('subdomain', $subdomain)->first();
            if ($client) {
                return $client->id;
            }
        }

        $domain = $request->getHost();
        $client = Client::on('main')->where('domain', $domain)->first();
        if ($client) {
            return $client->id;
        }

        foreach (['current_client_id', 'client_id'] as $key) {
            $sessionId = session($key);
            if (!empty($sessionId)) {
                return (int) $sessionId;
            }
        }

        $defaultId = env('DEFAULT_CLIENT_ID');
        if (!empty($defaultId)) {
            return (int) $defaultId;
        }

        return null;
    }

    private function getSubdomain(Request $request): ?string
    {
        $host = $request->getHost();
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return null;
        }
        $parts = explode('.', $host);

        if (count($parts) >= 3) {
            return $parts[0];
        }

        return null;
    }
}
