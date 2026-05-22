<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "config/database.php";

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit();
}

// Check if ID exists
if (isset($_GET["id"]) && !empty($_GET["id"])) {

    $id = $_GET["id"];

    try {

        // Prepare Delete Statement
        $stmt = $pdo->prepare("
            DELETE FROM business_ideas
            WHERE idea_id = ?
        ");

        // Execute Query
        $stmt->execute([$id]);

        // Optional Success Message
        $_SESSION["success"] = "Business idea record deleted successfully.";

    } catch (PDOException $e) {

        // Optional Error Message
        $_SESSION["error"] = "Failed to delete the record.";
    }

} else {

    $_SESSION["error"] = "Invalid record selected.";
}

// Redirect Back to Homepage
header("Location: index.php");
exit();
?>