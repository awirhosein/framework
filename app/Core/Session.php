<?php

namespace App\Core;

class Session
{
    public function __construct()
    {
        session_start();

        $this->markFlashMessages();

        foreach ($_SESSION as $key => $value) {
            if (str_starts_with($key, '_')) {
                unset($_SESSION[$key]);
            }
        }
    }

    public function __destruct()
    {
        $this->removeFlashMessages();
    }

    protected function markFlashMessages()
    {
        $flashMessages = $_SESSION['flash_messages'] ?? [];

        foreach ($flashMessages as $key => &$message) {
            $message['remove'] = true;
        }

        $_SESSION['flash_messages'] = $flashMessages;
    }

    protected function removeFlashMessages()
    {
        $flashMessages = $_SESSION['flash_messages'] ?? [];

        foreach ($flashMessages as $key => $message) {
            if (isset($message['remove'])) {
                unset($flashMessages[$key]);
            }
        }

        $_SESSION['flash_messages'] = $flashMessages;
    }

    public function setFlash($key, $message)
    {
        $_SESSION['flash_messages'][$key]['value'] = $message;
    }

    public function getFlash($key)
    {
        return $_SESSION['flash_messages'][$key]['value'] ?? null;
    }

    public function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public function get($key)
    {
        return $_SESSION[$key] ?? null;
    }

    public function all()
    {
        return $_SESSION;
    }

    public function remove($key)
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
}