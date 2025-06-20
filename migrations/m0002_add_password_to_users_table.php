<?php

class m0002_add_password_to_users_table
{
    public function up()
    {
        database()->pdo->exec(
            "ALTER TABLE `users` ADD COLUMN `password` VARCHAR(512) NOT NULL AFTER `email`;"
        );
    }

    public function down()
    {
        database()->pdo->exec(
            "ALTER TABLE `users` DROP COLUMN `password`;"
        );
    }
}