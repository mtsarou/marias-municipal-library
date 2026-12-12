
<?php

// Start session
session_start();

// Redirect already authenticated users
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

// Include database connection
require_once __DIR__ . '/config/db.php';

// Initialize error message
$error = "";

// Initialize form fields
$email = "";

// Check if the login form has been submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve form data
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validate form data
    if ($email === "" || $password === "") {

        $error = "Please fill in all fields.";

    } elseif (mb_strlen($email, "UTF-8") > 255 ||
              !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Find user by email and retrieve user role
        $stmt = $conn->prepare(
            "SELECT users.id, users.username, users.first_name,
                    users.last_name, users.email, users.password,
                    users.role_id, roles.role_name
            FROM users
            INNER JOIN roles ON users.role_id = roles.role_id
            WHERE users.email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        // Retrieve query result
        $result = $stmt->get_result();

        // Check if user exists
        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user["password"])) {

                // Regenerate session ID for security
                session_regenerate_id(true);

                // Store user information in session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["first_name"] = $user["first_name"];
                $_SESSION["last_name"] = $user["last_name"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role_id"] = $user["role_id"];
                $_SESSION["role_name"] = $user["role_name"];

                $stmt->close();

                // Redirect user to the common dashboard
                header("Location: dashboard.php");
                exit;

            } else {

                $error = "Invalid email or password.";

            }

        } else {

            $error = "Invalid email or password.";

        }

        $stmt->close();
    }
}
?>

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

                <!-- Display PHP error message -->
                <?php if ($error !== ""): ?>
                    <div class="error-message" role="alert">
                        <?php echo htmlspecialchars(
                            $error, ENT_QUOTES, "UTF-8"
                        ); ?>
                    </div>
                <?php endif; ?>

                <!-- JavaScript validation message -->
                <div id="js-error" class="error-message"
                     role="alert" hidden></div>

                <form id="login-form" method="POST">

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                        maxlength="255"
                        value="<?php echo htmlspecialchars(
                            $email, ENT_QUOTES, "UTF-8"
                        ); ?>"
                        required>

                    <label for="password">Password</label>
                    <input type="password" id="password"
                        name="password" required>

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
        <p>&copy; <?php echo date("Y"); ?> Maria's Municipal Library.</p>
    </footer>

    <!-- Form validation JavaScript -->
    <script src="js/validation.js"></script>

</body>
</html>
