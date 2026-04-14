<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $resource_id = $_GET['id'];

    // Check if the resource is in use
    $check_sql = "SELECT COUNT(*) AS count FROM borrow_requests WHERE item_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $resource_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['count'] > 0) {
        echo "Cannot delete: Resource is currently involved in a borrow request.";
    } else {
        // Proceed with deletion
        $delete_sql = "DELETE FROM resources WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $resource_id);

        if ($delete_stmt->execute()) {
            echo "Resource deleted successfully.";
        } else {
            echo "Error deleting resource.";
        }
    }
}
?>

