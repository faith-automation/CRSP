<?php
session_start();
require 'db_connect.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch lender's listings
$query =  "SELECT id, name, category, item_condition, status FROM resources WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$listings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lender Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #008000; color: white; padding-top: 20px; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; }
        .sidebar a:hover { background: #006400; }
        .content { margin-left: 260px; padding: 20px; }
        .table th {
            background-color: #008000; /* Green table headers */
            color: white;
             }

    </style>
</head>
<body>
    
    <div class="sidebar">
        <h3 class="text-center">Lender Panel</h3>
        <a href="#">Dashboard</a>
        <a href="add_resource.php">Add Resource</a>
        <a href="lender_borrow_requests.php">Borrow Requests</a>
        <a href="messages.php"> Messages & Notifications </a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="content">
    <h2>My Listings</h2>
    <table class="table table-bordered ">
        <thead>
            <tr>
                <th>Resource Name</th>
                <th>Category</th>
                <th>Condition</th>
                <th>Status</th>
                <th>Actions</th> <!-- New Column -->
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $listings->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td><?= htmlspecialchars($row['item_condition']) ?></td>
                    <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
                    
                    <td>
                        <a href="edit_resource.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_resource.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this resource?');">Delete</a>
                    </td>

                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script>
    function updateUnreadMessages() {
        fetch("unread_messages.php")
            .then(response => response.text())
            .then(data => {
                document.getElementById("unread_count").innerHTML = data;
            });
    }

    setInterval(updateUnreadMessages, 5000); 
    updateUnreadMessages(); 
</script>
   

</body>
</html>







