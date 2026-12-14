<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Services\MultiTenantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DatabaseExplorerController extends Controller
{
    public function __construct(protected MultiTenantService $tenants)
    {
        $this->middleware(['auth', 'super_admin']);
    }

    public function index()
    {
        $databases = $this->databases();

        return view('super_admin.database.index', compact('databases'));
    }

    public function tables(Request $request)
    {
        $key = $this->databaseKey($request);
        $meta = $this->databaseMeta($key);
        $connection = $this->connectionFor($key);

        $tables = collect(DB::connection($connection)->select('SHOW TABLE STATUS'))
            ->map(function ($row) {
                return [
                    'name' => $row->Name,
                    'rows' => $row->Rows,
                    'engine' => $row->Engine,
                    'data_length' => $row->Data_length,
                    'collation' => $row->Collation,
                    'comment' => $row->Comment,
                ];
            });

        return view('super_admin.database.tables', compact('tables', 'meta', 'key'));
    }

    public function browse(Request $request, string $table)
    {
        $table = $this->safeName($table);
        $key = $this->databaseKey($request);
        $meta = $this->databaseMeta($key);
        $connection = $this->connectionFor($key);
        $search = trim((string) $request->query('q', ''));
        $perPage = 50;

        if (!Schema::connection($connection)->hasTable($table)) {
            abort(404, 'Table not found.');
        }

        $columns = Schema::connection($connection)->getColumnListing($table);
        $query = DB::connection($connection)->table($table);

        if ($search !== '') {
            $query->where(function ($builder) use ($columns, $search) {
                foreach (array_slice($columns, 0, 12) as $index => $column) {
                    $method = $index === 0 ? 'where' : 'orWhere';
                    $builder->{$method}($column, 'like', '%'.$search.'%');
                }
            });
        }

        try {
            $rows = $query->paginate($perPage)->withQueryString();
        } catch (\Throwable $e) {
            $rows = DB::connection($connection)->table($table)->paginate($perPage)->withQueryString();
            session()->flash('error', 'Search could not run on this table. Showing all rows.');
        }

        $columns = $rows->count() ? array_keys((array) $rows->first()) : $columns;

        return view('super_admin.database.browse', compact('table', 'rows', 'columns', 'meta', 'key', 'search'));
    }

    public function structure(Request $request, string $table)
    {
        $table = $this->safeName($table);
        $key = $this->databaseKey($request);
        $meta = $this->databaseMeta($key);
        $connection = $this->connectionFor($key);

        if (!Schema::connection($connection)->hasTable($table)) {
            abort(404, 'Table not found.');
        }

        $columns = DB::connection($connection)->select("SHOW FULL COLUMNS FROM `{$table}`");
        $indexes = DB::connection($connection)->select("SHOW INDEX FROM `{$table}`");

        return view('super_admin.database.structure', compact('table', 'columns', 'indexes', 'meta', 'key'));
    }

    public function queryForm(Request $request)
    {
        $key = $this->databaseKey($request);
        $meta = $this->databaseMeta($key);

        return view('super_admin.database.query', [
            'key' => $key,
            'meta' => $meta,
            'sql' => '',
            'columns' => [],
            'rows' => [],
            'message' => null,
            'error' => null,
        ]);
    }

    public function runQuery(Request $request)
    {
        $request->validate([
            'sql' => 'required|string|max:20000',
        ]);

        $key = $this->databaseKey($request);
        $meta = $this->databaseMeta($key);
        $connection = $this->connectionFor($key);
        $sql = trim($request->input('sql'));
        $allowWrites = $request->boolean('allow_writes') && !app()->environment('production');

        Log::info('Database explorer query', [
            'user_id' => auth()->id(),
            'database' => $meta['database'] ?? $key,
            'write_mode' => $allowWrites,
            'sql' => $sql,
        ]);

        $columns = [];
        $rows = [];
        $message = null;
        $error = null;

        try {
            $this->assertSafeSql($sql, $allowWrites);

            if ($this->isReadSql($sql)) {
                $result = DB::connection($connection)->select($sql);
                $rows = array_map(fn ($row) => (array) $row, $result);
                $limit = 500;
                if (count($rows) > $limit) {
                    $rows = array_slice($rows, 0, $limit);
                    $message = $limit.' row(s) shown (result was truncated).';
                } else {
                    $message = count($rows).' row(s) returned.';
                }
                $columns = $rows ? array_keys($rows[0]) : [];
            } else {
                $affected = DB::connection($connection)->affectingStatement($sql);
                $message = 'Write query ran. Affected rows: '.$affected;
            }
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }

        return view('super_admin.database.query', compact('key', 'meta', 'sql', 'columns', 'rows', 'message', 'error'));
    }

    private function databases(): array
    {
        $main = config('database.connections.main.database');
        $list = [[
            'key' => 'main',
            'label' => 'Main (platform)',
            'database' => $main,
            'note' => $this->databaseNote($main),
            'client' => null,
        ]];

        $used = [$main];

        foreach (Client::on('main')->orderBy('id')->get() as $client) {
            $name = $client->database_name ?: 'vergeflow_client_'.$client->id;
            $used[] = $name;
            $list[] = [
                'key' => 'client_'.$client->id,
                'label' => $client->company_name ?: $client->name,
                'database' => $name,
                'note' => $this->databaseNote($name),
                'client' => $client,
            ];
        }

        foreach ($this->mysqlDatabaseNames() as $name) {
            if (in_array($name, $used, true)) {
                continue;
            }
            $list[] = [
                'key' => 'mysql_'.$name,
                'label' => $this->friendlyLabel($name),
                'database' => $name,
                'note' => $this->databaseNote($name),
                'client' => null,
            ];
        }

        return $list;
    }

    private function databaseKey(Request $request): string
    {
        $key = (string) $request->query('db', $request->input('db', 'main'));
        if ($key === 'main') {
            return $key;
        }
        if (preg_match('/^client_(\d+)$/', $key)) {
            return $key;
        }
        if (preg_match('/^mysql_([A-Za-z0-9_]+)$/', $key, $matches)) {
            if (!in_array($matches[1], $this->mysqlDatabaseNames(), true)) {
                abort(404, 'Unknown database.');
            }
            return $key;
        }

        abort(404, 'Unknown database.');
    }

    private function connectionFor(string $key): string
    {
        if ($key === 'main') {
            $this->tenants->switchToMainDatabase();
            return 'main';
        }

        if (str_starts_with($key, 'client_')) {
            $clientId = (int) str_replace('client_', '', $key);
            $this->tenants->switchToClientDatabase($clientId);

            return $this->tenants->getClientConnection($clientId);
        }

        $database = substr($key, strlen('mysql_'));

        return $this->connectionForNamedDatabase($database);
    }

    private function connectionForNamedDatabase(string $database): string
    {
        $name = 'explorer_'.$database;
        $base = config('database.connections.main');
        $base['database'] = $database;
        $base['url'] = null;
        config(["database.connections.{$name}" => $base]);
        DB::purge($name);

        return $name;
    }

    private function mysqlDatabaseNames(): array
    {
        $hidden = ['information_schema', 'mysql', 'performance_schema', 'sys'];

        return collect(DB::connection('main')->select('SHOW DATABASES'))
            ->pluck('Database')
            ->reject(fn ($name) => in_array($name, $hidden, true))
            ->values()
            ->all();
    }

    private function friendlyLabel(string $database): string
    {
        return match ($database) {
            'railway' => 'Main (Railway default name)',
            'vergeflow_main' => 'Main (platform)',
            'vergeflow_client_1', 'vergeflow_vault64_1' => 'Store database',
            default => $database,
        };
    }

    private function databaseNote(string $database): ?string
    {
        return match ($database) {
            'railway' => 'Railway names the platform database railway. Locally this is vergeflow_main.',
            'vergeflow_client_1' => 'Live store database. Locally this store is vergeflow_vault64_1.',
            'vergeflow_vault64_1' => 'Store catalog, customers, and orders.',
            'vergeflow_main' => 'Super admins, company admins, and clients.',
            default => null,
        };
    }

    private function databaseMeta(string $key): array
    {
        foreach ($this->databases() as $database) {
            if ($database['key'] === $key) {
                return $database;
            }
        }

        abort(404, 'Unknown database.');
    }

    private function safeName(string $name): string
    {
        if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
            abort(400, 'Invalid table name.');
        }

        return $name;
    }

    private function isReadSql(string $sql): bool
    {
        return (bool) preg_match('/^\s*(SELECT|SHOW|DESCRIBE|DESC|EXPLAIN|WITH)\b/i', $sql);
    }

    private function assertSafeSql(string $sql, bool $allowWrites): void
    {
        if (str_contains($sql, ';') && !preg_match('/;\s*$/', $sql)) {
            throw new \RuntimeException('Multiple SQL statements are not allowed.');
        }

        $stripped = rtrim($sql, ';');
        if (str_contains($stripped, ';')) {
            throw new \RuntimeException('Multiple SQL statements are not allowed.');
        }

        if (preg_match('/\b(DROP\s+DATABASE|DROP\s+SCHEMA|CREATE\s+DATABASE)\b/i', $sql)) {
            throw new \RuntimeException('Database create/drop is not allowed here.');
        }

        if (!$allowWrites && !$this->isReadSql($sql)) {
            throw new \RuntimeException('Only SELECT / SHOW / DESCRIBE / EXPLAIN are allowed. Write queries are disabled in production.');
        }
    }
}
