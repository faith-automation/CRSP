<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $borrower_id = $_SESSION['user_id'];
    $item_id = $_POST['item_id'];

    
    $stmt = $conn->prepare("SELECT user_id FROM resources WHERE id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $resource = $result->fetch_assoc();
    $lender_id = $resource['user_id'];

    
    $stmt = $conn->prepare("INSERT INTO borrow_requests (borrower_id, lender_id, item_id) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $borrower_id, $lender_id, $item_id);
    
    if ($stmt->execute()) {
        
        $notif_msg = "User ID $borrower_id has requested to borrow your item.";
        $notif_stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $notif_stmt->bind_param("is", $lender_id, $notif_msg);
        $notif_stmt->execute();

        $success_message = "Borrow request sent successfully!";
    } else {
        $error_message = "Error processing request.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Resource</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container-content {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
        }
        .intro {
            background-color: #f0fff0;
            padding: 15px;
            border: 1px solid #c3e6cb;
            color: #155724;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        form select, form button {
            display: block;
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            border-radius: 5px;
        }
        button {
            background-color: #008000;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #006400;
        }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Community Resource Sharing Platform</h1>
            <nav>
                <ul>
                    <li><a href="borrower_dashboard.php">Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container-content">
        <div class="intro">
            <h2>Borrow a Resource</h2>
            <p>Browse through the available tools and appliances, then request for temporary use. Your request will be sent to the resources' lender for approval.</p>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="message success"><?= $success_message ?></div>
        <?php elseif (isset($error_message)): ?>
            <div class="message error"><?= $error_message ?></div>
        <?php endif; ?>

        <form method="POST" action="borrow.php">
            <label for="item_id"><strong>Select an Available Item:</strong></label>
            <select name="item_id" required>
                <option value="">-- Choose an Item --</option>
                <?php
                $query = "SELECT * FROM resources WHERE status = 'available'";
                $result = $conn->query($query);
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']} - ({$row['category']})</option>";
                }
                ?>
            </select>
            <button type="submit">Request to Borrow</button>
        </form>
    </div>
</body>
</html>







