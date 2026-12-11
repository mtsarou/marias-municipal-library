
<?php
// Start session
session_start();

// Check if user is logged in
$is_logged_in = isset($_SESSION["user_id"]);

// Generate CSRF token for logout
if ($is_logged_in && empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maria's Municipal Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Header and navigation -->
    <header>
        <h1>Maria's Municipal Library</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <main>

        <!-- Hero section -->
        <section class="hero">

            <?php if ($is_logged_in): ?>

                <h2>Welcome, <?php echo htmlspecialchars(
                    $_SESSION["first_name"], ENT_QUOTES, "UTF-8"
                ); ?>!</h2>

            <?php else: ?>

                <h2>Read. Learn. Connect.</h2>

            <?php endif; ?>

            <p>Discover a world of knowledge, inspiration and community.</p>

            <?php if ($is_logged_in): ?>
                <?php if ($_SESSION["role_name"] === "member"): ?>
                    <a href="member_dashboard.php">My Dashboard</a>
                <?php elseif ($_SESSION["role_name"] === "librarian"): ?>
                    <a href="librarian_dashboard.php">My Dashboard</a>
                <?php endif; ?>

                <form method="POST" action="logout.php" class="logout-form">

                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars(
                            $_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"
                        ); ?>">

                    <button type="submit" class="logout-button">Logout</button>

                </form>

            <?php else: ?>

                <a href="register.php">Register</a>
                <a href="login.php">Login</a>

            <?php endif; ?>

        </section>

        <!-- Library information -->
        <section id="about" class="features">
            <h2>Discover our library</h2>

            <div class="features-container">

                <article class="feature-card">
                    <h3>Book Collection</h3>
                    <p>Explore our collection of books and resources.</p>
                </article>

                <article class="feature-card">
                    <h3>Membership</h3>
                    <p>Become a member of our municipal library.</p>
                </article>

                <article class="feature-card">
                    <h3>Opening Hours</h3>
                    <p>Plan your next visit to our library.</p>
                </article>

            </div>
        </section>

        <!-- Location and contact -->
        <section id="contact">
            <h2>Visit us</h2>
            <p>Find our library and get in touch with us.</p>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Maria's Municipal Library.</p>
    </footer>

</body>

</html>
