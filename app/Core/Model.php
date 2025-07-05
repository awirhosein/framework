<?php

namespace App\Core;

abstract class Model
{
    abstract public function tableName(): string;

    abstract public function attributes(): array;

    public function primaryKey(): string
    {
        return 'id';
    }

    public static function create(array $data = [])
    {
        $model = new static();
        $tableName = $model->tableName();
        $attributes = $model->attributes();
        $keys = implode(",", $attributes);
        $valueKeys = implode(",", array_map(fn ($item) => ":$item", $attributes));

        $statement = database()->pdo->prepare("INSERT INTO $tableName ($keys) VALUES ($valueKeys)");

        foreach ($attributes as $attribute) {
            $statement->bindValue(":$attribute", $data[$attribute] ?? null);
        }

        if (!$statement->execute()) {
            return false;
        }

        // Load model object
        $model->id = database()->pdo->lastInsertId();

        foreach ($attributes as $attribute) {
            $model->{$attribute} = $data[$attribute];
        }

        return $model;
    }

    public static function find(array $where)
    {
        $model = new static();
        $table = $model->tableName();
        $modifiedWhere = implode(' And ', array_map(fn ($key) => "$key = :$key", array_keys($where)));

        $statement = database()->pdo->prepare("SELECT * FROM $table WHERE " . $modifiedWhere);

        foreach ($where as $key => $value) {
            $statement->bindValue(":$key", $value);
        }

        $statement->execute();
        return $statement->fetchObject($model::class);
    }
}