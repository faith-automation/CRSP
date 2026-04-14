<?php
session_start();
require 'db_connect.php';

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT message FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY timestamp DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row['message'];
}
echo json_encode($notifications);
?>

