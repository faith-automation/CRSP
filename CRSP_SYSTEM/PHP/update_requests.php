<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'lender') {
    header("Location: ../PHP/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];

    // Update borrow request status
    $sql = "UPDATE borrow_requests SET status = '$status' WHERE id = $request_id";

    if (mysqli_query($conn, $sql)) {
        header("Location: lender_borrow_requests.php");
        exit();
    } else {
        echo "Error updating request: " . mysqli_error($conn);
    }
}
?>
