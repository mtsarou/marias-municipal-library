<?php

// Include authentication and authorization functions
require_once __DIR__ . '/config/auth.php';

// Restrict access to members
require_role("member");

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
    <title>Member Dashboard | Municipal Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Municipal Library</h1>
        <nav>
            <a href="index.php">Home</a>
        </nav>
    </header>

    <main class="dashboard-container">

        <section class="dashboard-welcome">
            <h2>Member Dashboard</h2>

            <p>Welcome, <?php echo htmlspecialchars(
                $_SESSION["first_name"], ENT_QUOTES, "UTF-8"
            ); ?>!</p>

            <p>Manage your library activities and explore available services.</p>
        </section>

        <section class="dashboard-grid">

            <article class="dashboard-card">
                <h3>Book Catalogue</h3>
                <p>Browse and search the library's book collection.</p>
                <span class="coming-soon">Coming soon</span>
            </article>

            <article class="dashboard-card">
                <h3>My Reservations</h3>
                <p>View and manage your book reservations.</p>
                <span class="coming-soon">Coming soon</span>
            </article>

            <article class="dashboard-card">
                <h3>My Loans</h3>
                <p>View your borrowed books and return dates.</p>
                <span class="coming-soon">Coming soon</span>
            </article>

        </section>

        <form method="POST" action="logout.php" class="logout-form">
            <input type="hidden" name="csrf_token"
                value="<?php echo htmlspecialchars(
                    $_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"
                ); ?>">
            <button type="submit" class="logout-button">Logout</button>
        </form>

    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Municipal Library</p>
    </footer>

</body>
</html>