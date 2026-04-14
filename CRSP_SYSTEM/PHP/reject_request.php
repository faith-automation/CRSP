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

    // Check if the request exists and belongs to the lender
    $check_sql = "SELECT borrower_id FROM borrow_requests WHERE id = ? AND lender_id = ? AND status = 'pending'";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $request_id, $lender_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $borrower_id = $row['borrower_id'];

        // Reject the request by updating the status
        $update_sql = "UPDATE borrow_requests SET status = 'rejected' WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $request_id);

        if ($update_stmt->execute()) {
            // Insert notification for the borrower
            $message = "Your borrow request has been rejected by User ID: " . $lender_id;
            $insert_notification = "INSERT INTO notifications (user_id, sender_id, message, timestamp) VALUES (?, ?, ?, NOW())";
            $notif_stmt = $conn->prepare($insert_notification);
            $notif_stmt->bind_param("iis", $borrower_id, $lender_id, $message);

            if ($notif_stmt->execute()) {
                $_SESSION['message'] = "Request rejected successfully. Borrower has been notified.";
            } else {
                $_SESSION['error'] = "Failed to send notification: " . $conn->error;
            }

            $notif_stmt->close();
        } else {
            $_SESSION['error'] = "Failed to reject request.";
        }

        $update_stmt->close();
    } else {
        $_SESSION['error'] = "Invalid request or already processed.";
    }

    $check_stmt->close();
    $conn->close();

    header("Location: lender_borrow_requests.php");
    exit();
} else {
    $_SESSION['error'] = "No request ID provided.";
    header("Location: lender_borrow_requests.php");
    exit();
}
?>


