<?php

namespace App\Http\Controllers\crm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class TenantController extends Controller
{

    public function index(){
        return view('content.crm.tenant-registration');
    }
    public function tenantList()
{
    $tenants = Tenant::with('statusInfo')->paginate(10);

    Log::channel('custom_channel')->info('Tenant Data:', ['structure' => $tenants]);

    return view('content.authentications.tenant-list', compact('tenants'));
}

    public function createTenant(Request $request)
{
    // Validate incoming request data
    $request->validate([
        'tenant_name' => 'required|string|unique:tenants,name',
        'tenant_url' => 'required|string|unique:tenants,url',
        'database_name' => 'required|string',
        'database_host' => 'required|string',
        'database_username' => 'required|string',
        //'database_password' => 'required|string',
    ]);

    try {
        // Start the transaction
        DB::beginTransaction();

        // Create new tenant entry in the tenants table
        $tenant = Tenant::create([
            'name' => $request->tenant_name,
            'url' => $request->tenant_url,
            'database_name' => $request->database_name,
            'database_host' => $request->database_host,
            'database_username' => $request->database_username,
            'database_password' => $request->database_password,
            'company' => $request->company,
            'email' => $request->email,
            'phone_no' => $request->phone,
            'status' => 1
        ]);

        // Create tenant database
        DB::statement("CREATE DATABASE {$tenant->database_name}");

        // Duplicate the main database structure to the new tenant database
        $this->duplicateDatabase($tenant);

        // Insert a default user into the tenant's user table
        $this->insertDefaultUser($tenant);

        // Create a tenant-specific .env file
        $this->createTenantEnv($tenant);

        // Commit the transaction after successful operations
        DB::connection('mysql')->reconnect();
        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Tenant created successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}


    private function createTenantEnv($tenant)
{
    // Path to the primary .env file
    $primaryEnvPath = base_path('.env');
    
    // Read the content of the primary .env file
    $envContent = File::get($primaryEnvPath);
    
    // Replace tenant-specific values
    $envContent = str_replace(
        [
            'APP_NAME=' . env('APP_NAME'),
            'APP_URL=' . env('APP_URL'),
            'DB_HOST=' . env('DB_HOST'),
            'DB_DATABASE=' . env('DB_DATABASE'),
            'DB_USERNAME=' . env('DB_USERNAME'),
            'DB_PASSWORD=' . env('DB_PASSWORD')
        ],
        [
            'APP_NAME=' . $tenant->name,
            'APP_URL=' . $tenant->url,
            'DB_HOST=' . $tenant->database_host,
            'DB_DATABASE=' . $tenant->database_name,
            'DB_USERNAME=' . $tenant->database_username,
            'DB_PASSWORD=' . $tenant->database_password
        ],
        $envContent
    );

    // Create a .env file specific to the tenant
    File::put(base_path(".env.{$tenant->name}"), $envContent);
}

    private function duplicateDatabase($tenant)
    {
        // Set the tenant database connection
        $this->setTenantConnection($tenant);

        // Get the table names from the main database
        $tables = DB::connection('mysql')->getDoctrineSchemaManager()->listTableNames();
        
        // Loop through each table and create it in the tenant database
        foreach ($tables as $table) {
            if ($table !== 'migrations') {
                DB::statement("CREATE TABLE {$tenant->database_name}.{$table} LIKE {$table}");
            }
        }
    }

    private function insertDefaultUser($tenant)
    {
        // Set the tenant database connection
        $this->setTenantConnection($tenant);

        // Insert the default user into the tenant's users table
        DB::connection('tenant')->table('users')->insert([
            'name' => $tenant->name,
            'email' => $tenant->email,
            'password' => bcrypt('Admin@321'),
        ]);

    }

    
    private function setTenantConnection($tenant)
    {
        // Dynamically configure the tenant's database connection
        config([
            'database.connections.tenant' => [
                'driver'    => 'mysql',
                'host'      => $tenant->database_host,
                'database'  => $tenant->database_name,
                'username'  => $tenant->database_username,
                'password'  => $tenant->database_password,
                'charset'   => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix'    => '',
                'strict'    => true,
                'engine'    => null,
            ],
        ]);

        // Reconnect to the tenant's database
        DB::purge('tenant');
        DB::reconnect('tenant');
    }
}
