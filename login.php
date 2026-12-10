<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Maria's Municipal Library</title>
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

    <!-- Login section -->
    <main>
        <section class="register-section">

            <div class="register-container">

                <h2>Welcome back</h2>
                <p>Login to your library account.</p>

                <form method="POST">

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>

                    <button type="submit">Login</button>

                </form>

                <p>Don't have an account?
                    <a href="register.php">Register</a>
                </p>

            </div>

        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Maria's Municipal Library.</p>
    </footer>

</body>
</html>