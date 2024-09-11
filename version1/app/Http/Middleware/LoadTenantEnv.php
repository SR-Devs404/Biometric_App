<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;
use Illuminate\Support\Facades\Log;



class LoadTenantEnv
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $host = $request->getHost(); // or use $request->url() if needed
        $tenant = Tenant::where('url', $host)->first();

        if ($tenant) {
            // Load the tenant-specific .env file
            $this->loadTenantEnv($tenant->name);
        }

        return $next($request);
    }

    private function loadTenantEnv($tenantName)
{
    $tenantEnvPath = base_path(".env.{$tenantName}");

    if (file_exists($tenantEnvPath)) {
        Log::info("Loading tenant .env file: {$tenantEnvPath}");
        $dotenv = \Dotenv\Dotenv::createImmutable(base_path(), ".env.{$tenantName}");
        $dotenv->load();
    } else {
        Log::info("Tenant .env file not found: {$tenantEnvPath}");
    }
}

}
