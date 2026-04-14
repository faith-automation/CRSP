<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    die("Access denied.");
}

if (!isset($_GET['id'])) {
    die("User ID is missing.");
}

$user_id = $_GET['id'];

$user_stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

if (!$user) {
    die("User not found.");
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $update_stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
    $update_stmt->bind_param("sssi", $name, $email, $role, $user_id);

    if ($update_stmt->execute()) {
        echo "<script>alert('User updated successfully!'); window.location='manage_users.php';</script>";
    } else {
        echo "<script>alert('Error updating user.');</script>";
    }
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
    
        <h2>Community Resource Sharing Platform</h2>
    
        <nav>
            <ul>
                <li>
                    <a href="manage_users.php">Manage users</a><br>
                </li>
            </ul>
        </nav>
    </header>
    <br>
    <section>


<h2>Edit User</h2>
<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br>

    <label>Role:</label>
   <select name="role">
    <option value="borrower" <?= $user['role'] == 'borrower' ? 'selected' : '' ?>>Borrower</option>
    <option value="lender" <?= $user['role'] == 'lender' ? 'selected' : '' ?>>Lender</option>
    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
</select>

    </select><br>

    <button type="submit">Update User</button>
</form>
</section>

</body>
</html>
