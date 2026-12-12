<?php

require_once __DIR__ . '/config/auth.php';

// Restrict access to librarians
require_role("librarian");

// Page information
$page_title = "Manage Loans";
$page_description = "Manage book loans and due dates.";

// Load page template
require __DIR__ . '/includes/placeholder.php';