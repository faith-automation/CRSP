<?php
session_start();
include 'db_connect.php'; 


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $request_id = $_GET['id'];
    $lender_id = $_SESSION['user_id']; 

    
    $check_sql = "SELECT * FROM borrow_requests WHERE id = ? AND lender_id = ? AND status = 'approved'";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $request_id, $lender_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        
        $update_sql = "UPDATE borrow_requests SET status = 'returned' WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $request_id);

        if ($update_stmt->execute()) {
            $_SESSION['message'] = "Item successfully marked as returned.";
        } else {
            $_SESSION['error'] = "Failed to mark item as returned.";
        }
    } else {
        $_SESSION['error'] = "Invalid request or item is not approved for return.";
    }

    $check_stmt->close();
    $update_stmt->close();
    $conn->close();

    header("Location: lender_borrow_requests.php"); 
    exit();
} else {
    $_SESSION['error'] = "No request ID provided.";
    header("Location: lender_borrow_requests.php");
    exit();
}
?>

