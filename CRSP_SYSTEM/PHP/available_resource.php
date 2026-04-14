<?php
session_start();
include 'db_connect.php';


$sql = "SELECT id, name, description, category, image FROM resources WHERE status = 'available'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Resources</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
        }
        .container {
            max-width: 1100px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .header {
            background-color: #008000;
            color: white;
            padding: 2px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .header nav ul {
            list-style: none;
            padding: 0;
        }

        .header nav ul li {
            display: inline;
            margin-right: 15px;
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

        .resource-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .resource-card {
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            width: 300px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
            text-align: left;
        }

        .resource-card:hover {
            transform: translateY(-5px);
        }

        .resource-card h4 {
            color: #008000;
        }

        .resource-img {
            max-width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .btn {
            display: inline-block;
            background-color: #008000;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.2s ease;
        }

        .btn:hover {
            background-color: #006400;
        }

    </style>
</head>
<body>

<header>
    <div class="header">
        <h2>Available Resources</h2>
        <nav>
            <ul>
                <li>
                    <a href="borrower_dashboard.php">Dashboard</a>
                </li>
            </ul>
        </nav>
    </div>
</header>

<div class="container">
    <div class="resource-grid">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="resource-card">
                <h4><?= htmlspecialchars($row['name']) ?></h4>
                <?php if (!empty($row['image'])) { ?>
                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Resource Image" class="resource-img">
                <?php } ?>
                <p><?= htmlspecialchars($row['description']) ?></p>
                <p><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?></p>
                <a href="borrow_resource.php?id=<?= $row['id'] ?>" class="btn">Request to Borrow</a>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>

<?php
$conn->close();
?>

