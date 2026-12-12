<?php

require_once __DIR__ . '/config/auth.php';

// Restrict access to members
require_role("member");

// Page information
$page_title = "Book Catalogue";
$page_description = "Browse and search the library's book collection.";

// Load page template
require __DIR__ . '/includes/placeholder.php';