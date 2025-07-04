<?php

class m0001_create_users_table
{
    public function up()
    {
        database()->pdo->exec(
            "CREATE TABLE `users` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `name` VARCHAR(255) NOT NULL,
                    `email` VARCHAR(255) NOT NULL,
                    `status` TINYINT NOT NULL DEFAULT 0,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=INNODB;"
        );
    }

    public function down()
    {
        database()->pdo->exec(
            "DROP TABLE `users`;"
        );
    }
}