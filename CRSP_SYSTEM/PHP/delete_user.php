<?php
session_start();
include 'db_connect.php';

// Ensure the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    die("Access denied.");
}

// Check if the user ID is provided
if (!isset($_GET['id'])) {
    die("User ID is missing.");
}

$user_id = $_GET['id'];

// Prevent admin from deleting themselves
if ($user_id == $_SESSION['admin_id']) {
    die("<script>alert('You cannot delete your own account!'); window.location='manage_users.php';</script>");
}

// Check if the user exists
$user_check_stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
$user_check_stmt->bind_param("i", $user_id);
$user_check_stmt->execute();
$user_result = $user_check_stmt->get_result();

if ($user_result->num_rows == 0) {
    die("<script>alert('User not found!'); window.location='manage_users.php';</script>");
}

// Delete related borrow requests to prevent foreign key constraint issues
$delete_borrows_stmt = $conn->prepare("DELETE FROM borrow_requests WHERE borrower_id = ? OR lender_id = ?");
$delete_borrows_stmt->bind_param("ii", $user_id, $user_id);
$delete_borrows_stmt->execute();

// Delete related messages
$delete_messages_stmt = $conn->prepare("DELETE FROM messages WHERE sender_id = ? OR receiver_id = ?");
$delete_messages_stmt->bind_param("ii", $user_id, $user_id);
$delete_messages_stmt->execute();

// Delete related notifications
$delete_notifications_stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
$delete_notifications_stmt->bind_param("i", $user_id);
$delete_notifications_stmt->execute();

// Finally, delete the user
$delete_user_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$delete_user_stmt->bind_param("i", $user_id);

if ($delete_user_stmt->execute()) {
    echo "<script>alert('User deleted successfully!'); window.location='manage_users.php';</script>";
} else {
    echo "<script>alert('Error deleting user.'); window.location='manage_users.php';</script>";
}

