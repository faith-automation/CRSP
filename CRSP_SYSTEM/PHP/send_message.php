<?php
session_start();
require 'db_connect.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_id = $_SESSION['user_id'];
    $receiver_id = $_POST['receiver_id'];
    $message = $_POST['message'];

    if (!empty($receiver_id) && !empty($message)) {
        // Insert message into database
        $query = "INSERT INTO messages (sender_id, receiver_id, message, is_read) VALUES (?, ?, ?, 0)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iis", $sender_id, $receiver_id, $message);
        
        if ($stmt->execute()) {
            // Insert a notification for the receiver
            $notif_query = "INSERT INTO notifications (user_id, message, is_read) VALUES (?, ?, 0)";
            $notif_stmt = $conn->prepare($notif_query);
            $notif_msg = "New message received from User ID " . $sender_id;
            $notif_stmt->bind_param("is", $receiver_id, $notif_msg);
            $notif_stmt->execute();
            
            // Redirect after sending
            header("Location: messages.php");
            exit();
        } else {
            echo "Error sending message.";
        }
    } else {
        echo "All fields are required.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Message</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2 class="text-center text-success">Send a Message</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="message" class="form-label">Message:</label>
                <textarea name="message" id="message" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Send</button>
        </form>
    </div>
    <script>
       document.getElementById("sendBtn").addEventListener("click", function(event) {
    event.preventDefault(); // Stops the page from reloading

    var receiverId = document.getElementById("receiver_id").value;
    var messageText = document.getElementById("message_text").value;

    if (messageText.trim() === "") {
        alert("Message cannot be empty!");
        return;
    }

    fetch("send_message.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "receiver_id=" + receiverId + "&message_text=" + encodeURIComponent(messageText)
    })
    .then(response => response.text())
    .then(data => {
        console.log("Response:", data);
        document.getElementById("message_text").value = ""; 
        loadMessages(); 
    });
});


   </script>
</body>
</html>

