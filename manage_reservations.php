<?php

require_once __DIR__ . '/config/auth.php';

// Restrict access to librarians
require_role("librarian");

// Page information
$page_title = "Manage Reservations";
$page_description = "View and manage member reservations.";

// Load page template
require __DIR__ . '/includes/placeholder.php';