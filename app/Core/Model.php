<?php

namespace App\Core;

abstract class Model
{
    /**
     * Get the name of the database table.
     */
    abstract public function tableName(): string;

    /**
     * Get the list of fillable attributes for the model.
     */
    abstract public function attributes(): array;

    /**
     * Create a new record in the database and return the corresponding model instance.
     */
    public static function create(array $data = [])
    {
        $model = new static();
        $tableName = $model->tableName();
        $attributes = $model->attributes();

        $columns = implode(",", $attributes);
        $placeholders = implode(",", array_map(fn ($item) => ":$item", $attributes));

        $statement = database()->pdo->prepare(
            "INSERT INTO $tableName ($columns) VALUES ($placeholders)"
        );

        foreach ($attributes as $attribute) {
            $statement->bindValue(":$attribute", $data[$attribute] ?? null);
        }

        if (! $statement->execute()) {
            return false;
        }

        // Populate the model instance with inserted data
        $model->id = database()->pdo->lastInsertId();
        foreach ($attributes as $attribute) {
            $model->{$attribute} = $data[$attribute] ?? null;
        }

        return $model;
    }

    /**
     * Find a single record by given conditions.
     */
    public static function find(array $where)
    {
        $model = new static();
        $table = $model->tableName();

        $conditions = implode(' And ', array_map(fn ($key) => "$key = :$key", array_keys($where)));

        $statement = database()->pdo->prepare(
            "SELECT * FROM $table WHERE " . $conditions
        );

        foreach ($where as $key => $value) {
            $statement->bindValue(":$key", $value);
        }

        $statement->execute();
        return $statement->fetchObject(static::class) ?: null;
    }
}