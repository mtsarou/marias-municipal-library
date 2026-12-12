<?php

require_once __DIR__ . '/config/auth.php';

// Restrict access to members
require_role("member");

// Page information
$page_title = "Loan History";
$page_description = "View your previous book loans.";

// Load page template
require __DIR__ . '/includes/placeholder.php';