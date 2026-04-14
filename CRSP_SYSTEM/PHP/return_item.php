<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['request_id'];

    $updateQuery = "UPDATE borrow_requests SET status = 'returned' WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("i", $request_id);

    if ($stmt->execute()) {
        echo "<script>alert('Item marked as returned!'); window.location.href='manage_borrowed.php';</script>";
    }
}

// Fetch approved borrowed items
$query = "SELECT id, item_id FROM borrow_requests WHERE borrower_id = ? AND status = 'approved'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Return an Item</h2>
<form method="POST" action="return_item.php">
    <label for="request_id">Select Item to Return:</label>
    <select name="request_id" required>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <option value="<?= $row['id'] ?>">Item ID: <?= $row['item_id'] ?></option>
        <?php } ?>
    </select>
    <button type="submit">Return Item</button>
</form>
