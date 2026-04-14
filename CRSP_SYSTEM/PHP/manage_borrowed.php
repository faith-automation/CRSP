<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch borrowed items
$query = "SELECT br.id, r.name AS item_name, br.status FROM borrow_requests br 
          JOIN resources r ON br.item_id = r.id 
          WHERE br.borrower_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Your Borrowed Items</h2>
<ul>
<?php while ($row = $result->fetch_assoc()) { ?>
    <li><?= $row['item_name'] ?> - <?= ucfirst($row['status']) ?></li>
<?php } ?>
</ul>
