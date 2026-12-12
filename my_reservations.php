<?php

require_once __DIR__ . '/config/auth.php';

// Restrict access to members
require_role("member");

// Page information
$page_title = "My Reservations";
$page_description = "View and manage your book reservations.";

// Load page template
require __DIR__ . '/includes/placeholder.php';