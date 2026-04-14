<?php
session_start();
include 'db_connect.php'; 


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; 

// Fetch borrow requests for items the user has lent
$sql = "
    SELECT br.id, r.name AS item_name, u.name AS borrower_name, br.status, br.request_date, br.return_date
    FROM borrow_requests br
    JOIN resources r ON br.item_id = r.id
    JOIN users u ON br.borrower_id = u.id
    WHERE br.lender_id = ?
    ORDER BY br.request_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Resource Sharing</title>
    <link rel="stylesheet" type="text/css" href="../CSS/style.css">
    <style>
    .table tr {
            background-color: #008000; 
            color: white;
             }
    </style>
</head>
<body>

<header>
    <div class="container">
        <h1>Community Resource Sharing</h1>
        <nav>
            <ul>
                <li><a href="manage_resources.php">Dashboard</a></li>
            </ul>
        </nav>
    </div>
</header>
    <h2>Borrow Requests for My Items</h2>
      <table border="1">
        <tr>
            <th>Item</th>
            <th>Borrower</th>
            <th>Status</th>
            <th>Request Date</th>
            <th>Return Date</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) : ?>
            <tr>
                <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                <td><?php echo htmlspecialchars($row['borrower_name']); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
                <td><?php echo htmlspecialchars($row['request_date']); ?></td>
                <td><?php echo htmlspecialchars($row['return_date'] ?? 'N/A'); ?></td>
                <td>
                    <?php if ($row['status'] == 'pending') : ?>
                        <a href="approve_request.php?id=<?php echo $row['id']; ?>">Approve</a> |
                        <a href="reject_request.php?id=<?php echo $row['id']; ?>">Reject</a>
                    <?php elseif ($row['status'] == 'approved') : ?>
                        <a href="mark_returned.php?id=<?php echo $row['id']; ?>">Mark as Returned</a>
                    <?php else : ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
