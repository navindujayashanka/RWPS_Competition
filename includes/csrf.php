<?php

function csrf_ensure_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE && session_start() !== true) {
        throw new RuntimeException('Unable to start a session for CSRF protection.');
    }
}

function csrf_token(): string
{
    csrf_ensure_session();

    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_token_is_valid(?string $token): bool
{
    if ($token === null || $token === '') {
        return false;
    }

    csrf_ensure_session();

    return isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
