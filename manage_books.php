<?php

require_once __DIR__ . '/config/auth.php';

// Restrict access to librarians
require_role("librarian");

// Page information
$page_title = "Manage Books";
$page_description = "Add, update and manage the library's book collection.";

// Load page template
require __DIR__ . '/includes/placeholder.php';