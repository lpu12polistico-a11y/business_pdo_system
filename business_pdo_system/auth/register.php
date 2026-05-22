<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "../config/database.php";
$message = "";

// Handle Registration
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST["first_name"]);
    $last_name  = trim($_POST["last_name"]);
    $address    = trim($_POST["address"]);
    $age        = trim($_POST["age"]);
    $username   = trim($_POST["username"]);
    $password   = $_POST["password"];

    // Validate Inputs
    if (
        !empty($first_name) &&
        !empty($last_name) &&
        !empty($address) &&
        !empty($age) &&
        !empty($username) &&
        !empty($password)
    ) {

        // Hash Password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {

            $stmt = $pdo->prepare("
                INSERT INTO users 
                (
                    first_name,
                    last_name,
                    address,
                    age,
                    username,
                    password
                )
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $first_name,
                $last_name,
                $address,
                $age,
                $username,
                $hashed_password
            ]);

            $_SESSION["success"] = "Registration successful. You may now login.";

            header("Location: login.php");
            exit();

        } catch (PDOException $e) {

            $message = "Username already exists. Please try another username.";
        }

    } else {

        $message = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Registration</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg, #1e3a8a, #2563eb);
            padding:20px;
        }

        .form-container{
            width:100%;
            max-width:500px;
            background:#ffffff;
            padding:40px;
            border-radius:16px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
        }

        .form-container h2{
            text-align:center;
            font-size:32px;
            color:#1e293b;
            margin-bottom:10px;
        }

        .subtitle{
            text-align:center;
            color:#64748b;
            margin-bottom:25px;
            font-size:14px;
        }

        .error{
            background:#fee2e2;
            color:#991b1b;
            padding:12px;
            border-radius:8px;
            margin-bottom:18px;
            text-align:center;
            font-size:14px;
        }

        .input-group{
            margin-bottom:18px;
        }

        .input-group label{
            display:block;
            margin-bottom:6px;
            font-size:14px;
            font-weight:bold;
            color:#334155;
        }

        .input-group input{
            width:100%;
            padding:12px 14px;
            border:1px solid #cbd5e1;
            border-radius:8px;
            font-size:15px;
            transition:0.3s ease;
        }

        .input-group input:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 3px rgba(37,99,235,0.15);
        }

        .register-btn{
            width:100%;
            padding:13px;
            border:none;
            border-radius:8px;
            background:#2563eb;
            color:#fff;
            font-size:15px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s ease;
        }

        .register-btn:hover{
            background:#1d4ed8;
        }

        .footer-text{
            text-align:center;
            margin-top:20px;
            font-size:14px;
            color:#475569;
        }

        .footer-text a{
            color:#2563eb;
            text-decoration:none;
            font-weight:bold;
        }

        .footer-text a:hover{
            text-decoration:underline;
        }

    </style>

</head>

<body>

<div class="form-container">

    <h2>Create Account</h2>

    <p class="subtitle">
        Register first before accessing the Business Ideas Management System
    </p>

    <!-- ERROR MESSAGE -->
    <?php if (!empty($message)): ?>

        <div class="error">
            <?= htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <!-- REGISTRATION FORM -->
    <form method="POST">

        <div class="input-group">
            <label>First Name</label>

            <input 
                type="text" 
                name="first_name" 
                placeholder="Enter your first name"
                required
            >
        </div>

        <div class="input-group">
            <label>Last Name</label>

            <input 
                type="text" 
                name="last_name" 
                placeholder="Enter your last name"
                required
            >
        </div>

        <div class="input-group">
            <label>Address</label>

            <input 
                type="text" 
                name="address" 
                placeholder="Enter your address"
                required
            >
        </div>

        <div class="input-group">
            <label>Age</label>

            <input 
                type="number" 
                name="age" 
                placeholder="Enter your age"
                required
            >
        </div>

        <div class="input-group">
            <label>Username</label>

            <input 
                type="text" 
                name="username" 
                placeholder="Create a username"
                required
            >
        </div>

        <div class="input-group">
            <label>Password</label>

            <input 
                type="password" 
                name="password" 
                placeholder="Create a password"
                required
            >
        </div>

        <button type="submit" class="register-btn">
            Register
        </button>

    </form>

    <p class="footer-text">
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

</div>

</body>
</html>