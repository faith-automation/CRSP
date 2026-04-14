<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['item_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $item_condition = $_POST['item_condition'] ?? '';
    $availability = isset($_POST['availability']) ? 1 : 0;
    $user_id = $_SESSION['user_id'] ?? null;
    
    if (!$user_id) {
        die("Error: User not logged in.");
    }

    
    $image = null;
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); // Create directory if not exists
        }
        
        $image = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $sql = "INSERT INTO resources (name, description, category, item_condition, status, user_id, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssis", $name, $description, $category, $item_condition, $status, $user_id, $image);

    if ($stmt->execute()) {
        echo "Resource added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resource</title>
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
        <h2>Add a New Resource</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="item_name">Resource Name:</label>
            <input type="text" name="item_name" required class="form-control">
            
            <label for="description">Description:</label>
            <textarea name="description" required class="form-control"></textarea><br>
            
            <label for="category">Category:</label>
            <select name="category" class="form-select">
                <option value="Tools">Tools</option>
                <option value="Appliances">Appliances</option>
            </select><br>
            
            <label for="item_condition">Condition:</label>
            <textarea name="item_condition" required class="form-control"></textarea><br>

            <label for="availability">Availability:</label>
            <input type="checkbox" name="availability" value="1" checked> Available
            <br>
            <label for="image">Upload Image:</label>
            <input type="file" name="image" accept="image/*" class="form-control">
            <br>
            <button type="submit" class="btn btn-primary">Add Resource</button>
        </form>
    </div>
</body>
</html>










