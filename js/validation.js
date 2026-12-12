
// Wait until the HTML document has loaded
document.addEventListener("DOMContentLoaded", function () {

    const registerForm = document.getElementById("register-form");
    const loginForm = document.getElementById("login-form");

    /**
     * Displays a validation error message.
     * @param {string} message
     * @param {HTMLElement} field
     */
    function showError(message, field) {
        const errorBox = document.getElementById("js-error");

        errorBox.textContent = message;
        errorBox.hidden = false;

        field.focus();
    }

    /**
     * Clears the previous validation error.
     */
    function clearError() {
        const errorBox = document.getElementById("js-error");

        errorBox.textContent = "";
        errorBox.hidden = true;
    }

    /**
     * Validates an email address.
     * @param {string} email
     * @returns {boolean}
     */
    function isValidEmail(email) {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        return emailPattern.test(email);
    }

    // Registration form validation
    if (registerForm) {

        registerForm.noValidate = true;

        registerForm.addEventListener("submit", function (event) {

            clearError();

            const username = document.getElementById("username");
            const firstName = document.getElementById("first_name");
            const lastName = document.getElementById("last_name");
            const email = document.getElementById("email");
            const password = document.getElementById("password");
            const confirmPassword = document.getElementById("confirm_password");
            const role = document.getElementById("role");
            const registrationCode = document.getElementById("registration_code");

            const requiredFields = [
                username,
                firstName,
                lastName,
                email,
                password,
                confirmPassword,
                role,
                registrationCode
            ];

            // Check required fields
            for (const field of requiredFields) {
                if (field.value.trim() === "") {
                    event.preventDefault();
                    showError("Please fill in all fields.", field);
                    return;
                }
            }

            // Validate username
            const usernamePattern = /^[a-zA-Z0-9_]{3,50}$/;

            if (!usernamePattern.test(username.value.trim())) {
                event.preventDefault();
                showError(
                    "Username must be 3-50 characters long and contain only letters, numbers or underscores.",
                    username
                );
                return;
            }

            // Validate first name
            if (firstName.value.trim().length > 100) {
                event.preventDefault();
                showError(
                    "First name must not exceed 100 characters.",
                    firstName
                );
                return;
            }

            // Validate last name
            if (lastName.value.trim().length > 100) {
                event.preventDefault();
                showError(
                    "Last name must not exceed 100 characters.",
                    lastName
                );
                return;
            }

            // Validate email length and format
            if (email.value.trim().length > 255 ||
                !isValidEmail(email.value.trim())) {

                event.preventDefault();
                showError("Please enter a valid email address.", email);
                return;
            }

            // Validate password length in bytes
            const passwordLength = new TextEncoder()
                .encode(password.value).length;

            if (passwordLength < 8) {
                event.preventDefault();
                showError(
                    "Password must be at least 8 bytes long.",
                    password
                );
                return;
            }

            if (passwordLength > 72) {
                event.preventDefault();
                showError(
                    "Password must not exceed 72 bytes.",
                    password
                );
                return;
            }

            // Check password confirmation
            if (password.value !== confirmPassword.value) {
                event.preventDefault();
                showError(
                    "Passwords do not match.",
                    confirmPassword
                );
                return;
            }

            // Validate selected role
            if (role.value !== "member" &&
                role.value !== "librarian") {

                event.preventDefault();
                showError("Please select a valid role.", role);
                return;
            }
        });
    }

    // Login form validation
    if (loginForm) {

        loginForm.noValidate = true;

        loginForm.addEventListener("submit", function (event) {

            clearError();

            const email = document.getElementById("email");
            const password = document.getElementById("password");

            // Check required fields
            if (email.value.trim() === "") {
                event.preventDefault();
                showError("Please enter your email address.", email);
                return;
            }

            if (password.value === "") {
                event.preventDefault();
                showError("Please enter your password.", password);
                return;
            }

            // Validate email address
            if (email.value.trim().length > 255 ||
                !isValidEmail(email.value.trim())) {

                event.preventDefault();
                showError("Please enter a valid email address.", email);
                return;
            }
        });
    }
});
