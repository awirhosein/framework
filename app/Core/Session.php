<?php

namespace App\Core;

class Session
{
    // Key used internally for storing flash messages
    protected const string FLASH_KEY = 'flash_messages';

    /**
     * One-time session keys
     * These will be removed automatically after each request.
     * Commonly used for validation errors or old form inputs.
     */
    protected array $oneTimeKeys = ['_errors', '_old'];

    public function __construct()
    {
        session_start();

        $this->initializeFlashMessages();
        $this->removeOneTimeSessions();
    }

    public function __destruct()
    {
        $this->cleanupFlashMessages();
    }

    /**
     * Marks all current flash messages so they are removed after this request.
     */
    protected function initializeFlashMessages(): void
    {
        $flashMessages = $_SESSION[self::FLASH_KEY] ?? [];

        foreach ($flashMessages as $key => &$message) {
            $message['remove'] = true;
        }

        $_SESSION[self::FLASH_KEY] = $flashMessages;
    }

    /**
     * Removes defined one-time session keys like _errors or _old
     * These are commonly used during form validation.
     */
    protected function removeOneTimeSessions(): void
    {
        foreach ($this->oneTimeKeys as $key) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * Removes flash messages that were marked during the request lifecycle.
     */
    protected function cleanupFlashMessages(): void
    {
        $flashMessages = $_SESSION[self::FLASH_KEY] ?? [];

        foreach ($flashMessages as $key => $message) {
            if (isset($message['remove'])) {
                unset($flashMessages[$key]);
            }
        }

        $_SESSION['flash_messages'] = $flashMessages;
    }

    /**
     * Sets a flash message (available for one request).
     */
    public function setFlash(string $key, mixed $message): void
    {
        $_SESSION[self::FLASH_KEY][$key]['value'] = $message;
    }

    /**
     * Gets a flash message by key.
     */
    public function getFlash(string $key): mixed
    {
        return $_SESSION[self::FLASH_KEY][$key]['value'] ?? null;
    }

    /**
     * Set a session variable.
     */
    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Get a session variable by key.
     */
    public function get(string $key): mixed
    {
        return $_SESSION[$key] ?? null;
    }

    /**
     * Returns all session data.
     */
    public function all(): array
    {
        return $_SESSION;
    }

    /**
     * Removes a session variable.
     */
    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }
}