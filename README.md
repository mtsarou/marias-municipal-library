## Registration Code Configuration

The system uses separate registration codes for Members
and Librarians to control role-based registration.

For security reasons, the actual registration code
configuration file is excluded from version control.

### Setup Instructions

1. Copy `config/registration_codes.example.php` to
   `config/registration_codes.php`.

2. Generate a registration code and its hash using PHP:

   ```bash
   php -r '$code = bin2hex(random_bytes(16)); echo "Code: " . $code . PHP_EOL; echo "Hash: " . password_hash($code, PASSWORD_DEFAULT) . PHP_EOL;'
   ```

3. Run the command twice to generate separate codes
   for the Member and Librarian roles.

4. Replace the corresponding hash placeholders in
   `config/registration_codes.php`.

5. Store the generated registration codes securely.

6. Use the appropriate registration code when
   registering a new user.

The registration codes must not be committed to GitHub.