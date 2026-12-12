<?php

require_once __DIR__ . '/config/auth.php';

// Restrict access to librarians
require_role("librarian");

// Page information
$page_title = "Book Returns";
$page_description = "Manage returned books and update their availability.";

// Load page template
require __DIR__ . '/includes/placeholder.php';