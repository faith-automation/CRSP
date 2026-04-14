<?php
header('Content-Type: application/json');
require 'db_connect.php'; 

$response = [
    'total_users' => 0,
    'active_users' => 0,
    'pending_requests' => 0,
    'total_resources' => 0,
    'borrowed_resources' => 0,
    'available_resources' => 0
];


$query = "SELECT COUNT(*) AS total FROM users";
$result = mysqli_query($conn, $query);
if ($row = mysqli_fetch_assoc($result)) {
    $response['total_users'] = $row['total'];
}

$query = "SELECT COUNT(*) AS active FROM users WHERE status='active'";
$result = mysqli_query($conn, $query);
if ($row = mysqli_fetch_assoc($result)) {
    $response['active_users'] = $row['active'];
}

$query = "SELECT COUNT(*) AS pending FROM users WHERE status='pending'";
$result = mysqli_query($conn, $query);
if ($row = mysqli_fetch_assoc($result)) {
    $response['pending_requests'] = $row['pending'];
}


$query = "SELECT COUNT(*) AS total FROM resources";
$result = mysqli_query($conn, $query);
if ($row = mysqli_fetch_assoc($result)) {
    $response['total_resources'] = $row['total'];
}

$query = "SELECT COUNT(*) AS borrowed FROM resources WHERE status='borrowed'";
$result = mysqli_query($conn, $query);
if ($row = mysqli_fetch_assoc($result)) {
    $response['borrowed_resources'] = $row['borrowed'];
}

$response['available_resources'] = $response['total_resources'] - $response['borrowed_resources'];

echo json_encode($response);
?>
