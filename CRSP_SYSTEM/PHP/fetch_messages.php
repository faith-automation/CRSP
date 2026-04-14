<?php 
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in.");
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT m.*, u.name AS sender_name 
        FROM messages m 
        JOIN users u ON m.sender_id = u.id 
        WHERE m.receiver_id = ? OR m.sender_id = ? 
        ORDER BY m.timestamp ASC"; // Oldest messages first

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error: " . $conn->error);
}

$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<p>No messages found.</p>";
} else {
    while ($row = $result->fetch_assoc()) {
        $is_sender = ($row['sender_id'] == $user_id) ? "sent" : "received";
        echo "<div class='message $is_sender'><strong>{$row['sender_name']}:</strong> {$row['message_text']}</div>";
    }
}
?>





