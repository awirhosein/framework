<?php

namespace App\Core;

use App\Models\User;

class Request
{
    protected const string RULE_REQUIRED = 'required';
    protected const string RULE_EMAIL = 'email';
    protected const string RULE_MIN = 'min';
    protected const string RULE_MAX = 'max';
    protected const string RULE_MATCH = 'match';
    protected const string RULE_UNIQUE = 'unique';

    /**
     * Validation errors collected during validation
     */
    public array $errors = [];

    /**
     * The currently authenticated user instance (or null if guest)
     */
    protected ?User $user;

    public function __construct()
    {
        $this->user = $this->resolveUserFromSession();
    }

    /**
     * Magic getter to fetch input data
     */
    public function __get(string $name): mixed
    {
        return $this->get($name);
    }

    /**
     * Returns the current request path (without query string)
     */
    public function path(): string
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $queryPosition = strpos($path, '?');

        if ($queryPosition === false) {
            return $path;
        }

        return substr($path, 0, $queryPosition);
    }

    /**
     * Returns the HTTP method (lowercase)
     */
    public function method(): string
    {
        return strtolower($_SERVER['REQUEST_METHOD']);
    }

    /**
     * Returns all sanitized input data depending on HTTP method
     */
    public function body(): array
    {
        if ($this->isGet()) {
            return $this->sanitizeArray(INPUT_GET, $_GET);
        }

        if ($this->isPost()) {
            return $this->sanitizeArray(INPUT_POST, $_POST);
        }

        return [];
    }

    /**
     * Checks if HTTP method is GET
     */
    public function isGet(): bool
    {
        return $this->method() === 'get';
    }

    /**
     * Checks if HTTP method is POST
     */
    public function isPost(): bool
    {
        return $this->method() === 'post';
    }

    /**
     * Returns value for given input key
     */
    public function get(string $key): mixed
    {
        return $this->body()[$key] ?? null;
    }

    /**
     * Validates request data according to rules
     * Returns validated data array or false if validation fails
     */
    public function validate(array $rules = []): array|false
    {
        $validatedData = [];

        foreach ($rules as $attribute => $ruleset) {
            $value = $this->{$attribute};
            $validatedData[$attribute] = $value;

            foreach ($ruleset as $rule) {
                $ruleName = is_array($rule) ? $rule[0] : $rule;
                $params = is_array($rule) ? array_slice($rule, 1) : [];

                $this->validateRule($ruleName, $value, $attribute, $params);
            }
        }

        if (! empty($this->errors)) {
            $this->storeErrorsAndOldInput();

            return false;
        }

        return $validatedData;
    }

    /**
     * Returns the authenticated user instance or null
     */
    public function user(): ?User
    {
        return $this->user;
    }

    /**
     * Adds an error message for a specific validation rule for the given attribute.
     */
    public function addErrorForRule(string $attribute, string $rule, array $params = []): void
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

    /**
     * Adds a custom error message for a given attribute and stores old input + errors in session.
     */
    public function addError(string $attribute, string $message)
    {
        $this->errors[$attribute][] = $message;

        $this->storeErrorsAndOldInput();
    }

    /**
     * Validates a single rule against a value and attribute
     */
    protected function validateRule(string $ruleName, mixed $value, string $attribute, array $params): bool
    {
        switch ($ruleName) {
            case self::RULE_REQUIRED:
                if (! $value) {
                    $this->addErrorForRule($attribute, self::RULE_REQUIRED);
                    return false;
                }
                break;

            case self::RULE_EMAIL:
                if ($value && ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addErrorForRule($attribute, self::RULE_EMAIL);
                    return false;
                }
                break;

            case self::RULE_MIN:
                $min = $params[0];
                if (strlen($value) < $min) {
                    $this->addErrorForRule($attribute, self::RULE_MIN, ['min' => $min]);
                    return false;
                }
                break;

            case self::RULE_MAX:
                $max = $params[0];
                if (strlen($value) > $max) {
                    $this->addErrorForRule($attribute, self::RULE_MAX, ['max' => $max]);
                    return false;
                }
                break;

            case self::RULE_MATCH:
                $matchField = $params[0];
                if ($value !== $this->{$matchField}) {
                    $this->addErrorForRule($attribute, self::RULE_MATCH);
                    return false;
                }
                break;

            case self::RULE_UNIQUE:
                $modelClass = $params[0];
                $attributeToCheck = $params[1] ?? $attribute;
                $table = (new $modelClass)->tableName();

                $statement = database()->pdo->prepare("SELECT * FROM $table WHERE $attributeToCheck = :value");
                $statement->bindValue(':value', $this->{$attributeToCheck});
                $statement->execute();

                if ($statement->fetchObject()) {
                    $this->addErrorForRule($attributeToCheck, self::RULE_UNIQUE);
                    return false;
                }
                break;

            default:
                // Unknown rule: skip
                break;
        }

        return true;
    }

    /**
     * Sanitize input array keys and values
     */
    protected function sanitizeArray(int $inputType, array $inputArray): array
    {
        $sanitized = [];
        foreach ($inputArray as $key => $value) {
            $sanitized[$key] = filter_input($inputType, $key, FILTER_SANITIZE_SPECIAL_CHARS);
        }

        return $sanitized;
    }

    /**
     * Returns predefined error messages for validation rules
     */
    protected function errorMessages(): array
    {
        return [
            self::RULE_REQUIRED => 'The :attribute field is required.',
            self::RULE_EMAIL    => 'The :attribute must be a valid email address.',
            self::RULE_MIN      => 'The :attribute length must be at least :min.',
            self::RULE_MAX      => 'The :attribute length must not be greater than :max.',
            self::RULE_MATCH    => 'The :attribute does not match.',
            self::RULE_UNIQUE   => 'The :attribute has already been taken.',
        ];
    }

    /**
     * Attempts to resolve the authenticated user from the session user_id
     */
    protected function resolveUserFromSession(): ?User
    {
        $userId = session()->get('user_id');

        return $userId ? User::find(['id' => $userId]) : null;
    }

    /**
     * Stores errors and old input into session for flashing back to the user
     */
    protected function storeErrorsAndOldInput(): void
    {
        session()->set('_old', $_POST);
        session()->set('_errors', $this->errors);
    }
}