<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "../config/database.php";

$message = "";

// Handle Login Request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Validate Input
    if (!empty($username) && !empty($password)) {

        try {

            $stmt = $pdo->prepare("
                SELECT * 
                FROM users 
                WHERE username = ?
            ");

            $stmt->execute([$username]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify Password
            if ($user && password_verify($password, $user["password"])) {

                $_SESSION["user_id"]   = $user["user_id"];
                $_SESSION["username"]  = $user["username"];
                $_SESSION["full_name"] = $user["first_name"] . " " . $user["last_name"];

                header("Location: ../index.php");
                exit();

            } else {
                $message = "Invalid username or password.";
            }

        } catch (PDOException $e) {
            $message = "Database error: " . $e->getMessage();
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

    <title>User Login</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(to right, #1e3a8a, #2563eb);
            padding:20px;
        }

        .login-container{
            width:100%;
            max-width:420px;
            background:#fff;
            padding:40px;
            border-radius:14px;
            box-shadow:0 8px 25px rgba(0,0,0,0.15);
        }

        .login-container h2{
            font-size:32px;
            color:#1e293b;
            margin-bottom:10px;
            text-align:center;
        }

        .subtitle{
            text-align:center;
            color:#64748b;
            margin-bottom:25px;
            font-size:14px;
        }

        .success{
            background:#dcfce7;
            color:#166534;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px;
            text-align:center;
            font-size:14px;
        }

        .error{
            background:#fee2e2;
            color:#991b1b;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px;
            text-align:center;
            font-size:14px;
        }

        .form-group{
            margin-bottom:18px;
        }

        .form-group label{
            display:block;
            margin-bottom:6px;
            font-weight:bold;
            color:#334155;
            font-size:14px;
        }

        .form-group input{
            width:100%;
            padding:12px 14px;
            border:1px solid #cbd5e1;
            border-radius:8px;
            font-size:15px;
            transition:0.3s ease;
        }

        .form-group input:focus{
            border-color:#2563eb;
            outline:none;
            box-shadow:0 0 0 3px rgba(37,99,235,0.15);
        }

        .login-btn{
            width:100%;
            padding:13px;
            background:#2563eb;
            color:#fff;
            border:none;
            border-radius:8px;
            font-size:15px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s ease;
        }

        .login-btn:hover{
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

<div class="login-container">

    <h2>Welcome Back</h2>

    <p class="subtitle">
        Login to access the Business Ideas Management System.
    </p>

    <!-- SUCCESS MESSAGE -->
    <?php if (isset($_SESSION["success"])): ?>

        <div class="success">
            <?= htmlspecialchars($_SESSION["success"]); ?>
        </div>

        <?php unset($_SESSION["success"]); ?>

    <?php endif; ?>

    <!-- ERROR MESSAGE -->
    <?php if (!empty($message)): ?>

        <div class="error">
            <?= htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <!-- LOGIN FORM -->
    <form method="POST">

        <div class="form-group">
            <label>Username</label>

            <input 
                type="text" 
                name="username" 
                placeholder="Enter your username"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>

            <input 
                type="password" 
                name="password" 
                placeholder="Enter your password"
                required
            >
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

    <p class="footer-text">
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</div>

</body>
</html>