<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Exception;

class SetupController extends Controller
{
    /**
     * Show the Setup Wizard Page
     */
    public function showSetup()
    {
        $dbStatus = $this->checkDatabaseStatus();
        return view('setup', [
            'dbConnected' => $dbStatus['connected'],
            'dbMigrated' => $dbStatus['migrated'],
            'dbMessage' => $dbStatus['message'],
            'dbDriver' => config('database.default'),
        ]);
    }

    /**
     * Get Database Status API
     */
    public function status()
    {
        return response()->json($this->checkDatabaseStatus());
    }

    /**
     * One-Click Auto Setup (Auto Database Link & Migration)
     */
    public function autoSetup(Request $request)
    {
        try {
            // 1. Ensure SQLite or default DB configuration exists
            $driver = env('DB_CONNECTION', 'sqlite');

            if ($driver === 'sqlite') {
                $dbPath = database_path('database.sqlite');
                if (!File::exists($dbPath)) {
                    File::put($dbPath, '');
                }
                $this->updateEnv(['DB_CONNECTION' => 'sqlite']);
                config(['database.default' => 'sqlite']);
                config(['database.connections.sqlite.database' => $dbPath]);
            }

            // Test connection
            try {
                DB::reconnect();
                DB::connection()->getPdo();
            } catch (Exception $e) {
                // Fallback to SQLite if MySQL fails
                $dbPath = database_path('database.sqlite');
                if (!File::exists($dbPath)) {
                    File::put($dbPath, '');
                }
                $this->updateEnv([
                    'DB_CONNECTION' => 'sqlite',
                ]);
                config(['database.default' => 'sqlite']);
                config(['database.connections.sqlite.database' => $dbPath]);
                DB::reconnect();
            }

            // 2. Clear config cache
            Artisan::call('config:clear');

            // 3. Run Migrations
            Artisan::call('migrate:fresh', [
                '--force' => true,
            ]);

            // 4. Run Seeders
            Artisan::call('db:seed', [
                '--force' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Database auto-linked and tables seeded successfully!',
                'credentials' => [
                    'admin_username' => 'admin',
                    'admin_password' => 'admin123',
                    'driver_username' => 'driver1',
                    'driver_password' => 'driver123'
                ],
                'redirect' => url('/login')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Auto setup error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save Custom MySQL / Database Setup
     */
    public function saveSetup(Request $request)
    {
        $request->validate([
            'db_connection' => 'required|in:mysql,sqlite',
        ]);

        try {
            if ($request->db_connection === 'sqlite') {
                $dbPath = database_path('database.sqlite');
                if (!File::exists($dbPath)) {
                    File::put($dbPath, '');
                }

                $this->updateEnv([
                    'DB_CONNECTION' => 'sqlite',
                ]);
            } else {
                $host = $request->input('db_host', '127.0.0.1');
                $port = $request->input('db_port', '3306');
                $database = $request->input('db_database', 'laravel');
                $username = $request->input('db_username', 'root');
                $password = $request->input('db_password', '');

                // Try connecting to MySQL host without selecting DB first to create database if missing
                try {
                    $pdo = new \PDO("mysql:host={$host};port={$port}", $username, $password, [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                } catch (Exception $e) {
                    // Database might already exist or user doesn't have CREATE DATABASE privilege, continue
                }

                $this->updateEnv([
                    'DB_CONNECTION' => 'mysql',
                    'DB_HOST' => $host,
                    'DB_PORT' => $port,
                    'DB_DATABASE' => $database,
                    'DB_USERNAME' => $username,
                    'DB_PASSWORD' => $password,
                ]);

                // Update runtime config
                config([
                    'database.default' => 'mysql',
                    'database.connections.mysql.host' => $host,
                    'database.connections.mysql.port' => $port,
                    'database.connections.mysql.database' => $database,
                    'database.connections.mysql.username' => $username,
                    'database.connections.mysql.password' => $password,
                ]);

                DB::purge('mysql');
                DB::reconnect('mysql');
            }

            Artisan::call('config:clear');

            // Run migrations & seeder
            Artisan::call('migrate:fresh', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Database successfully configured and seeded!',
                'redirect' => url('/login')
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Database connection failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check Database Connectivity & Readiness
     */
    private function checkDatabaseStatus()
    {
        try {
            DB::connection()->getPdo();
            $hasUsers = DB::getSchemaBuilder()->hasTable('users');
            if ($hasUsers) {
                return [
                    'connected' => true,
                    'migrated' => true,
                    'message' => 'Database is fully connected and ready.',
                ];
            }
            return [
                'connected' => true,
                'migrated' => false,
                'message' => 'Database connected, but tables are missing. Click Auto Setup to create tables.',
            ];
        } catch (Exception $e) {
            return [
                'connected' => false,
                'migrated' => false,
                'message' => 'Database connection failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Helper to Update .env key-value pairs safely
     */
    private function updateEnv(array $data)
    {
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            if (File::exists(base_path('.env.example'))) {
                File::copy(base_path('.env.example'), $envPath);
            } else {
                File::put($envPath, '');
            }
        }

        $content = File::get($envPath);

        foreach ($data as $key => $value) {
            if (preg_match("/^{$key}=.*/m", $content)) {
                $content = preg_replace("/^{$key}=.*/m", "{$key}=\"{$value}\"", $content);
            } else {
                $content .= "\n{$key}=\"{$value}\"";
            }
        }

        File::put($envPath, $content);
    }
}
