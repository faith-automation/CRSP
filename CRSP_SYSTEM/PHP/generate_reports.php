<?php
include 'db_connect.php';


$sql = "SELECT br.id, 
               r.name AS item_name, 
               u1.name AS borrower_name, 
               u2.name AS lender_name, 
               br.status, 
               br.request_date, 
               br.return_date 
        FROM borrow_requests br
        JOIN resources r ON br.item_id = r.id
        JOIN users u1 ON br.borrower_id = u1.id
        JOIN users u2 ON br.lender_id = u2.id
        ORDER BY br.request_date DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Reports</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <style>
.download-btn {
    background-color: #008000;
    color: white;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    display: inline-block;
    margin-bottom: 15px;
}
.download-btn:hover {
    background-color: #006400;
}
</style>

</head>
<body>
    <header> 

        <h2>Borrowing Reports</h2>
        <nav>
            <ul>
                <li>
                    <a href="admin_dashboard.php"> Dashboard</a>
                </li>
            </ul>
        </nav>
    </header><br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Borrower</th>
                <th>Lender</th>
                <th>Status</th>
                <th>Request Date</th>
                
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['item_name']}</td>
                        <td>{$row['borrower_name']}</td>
                        <td>{$row['lender_name']}</td>
                        <td>{$row['status']}</td>
                        <td>{$row['request_date']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table><br>
    <a href="download_report.php" class="download-btn"> Download PDF Report</a>

</body>
</html>






