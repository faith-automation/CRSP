<?php
session_start();
require 'db_connect.php'; 

$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM users"))['count'];
$total_resources = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM resources"))['count'];
$total_borrow_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM borrow_requests"))['count'];
$pending_borrow_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM borrow_requests WHERE status = 'pending'"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #008000; color: white; padding-top: 20px; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; }
        .sidebar a:hover { background: #006400; }
        .content { margin-left: 260px; padding: 20px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3 class="text-center">Admin Panel</h3>
        <a href="manage_users.php">Manage Users</a>
        <a href="Adminmanage_resources.php">Manage Resources</a>
        <a href="generate_reports.php">Generate Reports</a>
        <a href="admin_logout.php">Logout</a>
    </div>
    <div class="content">
        <h2>Dashboard Overview</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="card text-center p-3" style="background-color: #008000">
                    <h4>Total Users</h4>
                    <p><?php echo $total_users; ?></p>
                </div>
            </div>
            <div class="col-md-3 ">
                <div class="card text-center p-3"  style="background-color:#00cc00 ">
                    <h4>Total Resources</h4>
                    <p><?php echo $total_resources; ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3" style="background-color:#ffcc00 ">
                    <h4>Total Borrow Requests</h4>
                    <p><?php echo $total_borrow_requests; ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3" style="background-color:#ff4500 ">
                    <h4>Pending Borrow Requests</h4>
                    <p><?php echo $pending_borrow_requests; ?></p>
                </div>
            </div>
        </div>
        <h3 class="mt-4">Statistics</h3>
        <div class="row">
            <div class="col-md-6">
                <canvas id="statsChart"></canvas>
            </div>
        </div>
    </div>
    <script>
        new Chart(document.getElementById('statsChart'), {
            type: 'pie',
            data: {
                labels: ['Total Users', 'Total Resources', 'Total Borrow Requests', 'Pending Borrow Requests'],
                datasets: [{
                    data: [<?php echo $total_users; ?>, <?php echo $total_resources; ?>, <?php echo $total_borrow_requests; ?>, <?php echo $pending_borrow_requests; ?>],
                    backgroundColor: ['#008000', '#00cc00', '#ffcc00', '#ff4500']
                }]
            }
        });
    </script>
</body>
</html>







        






