<?php

namespace App\Core;

abstract class Model
{
    abstract public function tableName(): string;

    abstract public function attributes(): array;

    public function create(array $data = []): bool
    {
        $tableName = $this->tableName();
        $attributes = $this->attributes();
        $keys = implode(",", $attributes);
        $valueKeys = implode(",", array_map(fn ($item) => ":$item", $attributes));

        $statement = database()->pdo->prepare("INSERT INTO $tableName ($keys) VALUES ($valueKeys)");

        foreach ($attributes as $attribute) {
            $statement->bindValue(":$attribute", $data[$attribute] ?? null);
        }

        return $statement->execute();
    }
}