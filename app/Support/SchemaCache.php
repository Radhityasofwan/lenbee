<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;

/**
 * SchemaCache
 * --------------------------------------------------------------------------
 * Cache in-memory per-request for Schema::hasColumn / hasTable checks.
 * This eliminates repeated information_schema hits within the same request.
 */
class SchemaCache
{
    /** @var array<string,bool> */
    private static array $columns = [];

    /** @var array<string,bool> */
    private static array $tables = [];

    /** @var string|null */
    private static ?string $contextKey = null;

    private static function ensureContext(): string
    {
        $connection = (string) (config('database.default') ?? 'default');
        $dbName = '';

        try {
            $dbName = (string) (Schema::getConnection()?->getDatabaseName() ?? '');
        } catch (\Throwable $e) {
            $dbName = '';
        }

        $requestKey = 'cli';
        try {
            if (app()->bound('request')) {
                $req = app('request');
                if (is_object($req)) {
                    $requestKey = 'req:' . spl_object_id($req);
                }
            }
        } catch (\Throwable $e) {
            $requestKey = 'cli';
        }

        $key = $connection . '|' . $dbName . '|' . $requestKey;
        if (self::$contextKey !== $key) {
            self::$contextKey = $key;
            self::$columns = [];
            self::$tables = [];
        }

        return $key;
    }

    public static function hasColumn(string $table, string $column): bool
    {
        $ctx = self::ensureContext();
        $key = $ctx . '|' . $table . '.' . $column;
        if (array_key_exists($key, self::$columns)) {
            return self::$columns[$key];
        }

        try {
            $exists = Schema::hasColumn($table, $column);
        } catch (\Throwable $e) {
            $exists = false;
        }

        return self::$columns[$key] = $exists;
    }

    public static function hasTable(string $table): bool
    {
        $ctx = self::ensureContext();
        $key = $ctx . '|' . $table;
        if (array_key_exists($key, self::$tables)) {
            return self::$tables[$key];
        }

        try {
            $exists = Schema::hasTable($table);
        } catch (\Throwable $e) {
            $exists = false;
        }

        return self::$tables[$key] = $exists;
    }

    public static function flush(): void
    {
        self::$columns = [];
        self::$tables = [];
        self::$contextKey = null;
    }
}
