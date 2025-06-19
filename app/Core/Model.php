<?php

namespace App\Core;

abstract class Model
{
    public const string RULE_REQUIRED = 'required';
    public const string RULE_EMAIL = 'email';
    public const string RULE_MIN = 'min';
    public const string RULE_MAX = 'max';
    public const string RULE_MATCH = 'match';

    abstract public function rules(): array;

    public function loadData(array $data): void
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->{$key} = $value;
            }
        }
    }

    public array $errors = [];

    public function addError(string $attribute, string $rule, array $params = [])
    {
        $message = $this->errorMessages()[$rule] ?? '';
        $message = str_replace('{field}', $attribute, $message);

        foreach ($params as $key => $value) {
            $message = str_replace("{{$key}}", $value, $message);
        }

        $this->errors[$attribute][] = $message;
    }

    public function errorMessages(): array
    {
        return [
            self::RULE_REQUIRED => '{field} is required',
            self::RULE_EMAIL => '{field} must be valid email address',
            self::RULE_MIN => 'Min length of {field} must be {min}',
            self::RULE_MAX => 'Max length of {field} must be {max}',
            self::RULE_MATCH => '{field} must be the same as {match}',
        ];
    }

    public function validate(): bool
    {
        foreach ($this->rules() as $attribute => $rules) {
            $value = $this->{$attribute};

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
                if ($ruleName == self::RULE_MATCH && $value !== $this->{$rule[1]}) {
                    $this->addError($attribute, self::RULE_MATCH, ['match' => $rule[1]]);
                }
            }
        }

        if (!empty($this->errors)) {
            $_SESSION['old'] = $_POST;
            $_SESSION['errors'] = $this->errors;

            return false;
        }

        return true;
    }
}