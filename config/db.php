<?php

/**
 * Manages the connection to the municipal library database.
 */
class Database {

    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "municipal_library";
    private $connection = null;

    /**
     * Establishes and returns the database connection.
     *
     * @return mysqli The active database connection.
     */
    public function getConnection() {

        if ($this->connection === null) {

            // Enable MySQLi exception reporting
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            try {
                // Create database connection
                $this->connection = new mysqli(
                    $this->host,
                    $this->username,
                    $this->password,
                    $this->database
                );

                // Set character encoding
                $this->connection->set_charset("utf8mb4");

            } catch (mysqli_sql_exception $e) {

                // Log the technical error
                error_log($e->getMessage());

                http_response_code(500);
                exit("Database connection failed.");
            }
        }

        return $this->connection;
    }
}

// Create database object
$db = new Database();

// Retrieve database connection
$conn = $db->getConnection();