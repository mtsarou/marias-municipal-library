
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

// Load registration codes
$registration_codes = require __DIR__ . '/config/registration_codes.php';

// Initialize messages
$error = "";
$success = "";

// Initialize form fields
$username = "";
$first_name = "";
$last_name = "";
$email = "";
$role = "";

// Check if the registration form has been submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve form data
    $username = trim($_POST["username"] ?? "");
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $role = $_POST["role"] ?? "";
    $registration_code = $_POST["registration_code"] ?? "";

    // Validate form data
    if ($username === "" || $first_name === "" ||
        $last_name === "" || $email === "" ||
        $password === "" || $confirm_password === "" ||
        $role === "" || $registration_code === "") {

        $error = "Please fill in all fields.";

    } elseif (!in_array($role, ["member", "librarian"], true)) {

        $error = "Please select a valid role.";

    } elseif ($registration_code !== $registration_codes[$role]) {

        $error = "Invalid registration code for the selected role.";

    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {

        $error = "Username must be 3-50 characters long and contain only letters, numbers or underscores.";

    } elseif (mb_strlen($first_name, "UTF-8") > 100 ||
              mb_strlen($last_name, "UTF-8") > 100) {

        $error = "First name and last name must not exceed 100 characters.";

    } elseif (mb_strlen($email, "UTF-8") > 255) {

        $error = "Email address must not exceed 255 characters.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 bytes long.";

    } elseif (strlen($password) > 72) {

        $error = "Password must not exceed 72 bytes.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        // Check if email already exists
        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "An account with this email already exists.";
        }

        $stmt->close();

        // Check if username already exists
        if ($error === "") {

            $stmt = $conn->prepare(
                "SELECT id FROM users WHERE username = ?"
            );

            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = "This username is already taken.";
            }

            $stmt->close();
        }

        // Retrieve role ID from the database
        if ($error === "") {

            $stmt = $conn->prepare(
                "SELECT role_id FROM roles WHERE role_name = ?"
            );

            $stmt->bind_param("s", $role);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $role_data = $result->fetch_assoc();
                $role_id = $role_data["role_id"];

            } else {

                $error = "Invalid user role.";

            }

            $stmt->close();
        }

        // Hash password if no errors exist
        if ($error === "") {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user into the database
            $stmt = $conn->prepare(
                "INSERT INTO users
                (username, first_name, last_name, email, password, role_id)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssssi",
                $username,
                $first_name,
                $last_name,
                $email,
                $hashed_password,
                $role_id
            );

            try {

                if ($stmt->execute()) {

                    $success = "Registration successful! You can now log in.";

                    // Clear form fields
                    $username = "";
                    $first_name = "";
                    $last_name = "";
                    $email = "";
                    $role = "";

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
                <p>Create your municipal library account.</p>

                <!-- Display PHP error message -->
                <?php if ($error !== ""): ?>
                    <div class="error-message" role="alert">
                        <?php echo htmlspecialchars(
                            $error, ENT_QUOTES, "UTF-8"
                        ); ?>
                    </div>
                <?php endif; ?>

                <!-- Display success message -->
                <?php if ($success !== ""): ?>
                    <div class="success-message" role="status">
                        <?php echo htmlspecialchars(
                            $success, ENT_QUOTES, "UTF-8"
                        ); ?>
                    </div>
                <?php endif; ?>

                <!-- JavaScript validation message -->
                <div id="js-error" class="error-message"
                     role="alert" hidden></div>

                <form id="register-form" method="POST">

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                        maxlength="50"
                        value="<?php echo htmlspecialchars(
                            $username, ENT_QUOTES, "UTF-8"
                        ); ?>"
                        required>

                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name"
                        maxlength="100"
                        value="<?php echo htmlspecialchars(
                            $first_name, ENT_QUOTES, "UTF-8"
                        ); ?>"
                        required>

                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name"
                        maxlength="100"
                        value="<?php echo htmlspecialchars(
                            $last_name, ENT_QUOTES, "UTF-8"
                        ); ?>"
                        required>

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                        maxlength="255"
                        value="<?php echo htmlspecialchars(
                            $email, ENT_QUOTES, "UTF-8"
                        ); ?>"
                        required>

                    <label for="password">Password</label>
                    <input type="password" id="password"
                        name="password" required>

                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password"
                        name="confirm_password" required>

                    <label for="role">Role</label>
                    <select id="role" name="role" required>

                        <option value="">Select your role</option>

                        <option value="member"
                            <?php if ($role === "member") echo "selected"; ?>>
                            Member
                        </option>

                        <option value="librarian"
                            <?php if ($role === "librarian") echo "selected"; ?>>
                            Librarian
                        </option>

                    </select>

                    <label for="registration_code">Registration Code</label>
                    <input type="password" id="registration_code"
                        name="registration_code" required>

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
        <p>&copy; <?php echo date("Y"); ?> Maria's Municipal Library.</p>
    </footer>

    <!-- Form validation JavaScript -->
    <script src="js/validation.js"></script>

</body>
</html>
