<?php
/**
 * CSRF Protection Helpers
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate a secure CSRF token and store it in session.
 * 
 * @return string
 */
function get_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate a CSRF token against the stored session token.
 * 
 * @param string $token
 * @return bool
 */
function validate_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
