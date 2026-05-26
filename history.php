<?php
// history.php
session_start();
include 'DBConn.php';

// Security: Must be logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$buyerName = $conn->real_escape_string($_SESSION['user']);

// Fetch all orders for this specific buyer
$sqlHistory = "SELECT * FROM tblOrders WHERE buyer_name = '$buyerName' ORDER BY purchase_date DESC";
$resultHistory = $conn->query($sqlHistory);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Order History</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        .history-container { width: 80%; margin: 40px auto; background: #fff; padding: 30px; border: 2px solid #000; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 12px; }
        th { background-color: #000; color: #fff; }
        .empty-history { margin-top: 30px; font-size: 1.1em; color: gray; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="history-container">
    <h2>My Order History</h2>
    <p>A record of all your Pastimes purchases.</p>
    
    <?php
    if ($resultHistory && $resultHistory->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>Order ID</th><th>Item Title</th><th>Price Paid</th><th>Date of Purchase</th></tr>";
        
        while($row = $resultHistory->fetch_assoc()) {
            echo "<tr>";
            echo "<td>#" . str_pad($row['order_id'], 5, '0', STR_PAD_LEFT) . "</td>";
            echo "<td>" . htmlspecialchars($row['item_title']) . "</td>";
            echo "<td>R" . number_format($row['price'], 2) . "</td>";
            // Format the date to look clean
            echo "<td>" . date("F j, Y, g:i a", strtotime($row['purchase_date'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "<p class='empty-history'>You haven't made any purchases yet!</p>";
        echo "<a href='shop.php' style='color:blue;'>Start browsing the shop</a>";
    }
    ?>
</div>

</body>
</html>