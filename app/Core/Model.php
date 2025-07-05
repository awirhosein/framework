<?php

namespace App\Core;

use App\Models\User;

abstract class Model
{
    abstract public function tableName(): string;

    abstract public function attributes(): array;

    public function primaryKey(): string
    {
        return 'id';
    }

    public function create(array $data = [])
    {
        $tableName = $this->tableName();
        $attributes = $this->attributes();
        $keys = implode(",", $attributes);
        $valueKeys = implode(",", array_map(fn ($item) => ":$item", $attributes));

        $pdo = database()->pdo;
        $statement = $pdo->prepare("INSERT INTO $tableName ($keys) VALUES ($valueKeys)");

        foreach ($attributes as $attribute) {
            $statement->bindValue(":$attribute", $data[$attribute] ?? null);
        }

        if (!$statement->execute()) {
            return false;
        }

        // Load model object
        $model = (new static());
        $model->id = $pdo->lastInsertId();

        foreach ($attributes as $attribute) {
            $model->{$attribute} = $data[$attribute];
        }

        return $model;
    }

    public function find(array $where)
    {
        $table = $this->tableName();
        $modifiedWhere = implode(' And ', array_map(fn ($key) => "$key = :$key", array_keys($where)));

        $statement = database()->pdo->prepare("SELECT * FROM $table WHERE " . $modifiedWhere);

        foreach ($where as $key => $value) {
            $statement->bindValue(":$key", $value);
        }

        $statement->execute();
        return $statement->fetchObject(User::class);
    }
}