<?php

namespace App\Core;

class Request
{
    public const string RULE_REQUIRED = 'required';
    public const string RULE_EMAIL = 'email';
    public const string RULE_MIN = 'min';
    public const string RULE_MAX = 'max';
    public const string RULE_MATCH = 'match';
    public const string RULE_UNIQUE = 'unique';

    public array $errors = [];

    public function path(): string
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $position = strpos($path, '?');

        if ($position === false) {
            return $path;
        }

        return substr($path, 0, $position);
    }

    public function method(): string
    {
        return strtolower($_SERVER['REQUEST_METHOD']);
    }

    public function body(): array
    {
        if ($this->isGet()) {
            foreach ($_GET as $key => $value) {
                $body[$key] = filter_input(INPUT_GET, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }

        if ($this->isPost()) {
            foreach ($_POST as $key => $value) {
                $body[$key] = filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }

        return $body ?? [];
    }

    public function isGet(): bool
    {
        return $this->method() === 'get';
    }

    public function isPost(): bool
    {
        return $this->method() === 'post';
    }

    public function get($key)
    {
        return $this->body()[$key] ?? null;
    }

    public function errorMessages(): array
    {
        return [
            self::RULE_REQUIRED => 'The :attribute field is required.',
            self::RULE_EMAIL => 'The :attribute must be a valid email address.',
            self::RULE_MIN => 'The :attribute length must be at least :min.',
            self::RULE_MAX => 'The :attribute length must not be greater than :max.',
            self::RULE_MATCH => 'The :attribute does not match.',
            self::RULE_UNIQUE => 'The :attribute has already been taken.',
        ];
    }

    public function addError(string $attribute, string $rule, array $params = [])
    {
        $message = $this->errorMessages()[$rule] ?? '';

        // Replace attribute name
        $message = str_replace(':attribute', $attribute, $message);

        // Replace params values
        foreach ($params as $key => $value) {
            $message = str_replace(":$key", $value, $message);
        }

        $this->errors[$attribute][] = $message;
    }

    public function validate(array $rules = [])
    {
        $data = [];

        foreach ($rules as $attribute => $rules) {
            $value = $this->get($attribute);
            $data[$attribute] = $value;

            foreach ($rules as $rule) {
                $ruleName = is_array($rule) ? $rule[0] : $rule;

                // Required
                if ($ruleName == self::RULE_REQUIRED && !$value) {
                    $this->addError($attribute, self::RULE_REQUIRED);
                }

                // Email
                if ($ruleName == self::RULE_EMAIL && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($attribute, self::RULE_EMAIL);
                }

                // Min
                if ($ruleName == self::RULE_MIN && strlen($value) < $rule[1]) {
                    $this->addError($attribute, self::RULE_MIN, ['min' => $rule[1]]);
                }

                // Max
                if ($ruleName == self::RULE_MAX && strlen($value) > $rule[1]) {
                    $this->addError($attribute, self::RULE_MAX, ['max' => $rule[1]]);
                }

                // Match
                if ($ruleName == self::RULE_MATCH && $value !== $this->get($rule[1])) {
                    $this->addError($attribute, self::RULE_MATCH);
                }

                // Unique
                if ($ruleName == self::RULE_UNIQUE) {
                    $table = (new $rule[1])->tableName();
                    $attribute = $rule[2] ?? $attribute;

                    $statement = database()->pdo->prepare("SELECT * FROM $table WHERE $attribute = :attr");
                    $statement->bindValue(':attr', $this->get($attribute));
                    $statement->execute();

                    if ($statement->fetchObject()) {
                        $this->addError($attribute, self::RULE_UNIQUE);
                    }
                }
            }
        }

        if (!empty($this->errors)) {
            session()->put('_old', $_POST);
            session()->put('_errors', $this->errors);

            return false;
        }

        return $data;
    }
}