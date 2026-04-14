<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'borrower') {
            header("Location: borrower_dashboard.php");
        } elseif ($user['role'] == 'lender') {
            header("Location: manage_resources.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $_SESSION['error'] = "Incorrect email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register-Community Resource Sharing</title>
    <link rel="stylesheet" type="text/css" href="../CSS/style.css">
</head>
<body>
    <header>
        <h1>Community Resource Sharing Platform</h1>
        <h2>Login to your account</h2>
        <nav>
            <ul>
                <li>
                    <a href="register.php">Register</a>
                </li>
            </ul>
        </nav>
    </header><br>
    <section>
<form action="login.php" method="post">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
</section>
</body>
</html>

