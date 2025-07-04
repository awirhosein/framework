<?php

namespace App\Core;

abstract class DBModel extends Model
{
    abstract public function tableName(): string;

    abstract public function attributes(): array;

    public function save()
    {
        $tableName = $this->tableName();
        $attributes = $this->attributes();
        $keys = implode(",", $attributes);
        $valueKeys = implode(",", array_map(fn ($item) => ":$item", $attributes));

        $statement = database()->pdo->prepare("INSERT INTO $tableName ($keys) VALUES ($valueKeys)");

        foreach ($attributes as $attribute) {
            $statement->bindValue(":$attribute", $this->{$attribute});
        }

        return $statement->execute();
    }
}