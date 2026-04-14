<?php
session_start();
include 'db_connect.php'; 


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: available_resources.php"); 
    exit();
}

$resource_id = $_GET['id'];


$sql = "SELECT id, name, description, category, item_condition, status, image FROM resources WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $resource_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Error: Resource not found.";
    exit();
}

$resource = $result->fetch_assoc();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $item_condition = $_POST['item_condition'];
    $status = $_POST['status'];
    
    // Handle Image Upload
    $image = $resource['image']; // Default to existing image
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $image = basename($_FILES['image']['name']);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    }

    // Update resource in database
    $update_sql = "UPDATE resources SET name=?, description=?, category=?, item_condition=?, status=?, image=? WHERE id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssssi", $name, $description, $category, $item_condition, $status, $image, $resource_id);
    
    if ($update_stmt->execute()) {
        echo "Resource updated successfully!";
    } else {
        echo "Error updating resource: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
      <header>
        <div class="container">
            <h1>Community Resource Sharing Platform</h1>
            <nav>
                <ul>
                    <li><a href="manage_resources.php"> Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="container mt-5">
        <h2>Edit Resource</h2>
        <form action="edit_resource.php?id=<?= $resource_id ?>" method="POST" enctype="multipart/form-data">
            <label for="name">Resource Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($resource['name']) ?>" required><br>

            <label for="description">Description:</label>
            <textarea name="description" required><?= htmlspecialchars($resource['description']) ?></textarea><br>

            <label for="category">Category:</label>
            <select name="category">
                <option value="Tools" <?= $resource['category'] == 'Tools' ? 'selected' : '' ?>>Tools</option>
                <option value="Appliances" <?= $resource['category'] == 'Appliances' ? 'selected' : '' ?>>Appliances</option>
            </select><br>

            <label for="item_condition">Item Condition:</label>
            <textarea name="item_condition" required><?= htmlspecialchars($resource['item_condition']) ?></textarea><br>

            <label for="status">Status:</label>
            <select name="status">
                <option value="Available" <?= $resource['status'] == 'Available' ? 'selected' : '' ?>>Available</option>
                <option value="Borrowed" <?= $resource['status'] == 'Borrowed' ? 'selected' : '' ?>>Borrowed</option>
            </select><br>

            <label for="image">Upload New Image (optional):</label>
            <input type="file" name="image" accept="image/*">
            <p>Current Image: <?= $resource['image'] ?></p>

            <button type="submit" class="btn btn-primary">Update Resource</button>
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?>
