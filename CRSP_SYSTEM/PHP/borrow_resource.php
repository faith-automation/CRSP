<?php
session_start();
include 'db_connect.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);


if (!isset($_SESSION['user_id'])) {
    die("Error: You must be logged in to borrow an item.");
}


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No item selected for borrowing.");
}

$borrower_id = $_SESSION['user_id'];
$item_id = $_GET['id'];


$stmt = $conn->prepare("SELECT user_id FROM resources WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();
$resource = $result->fetch_assoc();

if (!$resource) {
    die("Error: Item not found.");
}

$lender_id = $resource['user_id'];


$stmt = $conn->prepare("INSERT INTO borrow_requests (borrower_id, lender_id, item_id, status) VALUES (?, ?, ?, 'pending')");
$stmt->bind_param("iii", $borrower_id, $lender_id, $item_id);

if ($stmt->execute()) {

    $notif_stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $notif_msg = "User ID $borrower_id has requested to borrow your item.";
    $notif_stmt->bind_param("is", $lender_id, $notif_msg);
    $notif_stmt->execute();
    
    header("Location: available_resource.php?success=1");
    exit();
} else {
    die("Database Error: " . $stmt->error);
}
?>
