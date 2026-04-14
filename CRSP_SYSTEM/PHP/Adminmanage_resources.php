<?php
session_start();
include 'db_connect.php'; 


if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}


$sql = "SELECT r.id, r.name AS resource_name, r.description, r.category, r.status, u.name AS lender_name 
        FROM resources r 
        JOIN users u ON r.user_id = u.id 
        ORDER BY r.status ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Resources - Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../CSS/styles.css">
</head>
<body>
     <?php include 'header.php'; ?><br>
      <h3 class="text-center">Manage Resources</h2>
        <div class="container mt-5">
            <table class="table-bordered">
                <thead class="text-center">
                    <tr>
                        <th>#</th>
                        <th>Resource Name</th>
                        <th>Lender Name</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['resource_name']) ?></td>
                            <td><?= htmlspecialchars($row['lender_name']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td>
                                <a href="Adminedit_resource.php?id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
                                <a href="Admindelete_resource.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    
</body>
</html>

<?php
$conn->close();
?>


          