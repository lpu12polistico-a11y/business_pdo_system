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

// Success/Error Messages
$success = "";
$error = "";

if (isset($_SESSION["success"])) {
    $success = $_SESSION["success"];
    unset($_SESSION["success"]);
}

if (isset($_SESSION["error"])) {
    $error = $_SESSION["error"];
    unset($_SESSION["error"]);
}

// Fetch business ideas with user information
try {

    $stmt = $pdo->query("
        SELECT 
            business_ideas.idea_id,
            business_ideas.business_name,
            business_ideas.category,
            business_ideas.description,
            business_ideas.capital_needed,
            business_ideas.last_updated,
            CONCAT(users.first_name, ' ', users.last_name) AS added_by
        FROM business_ideas
        INNER JOIN users 
            ON business_ideas.added_by = users.user_id
        ORDER BY business_ideas.idea_id DESC
    ");

    $ideas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Database Query Failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Business Ideas System</title>

    <link rel="stylesheet" href="style.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f9;
            padding:40px;
            color:#333;
        }

        .container{
            max-width:1300px;
            margin:auto;
        }

        /* HEADER */

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
            background:#fff;
            padding:25px;
            border-radius:14px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        .header h1{
            font-size:32px;
            color:#1e293b;
            margin-bottom:5px;
        }

        .header p{
            color:#64748b;
            font-size:15px;
        }

        /* BUTTONS */

        .btn-group{
            display:flex;
            gap:10px;
        }

        .btn{
            text-decoration:none;
            padding:11px 18px;
            border-radius:8px;
            font-size:14px;
            font-weight:bold;
            transition:0.3s ease;
            color:#fff;
        }

        .btn-add{
            background:#2563eb;
        }

        .btn-add:hover{
            background:#1d4ed8;
        }

        .btn-logout{
            background:#dc2626;
        }

        .btn-logout:hover{
            background:#b91c1c;
        }

        /* ALERT MESSAGES */

        .alert{
            padding:15px 18px;
            border-radius:10px;
            margin-bottom:20px;
            font-size:14px;
            font-weight:500;
        }

        .success{
            background:#dcfce7;
            color:#166534;
            border-left:5px solid #16a34a;
        }

        .error{
            background:#fee2e2;
            color:#991b1b;
            border-left:5px solid #dc2626;
        }

        /* TABLE */

        .table-container{
            background:#fff;
            padding:25px;
            border-radius:14px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:#1e293b;
            color:#fff;
        }

        th{
            padding:15px;
            text-align:left;
            font-size:14px;
        }

        td{
            padding:15px;
            border-bottom:1px solid #e5e7eb;
            font-size:14px;
            vertical-align:top;
        }

        tbody tr:hover{
            background:#f9fafb;
        }

        /* ACTION BUTTONS */

        .action-links a{
            text-decoration:none;
            padding:8px 12px;
            border-radius:6px;
            font-size:13px;
            font-weight:bold;
            margin-right:5px;
            transition:0.3s ease;
            display:inline-block;
        }

        .edit-btn{
            background:#facc15;
            color:#000;
        }

        .edit-btn:hover{
            background:#eab308;
        }

        .delete-btn{
            background:#ef4444;
            color:#fff;
        }

        .delete-btn:hover{
            background:#dc2626;
        }

        /* EMPTY MESSAGE */

        .empty-message{
            text-align:center;
            padding:30px;
            color:#777;
            font-style:italic;
        }

        /* RESPONSIVE */

        @media(max-width:768px){

            body{
                padding:20px;
            }

            .header{
                flex-direction:column;
                align-items:flex-start;
                gap:15px;
            }

            .btn-group{
                width:100%;
                flex-wrap:wrap;
            }

            .btn{
                width:100%;
                text-align:center;
            }

            table{
                min-width:900px;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <div class="header">

        <div>

            <h1>Business Ideas System</h1>

            <p>
                Logged in as
                <strong>
                    <?= isset($_SESSION["full_name"])
                        ? htmlspecialchars($_SESSION["full_name"])
                        : htmlspecialchars($_SESSION["username"]); ?>
                </strong>
            </p>

        </div>

        <div class="btn-group">

            <a href="add.php" class="btn btn-add">
                + Add New Record
            </a>

            <a href="auth/logout.php" class="btn btn-logout">
                Logout
            </a>

        </div>

    </div>

    <!-- SUCCESS MESSAGE -->

    <?php if (!empty($success)): ?>

        <div class="alert success">
            <?= htmlspecialchars($success); ?>
        </div>

    <?php endif; ?>

    <!-- ERROR MESSAGE -->

    <?php if (!empty($error)): ?>

        <div class="alert error">
            <?= htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>

    <!-- TABLE -->

    <div class="table-container">

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Business Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Capital Needed</th>
                    <th>Added By</th>
                    <th>Last Updated</th>
                    <th width="160">Actions</th>
                </tr>

            </thead>

            <tbody>

            <?php if (!empty($ideas)): ?>

                <?php foreach ($ideas as $idea): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($idea["idea_id"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($idea["business_name"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($idea["category"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($idea["description"]); ?>
                        </td>

                        <td>
                            ₱<?= number_format((float)$idea["capital_needed"], 2); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($idea["added_by"]); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($idea["last_updated"]); ?>
                        </td>

                        <td class="action-links">

                            <a 
                                href="edit.php?id=<?= htmlspecialchars($idea["idea_id"]); ?>"
                                class="edit-btn"
                            >
                                Edit
                            </a>

                            <a 
                                href="delete.php?id=<?= htmlspecialchars($idea["idea_id"]); ?>"
                                class="delete-btn"
                                onclick="return confirm('Are you sure you want to delete this record?');"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="8" class="empty-message">
                        No business records found.
                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>