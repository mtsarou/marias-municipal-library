<?php

// Include authentication and authorization functions
require_once __DIR__ . '/config/auth.php';

// Restrict access to authenticated users
require_login();

// Retrieve user role
$role = $_SESSION["role_name"] ?? "";

// Validate user role
if (!in_array($role, ["member", "librarian"], true)) {
    http_response_code(403);
    exit("Forbidden Action");
}

// Generate CSRF token for logout
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Maria's Municipal Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Header and navigation -->
    <header>
        <h1>Maria's Municipal Library</h1>
        <nav>
            <a href="index.php">Home</a>
        </nav>
    </header>

    <main class="dashboard-container">

        <!-- Welcome section -->
        <section class="dashboard-welcome">

            <?php if ($role === "member"): ?>

                <h2>Member Dashboard</h2>

            <?php else: ?>

                <h2>Librarian Dashboard</h2>

            <?php endif; ?>

            <p>Welcome, <?php echo htmlspecialchars(
                $_SESSION["first_name"], ENT_QUOTES, "UTF-8"
            ); ?>!</p>

            <?php if ($role === "member"): ?>

                <p>Manage your library activities and explore available services.</p>

            <?php else: ?>

                <p>Manage the library's collection and daily operations.</p>

            <?php endif; ?>

        </section>

        <!-- Role-based dashboard menu -->
        <section class="dashboard-grid">

            <?php if ($role === "member"): ?>

                <article class="dashboard-card">
                    <h3>Book Catalogue</h3>
                    <p>Browse and search the library's book collection.</p>
                    <a href="book_catalogue.php" class="coming-soon">
                        Open
                    </a>
                </article>

                <article class="dashboard-card">
                    <h3>My Reservations</h3>
                    <p>View and manage your book reservations.</p>
                    <a href="my_reservations.php" class="coming-soon">
                        Open
                    </a>
                </article>

                <article class="dashboard-card">
                    <h3>My Loans</h3>
                    <p>View your borrowed books and return dates.</p>
                    <a href="my_loans.php" class="coming-soon">
                        Open
                    </a>
                </article>

                <article class="dashboard-card">
                    <h3>Loan History</h3>
                    <p>View your previous book loans.</p>
                    <a href="loan_history.php" class="coming-soon">
                        Open
                    </a>
                </article>

            <?php else: ?>

                <article class="dashboard-card">
                    <h3>Manage Books</h3>
                    <p>Add, update and manage the library's book collection.</p>
                    <a href="manage_books.php" class="coming-soon">
                        Open
                    </a>
                </article>

                <article class="dashboard-card">
                    <h3>Manage Reservations</h3>
                    <p>View and manage member reservations.</p>
                    <a href="manage_reservations.php" class="coming-soon">
                        Open
                    </a>
                </article>

                <article class="dashboard-card">
                    <h3>Manage Loans</h3>
                    <p>Manage book loans and due dates.</p>
                    <a href="manage_loans.php" class="coming-soon">
                        Open
                    </a>
                </article>

                <article class="dashboard-card">
                    <h3>Book Returns</h3>
                    <p>Manage returned books and update their availability.</p>
                    <a href="book_returns.php" class="coming-soon">
                        Open
                    </a>
                </article>

            <?php endif; ?>

        </section>

        <!-- Logout form -->
        <form method="POST" action="logout.php" class="logout-form">

            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars(
                    $_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"
                ); ?>">

            <button type="submit" class="logout-button">Logout</button>

        </form>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Maria's Municipal Library.</p>
    </footer>

</body>

</html>