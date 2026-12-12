<?php

require_once __DIR__ . '/config/auth.php';

// Restrict access to members
require_role("member");

// Page information
$page_title = "My Loans";
$page_description = "View your borrowed books and return dates.";

// Load page template
require __DIR__ . '/includes/placeholder.php';