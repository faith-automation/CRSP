<?php
session_start();
include 'db_connect.php'; 

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}


if (isset($_GET['id'])) {
    $resource_id = $_GET['id'];

    
    $delete_borrow_requests = "DELETE FROM borrow_requests WHERE item_id = ?";
    $stmt1 = $conn->prepare($delete_borrow_requests);
    $stmt1->bind_param("i", $resource_id);
    $stmt1->execute();
    $stmt1->close();

   
    $delete_resource = "DELETE FROM resources WHERE id = ?";
    $stmt2 = $conn->prepare($delete_resource);
    $stmt2->bind_param("i", $resource_id);

    if ($stmt2->execute()) {
        $_SESSION['message'] = "Resource deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete resource.";
    }

    $stmt2->close();
} else {
    $_SESSION['error'] = "No resource ID provided.";
}


header("Location: Adminmanage_resources.php");
exit();
?>


