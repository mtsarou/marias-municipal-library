
<?php
// Start session
session_start();

// Redirect already authenticated users
if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

// Include database connection
require_once __DIR__ . '/config/db.php';

// Initialize messages
$error = "";
$success = "";

// Initialize form fields
$first_name = "";
$last_name = "";
$email = "";

// Check if the registration form has been submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve form data
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Validate form data
    if (empty($first_name) || empty($last_name) || empty($email) ||
        $password === "" || $confirm_password === "") {

        $error = "Please fill in all fields.";

    } elseif (mb_strlen($first_name, "UTF-8") > 100 ||
              mb_strlen($last_name, "UTF-8") > 100) {

        $error = "First name and last name must not exceed 100 characters.";

    } elseif (mb_strlen($email, "UTF-8") > 255) {

        $error = "Email address must not exceed 255 characters.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 characters long.";

    } elseif (strlen($password) > 72) {

        $error = "Password must not exceed 72 bytes.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "An account with this email already exists.";
        }

        $stmt->close();

        // Hash password if no errors exist
        if ($error === "") {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user into the database
            $stmt = $conn->prepare(
                "INSERT INTO users (first_name, last_name, email, password)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);

            try {
                if ($stmt->execute()) {

                    $success = "Registration successful! You can now log in.";

                    // Clear form fields
                    $first_name = "";
                    $last_name = "";
                    $email = "";

                } else {

                    $error = "Registration failed. Please try again.";

                }

            } catch (mysqli_sql_exception $e) {

                $error = "Registration failed. Please try again.";

            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Maria's Municipal Library</title>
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

    <!-- Registration section -->
    <main>
        <section class="register-section">

            <div class="register-container">

                <h2>Create an account</h2>
                <p>Become a member of our municipal library.</p>

                <!-- Display error message -->
                <?php if ($error !== ""): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
                    </div>
                <?php endif; ?>

                <!-- Display success message -->
                <?php if ($success !== ""): ?>
                    <div class="success-message">
                        <?php echo htmlspecialchars($success, ENT_QUOTES, "UTF-8"); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name"
                        value="<?php echo htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8'); ?>"
                        required>

                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name"
                        value="<?php echo htmlspecialchars($last_name, ENT_QUOTES, 'UTF-8'); ?>"
                        required>

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                        required>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>

                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>

                    <button type="submit">Register</button>

                </form>

                <p>Already have an account?
                    <a href="login.php">Login</a>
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
