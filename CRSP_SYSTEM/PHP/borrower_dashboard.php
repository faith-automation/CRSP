<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT resources.name, borrow_requests.request_date, borrow_requests.status 
          FROM borrow_requests 
          JOIN resources ON borrow_requests.item_id = resources.id 
          WHERE borrow_requests.borrower_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$approved_requests = $stmt->get_result();


$messages_query = "SELECT message, timestamp FROM messages WHERE receiver_id = ? ORDER BY timestamp DESC";
$stmt = $conn->prepare($messages_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$messages = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrower Dashboard</title>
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
        <h3 class="text-center">Borrower Panel</h3>
        <a href="#">Dashboard</a>
        <a href="borrow.php">Borrow</a>
        <a href="available_resource.php">Available Resource</a>
        <a href="messages.php"> Messages & Notifications </a> 
        <a href="logout.php">Logout</a>
       </div>
    <div class="content">
        <h2>My Borrow Requests</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Resource Name</th>
                    <th>Request Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $approved_requests->fetch_assoc()): ?>
                    <?php
                        $status_class = '';
                        if ($row['status'] == 'approved') {
                            $status_class = 'text-success fw-bold';
                        } elseif ($row['status'] == 'rejected') {
                            $status_class = 'text-danger fw-bold';
                        } else {
                            $status_class = 'text-warning fw-bold';
                        }
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['request_date']) ?></td>
                        <td class="<?= $status_class ?>"> <?= htmlspecialchars(ucfirst($row['status'])) ?> </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

</ul>
    </div>
    <script>
    function updateUnreadMessages() {
        fetch("unread_messages.php")
            .then(response => response.text())
            .then(data => {
                document.getElementById("unread_count").innerHTML = data;
            });
    }

    setInterval(updateUnreadMessages, 5000); // Refresh every 5 seconds
    updateUnreadMessages(); // Update messages immediately the page loads
</script>

</body>
</html>








