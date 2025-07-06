<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    public PDO $pdo;

    public function __construct()
    {
        $this->connect();
    }

    /**
     * Establish a PDO database connection.
     */
    protected function connect(): void
    {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', 3306);
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        try {
            $this->pdo = new PDO("mysql:host=$host;port=$port;dbname=$database", $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // dd($e->getMessage());
            throw $e;
        }
    }

    /**
     * Run all pending migrations.
     */
    public function applyMigrations(): void
    {
        $this->createMigrationsTable();
        $appliedMigrations = $this->getAppliedMigrations();
        $newMigrations = $this->getMigrationFiles();

        $pending = array_diff($newMigrations, $appliedMigrations);

        foreach ($pending as $migration) {
            $this->applyMigration($migration);
        }
    }

    /**
     * Create the `migrations` table if it doesn't already exist.
     */
    protected function createMigrationsTable(): void
    {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `migrations` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `migration` VARCHAR(255),
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=INNODB;
        ");
    }

    /**
     * Fetch a list of already applied migration names.
     */
    protected function getAppliedMigrations(): array
    {
        $statement = $this->pdo->prepare("SELECT migration FROM migrations");
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_COLUMN) ?: [];
    }

    /**
     * Scan the migrations folder for all PHP migration files.
     */
    protected function getMigrationFiles(): array
    {
        $dir = base_path() . '/migrations';
        $files = scandir($dir);

        return array_filter($files, function ($file) {
            return str_ends_with($file, '.php');
        });
    }

    /**
     * Require and execute a migration's `up` method, then save it as applied.
     */
    protected function applyMigration($migration): void
    {
        require_once base_path() . "/migrations/$migration";

        $className = pathinfo($migration, PATHINFO_FILENAME);
        $instance = new $className();

        $this->log("Applying $migration...");
        $instance->up();
        $this->log("Applied $migration.");

        $this->saveMigration($migration);
    }

    /**
     * Store the applied migration in the database.
     */
    protected function saveMigration(string $migration): void
    {
        $this->pdo
            ->prepare("INSERT INTO migrations (migration) VALUES (?)")
            ->execute([$migration]);
    }

    /**
     * Output a timestamped log message.
     */
    protected function log(string $message): void
    {
        echo '[' . date('Y-m-d H:i:s') . '] - ' . $message . PHP_EOL;
    }
}