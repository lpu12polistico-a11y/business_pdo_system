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

// Validate ID
if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = $_GET["id"];

// Fetch Existing Record
try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM business_ideas
        WHERE idea_id = ?
    ");

    $stmt->execute([$id]);

    $idea = $stmt->fetch(PDO::FETCH_ASSOC);

    // Redirect if record not found
    if (!$idea) {
        header("Location: index.php");
        exit();
    }

} catch (PDOException $e) {

    die("Error fetching record: " . $e->getMessage());
}

$message = "";

// Handle Update Request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $business_name  = trim($_POST["business_name"]);
    $category       = trim($_POST["category"]);
    $description    = trim($_POST["description"]);
    $capital_needed = trim($_POST["capital_needed"]);

    // Validate Inputs
    if (
        !empty($business_name) &&
        !empty($category) &&
        !empty($description) &&
        !empty($capital_needed)
    ) {

        try {

            $stmt = $pdo->prepare("
                UPDATE business_ideas
                SET
                    business_name = ?,
                    category = ?,
                    description = ?,
                    capital_needed = ?
                WHERE idea_id = ?
            ");

            $stmt->execute([
                $business_name,
                $category,
                $description,
                $capital_needed,
                $id
            ]);

            $_SESSION["success"] = "Business idea updated successfully.";

            header("Location: index.php");
            exit();

        } catch (PDOException $e) {

            $message = "Failed to update the record.";
        }

    } else {

        $message = "Please complete all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Business Idea</title>

    <link rel="stylesheet" href="style.css">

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
            max-width:550px;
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

        .input-group input,
        .input-group textarea{
            width:100%;
            padding:12px 14px;
            border:1px solid #cbd5e1;
            border-radius:8px;
            font-size:15px;
            transition:0.3s ease;
        }

        .input-group textarea{
            min-height:120px;
            resize:vertical;
        }

        .input-group input:focus,
        .input-group textarea:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 3px rgba(37,99,235,0.15);
        }

        .update-btn{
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

        .update-btn:hover{
            background:#1d4ed8;
        }

        .back-link{
            text-align:center;
            margin-top:20px;
            font-size:14px;
        }

        .back-link a{
            color:#2563eb;
            text-decoration:none;
            font-weight:bold;
        }

        .back-link a:hover{
            text-decoration:underline;
        }

    </style>

</head>

<body>

<div class="form-container">

    <h2>Update Business Idea</h2>

    <p class="subtitle">
        Edit and update the selected business idea record
    </p>

    <!-- ERROR MESSAGE -->
    <?php if (!empty($message)): ?>

        <div class="error">
            <?= htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <!-- UPDATE FORM -->
    <form method="POST">

        <div class="input-group">
            <label>Business Name</label>

            <input 
                type="text"
                name="business_name"
                value="<?= htmlspecialchars($idea["business_name"]); ?>"
                required
            >
        </div>

        <div class="input-group">
            <label>Category</label>

            <input 
                type="text"
                name="category"
                value="<?= htmlspecialchars($idea["category"]); ?>"
                required
            >
        </div>

        <div class="input-group">
            <label>Description</label>

            <textarea 
                name="description"
                required
            ><?= htmlspecialchars($idea["description"]); ?></textarea>
        </div>

        <div class="input-group">
            <label>Capital Needed</label>

            <input 
                type="number"
                step="0.01"
                name="capital_needed"
                value="<?= htmlspecialchars($idea["capital_needed"]); ?>"
                required
            >
        </div>

        <button type="submit" class="update-btn">
            Update Record
        </button>

    </form>

    <div class="back-link">
        <a href="index.php">← Back to Homepage</a>
    </div>

</div>

</body>
</html>