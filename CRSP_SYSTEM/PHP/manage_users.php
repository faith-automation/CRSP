<?php
session_start();
include 'db_connect.php';


if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}


$sql = "SELECT id, name, email, role FROM users"; 
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>        
    <header>
        <h1>Community Resource Sharing Platform</h1>
        <h2>Manage Resources</h2>
    
        <nav>
            <ul>
                <li>
                    <a href="admin_dashboard.php"> Dashboard</a>
                </li>
            </ul>
        </nav>
    </header>
    <br>
    <section>
   <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['role']; ?></td>
            <td>
                <a href="edit_user.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                <a href="delete_user.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    </section>
</body>
</html>

