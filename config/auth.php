<?php

// Start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require an authenticated user
function require_login() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

// Require a specific user role
function require_role($required_role) {
    require_login();

    if (($_SESSION["role_name"] ?? "") !== $required_role) {
        http_response_code(403);
        exit("Access denied. You do not have permission to access this page.");
    }
}