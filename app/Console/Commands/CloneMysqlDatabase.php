<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CloneMysqlDatabase extends Command
{
    protected $signature = 'vergeflow:clone-database
        {source : Source database name}
        {destination : Destination database name}
        {--force : Replace tables if the destination already has data}';

    protected $description = 'Clone one MySQL database into another on the same server (main connection credentials)';

    public function handle(): int
    {
        $source = $this->safeName((string) $this->argument('source'));
        $destination = $this->safeName((string) $this->argument('destination'));

        if ($source === $destination) {
            $this->error('Source and destination must be different.');
            return self::FAILURE;
        }

        $existing = collect(DB::connection('main')->select('SHOW DATABASES'))
            ->pluck('Database')
            ->all();

        if (!in_array($source, $existing, true)) {
            $this->error("Source database [{$source}] does not exist.");
            return self::FAILURE;
        }

        DB::connection('main')->statement(
            "CREATE DATABASE IF NOT EXISTS `{$destination}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );

        $tableKey = 'Tables_in_'.$source;
        $tables = collect(DB::connection('main')->select(
            "SHOW FULL TABLES FROM `{$source}` WHERE Table_type = 'BASE TABLE'"
        ))->map(fn ($row) => $row->{$tableKey})->all();

        $destCount = (int) DB::connection('main')->selectOne(
            'SELECT COUNT(*) AS c FROM information_schema.tables WHERE table_schema = ? AND table_type = ?',
            [$destination, 'BASE TABLE']
        )->c;

        if ($destCount > 0 && !$this->option('force')) {
            $this->warn("Destination [{$destination}] already has {$destCount} table(s). Use --force to replace.");
            return self::SUCCESS;
        }

        $this->info("Cloning {$source} ({$this->countList($tables)} tables) → {$destination}");

        DB::connection('main')->statement('SET FOREIGN_KEY_CHECKS=0');
        try {
            foreach ($tables as $table) {
                $this->line("  {$table}");
                DB::connection('main')->statement("DROP TABLE IF EXISTS `{$destination}`.`{$table}`");
                DB::connection('main')->statement("CREATE TABLE `{$destination}`.`{$table}` LIKE `{$source}`.`{$table}`");
                DB::connection('main')->statement("INSERT INTO `{$destination}`.`{$table}` SELECT * FROM `{$source}`.`{$table}`");
            }
        } finally {
            DB::connection('main')->statement('SET FOREIGN_KEY_CHECKS=1');
        }

        $this->info('Clone complete.');
        return self::SUCCESS;
    }

    private function safeName(string $name): string
    {
        if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
            throw new \InvalidArgumentException('Invalid database name: '.$name);
        }

        return $name;
    }

    private function countList(array $tables): int
    {
        return count($tables);
    }
}
