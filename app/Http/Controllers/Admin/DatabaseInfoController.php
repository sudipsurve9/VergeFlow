<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use App\Models\Client;

class DatabaseInfoController extends Controller
{
    /**
     * Show current database connection information
     */
    public function show()
    {
        $user = Auth::user();
        $info = [];

        // Current default connection
        $defaultConnection = Config::get('database.default');
        $info['default_connection'] = $defaultConnection;

        // Connection config
        $connectionConfig = Config::get("database.connections.{$defaultConnection}");
        if ($connectionConfig) {
            $info['connection'] = [
                'host' => $connectionConfig['host'],
                'port' => $connectionConfig['port'],
                'database' => $connectionConfig['database'],
                'username' => $connectionConfig['username'],
            ];

            // Try to get actual database name
            try {
                $actualDb = DB::connection($defaultConnection)->getDatabaseName();
                $info['actual_database'] = $actualDb;
                $info['connection_status'] = 'connected';
            } catch (\Exception $e) {
                $info['connection_status'] = 'failed';
                $info['error'] = $e->getMessage();
            }
        }

        // User info
        if ($user) {
            $info['user'] = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'client_id' => $user->client_id,
            ];

            if ($user->client_id) {
                $client = Client::on('main')->find($user->client_id);
                if ($client) {
                    $info['client'] = [
                        'id' => $client->id,
                        'name' => $client->name,
                        'database_name' => $client->database_name,
                    ];
                }
            }
        }

        // Session info
        $info['session'] = [
            'current_client_id' => session('current_client_id'),
            'client_id' => session('client_id'),
        ];

        // All client connections
        $allConnections = Config::get('database.connections', []);
        $clientConnections = [];
        foreach ($allConnections as $connName => $connConfig) {
            if (strpos($connName, 'client_') === 0) {
                $clientConnections[$connName] = [
                    'database' => $connConfig['database'] ?? 'N/A',
                    'host' => $connConfig['host'] ?? 'N/A',
                    'is_active' => ($connName === $defaultConnection),
                ];
            }
        }
        $info['client_connections'] = $clientConnections;

        return view('admin.database_info', compact('info'));
    }
}

