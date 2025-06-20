<?php

namespace App\Core;

class Database
{
    public \PDO $pdo;

    public function __construct()
    {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', 3306);
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        $this->pdo = new \PDO("mysql:host=$host;port=$port;dbname=$database", $username, $password);
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }

    public function applyMigrations()
    {
        $this->createMigrationsTable();
        $appliedMigrations = $this->getAppliedMigrations();

        $files = scandir(base_path() . '/migrations');

        $migrations = array_diff($files, $appliedMigrations);
        $migrations = array_filter($migrations, function ($migration) {
            return str_contains($migration, '.php');
        });

        foreach ($migrations as $migration) {
            require_once base_path() . "/migrations/$migration";

            $className = pathinfo($migration, PATHINFO_FILENAME);
            $instance = new $className();

            $this->log("Applying $migration");
            $instance->up();
            $this->log("Applied $migration");

            $this->saveMigration($migration);
        }
    }

    protected function createMigrationsTable()
    {
        $this->pdo->exec(
            "CREATE TABLE IF NOT EXISTS `migrations` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `migration` VARCHAR(255),
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=INNODB;"
        );
    }

    protected function getAppliedMigrations()
    {
        $statement = $this->pdo->prepare("SELECT migration FROM migrations");
        $statement->execute();

        return $statement->fetchAll(\PDO::FETCH_COLUMN);
    }

    protected function saveMigration(string $migration)
    {
        $this->pdo
            ->prepare("INSERT INTO migrations (migration) VALUES (?)")
            ->execute([$migration]);
    }

    protected function log(string $message)
    {
        echo '[' . date('Y-m-d H:i:s') . '] - ' . $message . PHP_EOL;
    }
}