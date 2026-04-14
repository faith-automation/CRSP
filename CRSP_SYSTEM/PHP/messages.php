<?php
session_start();
require 'db_connect.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user role (borrower or lender)
$role_query = "SELECT role FROM users WHERE id = ?";
$role_stmt = $conn->prepare($role_query);
$role_stmt->bind_param("i", $user_id);
$role_stmt->execute();
$role_result = $role_stmt->get_result();
$user_role = $role_result->fetch_assoc()['role'];


$dashboard_url = ($user_role === 'lender') ? "manage_resources.php" : "borrower_dashboard.php";


$messages_query = "SELECT m.*, u.name AS sender_name 
                   FROM messages m 
                   JOIN users u ON m.sender_id = u.id 
                   WHERE m.receiver_id = ? OR m.sender_id = ? 
                   ORDER BY m.timestamp DESC";
$stmt = $conn->prepare($messages_query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$messages_result = $stmt->get_result();  // Store the result here


$update_query = "UPDATE messages SET is_read = 1 WHERE receiver_id = ?";
$update_stmt = $conn->prepare($update_query);
$update_stmt->bind_param("i", $user_id);
$update_stmt->execute();


$count_query = "SELECT COUNT(*) AS unread_count FROM messages WHERE receiver_id = ? AND is_read = 0";
$count_stmt = $conn->prepare($count_query);
$count_stmt->bind_param("i", $user_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$unread_count = $count_result->fetch_assoc()['unread_count'];  // Ensure variable is defined here

// Fetch notifications for the user
$notifications_query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY timestamp DESC";
$notif_stmt = $conn->prepare($notifications_query);
$notif_stmt->bind_param("i", $user_id);
$notif_stmt->execute();
$notifications_result = $notif_stmt->get_result();  // Store notifications result

// Mark notifications as read
$update_notif_query = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
$update_notif_stmt = $conn->prepare($update_notif_query);
$update_notif_stmt->bind_param("i", $user_id);
$update_notif_stmt->execute();

// Get unread notifications count
$count_notif_query = "SELECT COUNT(*) AS unread_notif FROM notifications WHERE user_id = ? AND is_read = 0";
$count_notif_stmt = $conn->prepare($count_notif_query);
$count_notif_stmt->bind_param("i", $user_id);
$count_notif_stmt->execute();
$count_notif_result = $count_notif_stmt->get_result();
$unread_notif = $count_notif_result->fetch_assoc()['unread_notif'];  // Ensure variable is defined here

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages & Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body { font-family: Arial, sans-serif; font-size: 14px; }
    .container { max-width: 800px; margin: 20px auto; }

    .message-box, .notification-box {
        background: #f8f9fa;
        padding: 6px 10px;
        border-radius: 4px;
        margin-bottom: 6px;
        font-size: 13px;
        line-height: 1.2;
    }

    .message-box small,
    .notification-box small {
        font-size: 11px;
    }

    .send-message-box { 
        background: white; 
        padding: 6px 10px; 
        border-radius: 4px; 
        border: 1px solid #008000; 
        margin-top: 10px;
        font-size: 13px;
    }

    .btn-send { 
        background: #008000; 
        color: white; 
        padding: 6px 12px;
        font-size: 13px;
    }

    textarea.form-control { 
        resize: none;
        height: 50px;
        font-size: 13px;
    }

    input.form-control {
        font-size: 13px;
        padding: 5px 8px;
    }

    label.form-label {
        font-size: 13px;
    }

    h4 {
        font-size: 17px;
        margin-top: 15px;
        margin-bottom: 8px;
    }

    h2 {
        font-size: 20px;
        margin-bottom: 15px;
    }

    .scroll-area {
        max-height: 250px;
        overflow-y: auto;
        border: 1px solid #ccc;
        border-radius: 4px;
        padding: 6px;
        background-color: #fff;
        margin-bottom: 10px;
    }
</style>

</head>
<body>
    <div class="container">
        <h2 class="text-center text-success">Messages & Notifications</h2>
        
        <div class="text-center mt-3">
            <a href="<?= $dashboard_url ?>" class="btn btn-primary">Dashboard</a>
        </div>

        
        <h4>Messages (Unread: <span class="badge bg-danger"><?= $unread_count ?></span>)</h4>
<div class="scroll-area">
<?php while ($row = $messages_result->fetch_assoc()): ?>
    <div class="message-box" style="background-color: <?= ($row['sender_id'] == $user_id) ? '#d1e7dd' : '#f8d7da'; ?>;">
        <?php if ($row['sender_id'] == $user_id): ?>
            <strong>You (ID: <?= htmlspecialchars($row['sender_id']) ?>) sent:</strong>  
        <?php else: ?>
            <strong>From: <?= htmlspecialchars($row['sender_name']) ?> (ID: <?= htmlspecialchars($row['sender_id']) ?>)</strong>
        <?php endif; ?>
        <p><?= htmlspecialchars($row['message']) ?></p>
        <small class="text-muted">Sent on: <?= htmlspecialchars($row['timestamp']) ?></small>
    </div>
<?php endwhile; ?>
</div>
      <h4>Notifications (Unread: <span class="badge bg-warning"><?= $unread_notif ?></span>)</h4>
<div class="scroll-area">
<?php while ($row = $notifications_result->fetch_assoc()): ?>
    <div class="notification-box">
        <p><?= htmlspecialchars($row['message']) ?></p>
        <small class="text-muted">Received on: <?= htmlspecialchars($row['timestamp']) ?></small>
    </div>
<?php endwhile; ?>
</div>

        <h4>Send a Message</h4>
        <div class="send-message-box">
            <form action="send_message.php" method="POST">
                <div class="mb-3">
                    <label for="receiver_id" class="form-label">Recipient ID:</label>
                    <input type="number" name="receiver_id" id="receiver_id" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message:</label>
                    <textarea name="message" id="message" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-send">Send</button>
            </form>
        </div>
    </div>
</body>
</html>

  


