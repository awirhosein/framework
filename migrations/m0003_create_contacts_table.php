<?php

class m0003_create_contacts_table
{
    public function up()
    {
        database()->pdo->exec(
            "CREATE TABLE `contacts` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `name` VARCHAR(255) NOT NULL,
                    `email` VARCHAR(255) NOT NULL,
                    `message` TEXT NOT NULL,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=INNODB;"
        );
    }

    public function down()
    {
        database()->pdo->exec(
            "DROP TABLE `contacts`;"
        );
    }
}