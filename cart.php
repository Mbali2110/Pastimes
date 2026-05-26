<?php
// cart.php
session_start();
include 'DBConn.php';

// Kick out guests
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Initialize cart if missing
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Checkout Action
if (isset($_POST['checkout']) && count($_SESSION['cart']) > 0) {
    $success = true;
    $buyer = $conn->real_escape_string($_SESSION['user']);
    
    foreach ($_SESSION['cart'] as $itemId) {
        $id = (int)$itemId;
        
        // 1. Fetch item details to create a receipt
        $itemResult = $conn->query("SELECT title, price FROM tblClothes WHERE item_id = $id");
        
        if ($itemRow = $itemResult->fetch_assoc()) {
            $title = $conn->real_escape_string($itemRow['title']);
            $price = $itemRow['price'];
            
            // 2. Deduct the stock
            $sqlDeduct = "UPDATE tblClothes SET stock = stock - 1 WHERE item_id = $id AND stock > 0";
            
            // 3. If stock deduction works, log the order!
            if ($conn->query($sqlDeduct)) {
                $sqlOrder = "INSERT INTO tblOrders (buyer_name, item_id, item_title, price) 
                             VALUES ('$buyer', $id, '$title', $price)";
                $conn->query($sqlOrder);
            } else {
                $success = false;
            }
        }
    }
    
    if ($success) {
        $message = "Checkout successful! Your items will be shipped soon. View them in your Order History.";
        $_SESSION['cart'] = []; // Empty the cart
    } else {
        $message = "There was an issue processing your order. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - My Cart</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        .cart-container { width: 60%; margin: 40px auto; background: #fff; padding: 30px; border: 2px solid #000; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 12px; }
        th { background-color: #000; color: #fff; }
        .btn-checkout { background-color: green; color: white; padding: 15px 30px; border: none; font-size: 1.2em; font-weight: bold; cursor: pointer; margin-top: 20px; }
        .btn-checkout:hover { background-color: darkgreen; }
        .empty-cart { margin-top: 30px; font-size: 1.1em; color: gray; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="cart-container">
    <h2>My Shopping Cart</h2>
    
    <?php if ($message != "") echo "<p style='color:green; font-weight:bold;'>$message</p>"; ?>

    <?php
    if (count($_SESSION['cart']) > 0) {
        echo "<table>";
        echo "<tr><th>Item Title</th><th>Price</th></tr>";
        
        $total = 0;
        // Fetch details for each item in the cart
        foreach ($_SESSION['cart'] as $itemId) {
            $id = (int)$itemId;
            $result = $conn->query("SELECT title, price FROM tblClothes WHERE item_id = $id");
            if ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td>R" . number_format($row['price'], 2) . "</td>";
                echo "</tr>";
                $total += $row['price'];
            }
        }
        
        echo "<tr><th>Total Due</th><th>R" . number_format($total, 2) . "</th></tr>";
        echo "</table>";
        
        // The Checkout Button
        echo "<form method='POST' action='cart.php'>
                <button type='submit' name='checkout' class='btn-checkout'>Confirm & Pay</button>
              </form>";
              
    } else {
        echo "<p class='empty-cart'>Your cart is empty.</p>";
        echo "<a href='shop.php' style='color:blue;'>Go back to the shop</a>";
    }
    ?>
</div>

</body>
</html>