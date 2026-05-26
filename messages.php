<?php
// messages.php
session_start();
include 'DBConn.php';

// Security: Must be logged in to use the message board
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$currentUser = $_SESSION['user']; 
$role = $_SESSION['role'];
$msgAlert = "";

// 1. Handle Sending a Message
if (isset($_POST['send_message'])) {
    $receiver = $conn->real_escape_string(trim($_POST['receiver']));
    $subject = $conn->real_escape_string(trim($_POST['subject']));
    $body = $conn->real_escape_string(trim($_POST['body']));
    $sender = $currentUser;

    $sqlInsertMsg = "INSERT INTO tblMessages (sender_username, receiver_username, subject, body) 
                     VALUES ('$sender', '$receiver', '$subject', '$body')";
    
    if ($conn->query($sqlInsertMsg)) {
        $msgAlert = "<span style='color:green; font-weight:bold;'>Message sent successfully to $receiver!</span>";
    } else {
        $msgAlert = "<span style='color:red; font-weight:bold;'>Error sending message.</span>";
    }
}

// Fetch Received Messages (Inbox)
$sqlInbox = "SELECT * FROM tblMessages WHERE receiver_username = '$currentUser' ORDER BY sent_at DESC";
$resultInbox = $conn->query($sqlInbox);

// Fetch all users for the dropdown (
$sqlAllUsers = "SELECT fullname, user_type FROM tblUser WHERE fullname != '$currentUser' ORDER BY user_type ASC, fullname ASC";
$resultAllUsers = $conn->query($sqlAllUsers);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Message Board</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        .msg-container { width: 80%; margin: 20px auto; background: #fff; padding: 30px; border: 2px solid #000; }
        
        .compose-box { background-color: #fafafa; padding: 20px; border: 1px solid #ccc; margin-bottom: 30px; }
        .compose-box input, .compose-box textarea, .compose-box select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #000; }
        .btn-send { background-color: #000; color: #fff; padding: 12px; width: 100%; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-send:hover { background-color: #333; }
        
        .inbox-msg { border: 1px solid #000; padding: 15px; margin-bottom: 15px; background-color: #f9f9f9; }
        .msg-header { border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-bottom: 10px; font-size: 0.9em; color: #555; }
        .msg-subject { font-weight: bold; font-size: 1.1em; margin: 0 0 10px 0;}
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="msg-container">
    <h2 style="text-align:center;">Message Board</h2>
    <?php if($msgAlert != "") echo "<p style='text-align:center;'>$msgAlert</p>"; ?>

    <!-- COMPOSE MESSAGE SECTION -->
    <div class="compose-box">
        <h3>Compose New Message</h3>
        <form method="POST" action="messages.php">
            
            <label>Send To:</label>
            <!-- Dynamic Dropdown -->
            <select name="receiver" required>
                <option value="">-- Select a Recipient --</option>
                <?php
                if ($resultAllUsers && $resultAllUsers->num_rows > 0) {
                    while($userRow = $resultAllUsers->fetch_assoc()) {
                        echo "<option value='" . htmlspecialchars($userRow['fullname']) . "'>";
                        echo htmlspecialchars($userRow['fullname']) . " (" . ucfirst($userRow['user_type']) . ")";
                        echo "</option>";
                    }
                } else {
                    echo "<option value=''>No other users found</option>";
                }
                ?>
            </select>
            
            <label>Subject:</label>
            <input type="text" name="subject" placeholder="e.g., Stock Update Request / Delivery Confirmation" required>
            
            <label>Message:</label>
            <textarea name="body" rows="5" required></textarea>
            
            <button type="submit" name="send_message" class="btn-send">Send Message</button>
        </form>
    </div>

    <!-- INBOX SECTION -->
    <h3>Your Inbox</h3>
    <?php
    if ($resultInbox && $resultInbox->num_rows > 0) {
        while($row = $resultInbox->fetch_assoc()) {
            echo "<div class='inbox-msg'>";
            echo "<div class='msg-header'><strong>From:</strong> " . htmlspecialchars($row['sender_username']) . " | <strong>Date:</strong> " . $row['sent_at'] . "</div>";
            echo "<p class='msg-subject'>Subject: " . htmlspecialchars($row['subject']) . "</p>";
            echo "<p>" . nl2br(htmlspecialchars($row['body'])) . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p>Your inbox is empty.</p>";
    }
    ?>
</div>

</body>
</html>