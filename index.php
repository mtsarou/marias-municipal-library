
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

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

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

                <a href="dashboard.php">My Dashboard</a>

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

            <p class="library-intro">
                Our municipal library is a welcoming space for reading,
                learning and connecting with the local community.
                We provide access to books, educational resources
                and opportunities for lifelong learning.
            </p>

            <div class="features-container">

                <article class="feature-card">
                    <h3>Book Collection</h3>
                    <p>Explore our collection of books, literature
                        and educational resources for all ages.</p>
                </article>

                <article class="feature-card">
                    <h3>Membership</h3>
                    <p>Become a member of our municipal library
                        and access our library services.</p>
                </article>

                <article class="feature-card">
                    <h3>Opening Hours</h3>
                    <p>Monday – Friday: 09:00 – 20:00</p>
                    <p>Saturday: 09:00 – 14:00</p>
                    <p>Sunday: Closed</p>
                </article>

            </div>
        </section>

        <!-- Location and contact -->
        <section id="contact">
            <h2>Visit us</h2>
            <p>Find our library and get in touch with us.</p>

            <div class="contact-container">

                <article class="contact-details">
                    <h3>Contact Information</h3>

                    <p><strong>Address:</strong><br>
                        74 Sorou Street<br>
                        Marousi, 151 25, Greece
                    </p>

                    <p><strong>Telephone:</strong><br>
                        +30 210 XXX XXXX
                    </p>

                    <p><strong>Email:</strong><br>
                        info@municipal-library.example
                    </p>
                </article>

                <div class="map-container">
                    <h3>Find us on the map</h3>
                    <div id="library-map"></div>
                </div>

            </div>

            <p class="prototype-note">
                This website is an educational prototype.
                Library services and contact details are fictional.
            </p>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Maria's Municipal Library.</p>
    </footer>

    <!-- Leaflet JavaScript -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Library map JavaScript -->
    <script src="js/map.js"></script>

</body>

</html>
