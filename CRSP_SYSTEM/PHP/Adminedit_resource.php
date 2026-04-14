 <?php
session_start();
include 'db_connect.php'; 


if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}


if (!isset($_GET['id'])) {
    $_SESSION['error'] = "No resource ID provided.";
    header("Location: Adminmanage_resources.php");
    exit();
}

$resource_id = $_GET['id'];


$sql = "SELECT * FROM resources WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $resource_id);
$stmt->execute();
$result = $stmt->get_result();
$resource = $result->fetch_assoc();
$stmt->close();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    
    $update_sql = "UPDATE resources SET name=?, description=?, category=?, status=? WHERE id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssi", $name, $description, $category, $status, $resource_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['message'] = "Resource updated successfully.";
        header("Location: Adminmanage_resources.php");
        exit();
    } else {
        $_SESSION['error'] = "Failed to update resource.";
    }
    
    $update_stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <style>
        body {
            font-family: Arial, sans-serif; 
        }
        .header {
            background-color: #008000; 
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .header nav ul li a {
             color: white !important;   
             text-decoration: none;      
             font-weight: bold;        
        }

        .header nav ul li a:hover {
            color: #f0f0f0;  
            text-decoration: underline;
        }

    </style>
    <?php include 'header.php'; ?>
</head>
<body>
    <div class="container mt-5">
      
        <?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>'; unset($_SESSION['error']); } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Resource Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($resource['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required><?= htmlspecialchars($resource['description']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($resource['category']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="available" <?= ($resource['status'] == 'available') ? 'selected' : '' ?>>Available</option>
                    <option value="borrowed" <?= ($resource['status'] == 'borrowed') ? 'selected' : '' ?>>Borrowed</option>
                </select>
            </div>
            <button type="submit"  class="btn btn-primary" >Update Resource</button>
            <a href="Adminmanage_resources.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>


