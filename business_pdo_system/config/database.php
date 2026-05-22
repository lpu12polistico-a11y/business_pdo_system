<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Credentials
$host     = "127.0.0.1";
$dbname   = "business_pdo_system";
$username = "root";
$password = "";

try {

    // Create PDO Connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Enable PDO Exception Mode
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Set Default Fetch Mode
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    // Stop Execution if Connection Fails
    die("
        <div style='
            font-family: Arial, sans-serif;
            background:#fee2e2;
            color:#991b1b;
            padding:20px;
            margin:40px auto;
            width:90%;
            max-width:600px;
            border-radius:10px;
            text-align:center;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        '>

            <h2>Database Connection Failed</h2>

            <p>
                Unable to connect to the database.<br>
                Please check your configuration settings.
            </p>

            <small>
                Error: " . htmlspecialchars($e->getMessage()) . "
            </small>

        </div>
    ");
}
?>