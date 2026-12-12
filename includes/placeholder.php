
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars(
        $page_title, ENT_QUOTES, "UTF-8"
    ); ?> | Maria's Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Header and navigation -->
    <header>
        <h1>Maria's Municipal Library</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="dashboard.php">My Dashboard</a>
        </nav>
    </header>

    <main class="dashboard-container">

        <section class="dashboard-welcome">

            <h2><?php echo htmlspecialchars(
                $page_title, ENT_QUOTES, "UTF-8"
            ); ?></h2>

            <p><?php echo htmlspecialchars(
                $page_description, ENT_QUOTES, "UTF-8"
            ); ?></p>

        </section>

        <article class="dashboard-card">

            <h3>Coming soon</h3>

            <p>This feature will be available in the next
                stage of the application.</p>

            <a href="dashboard.php" class="coming-soon">
                Back to Dashboard
            </a>

        </article>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Maria's Municipal Library.</p>
    </footer>

</body>
</html>
