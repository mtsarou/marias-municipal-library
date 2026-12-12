<?php

// Start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Restricts access to authenticated users.
 *
 * @return void
 */
function require_login() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Restricts access to users with the required role.
 *
 * @param string $required_role The required user role.
 * @return void
 */
function require_role($required_role) {
    require_login();

    if (($_SESSION["role_name"] ?? "") !== $required_role) {
        http_response_code(403);
        exit("Forbidden Action");
    }
}