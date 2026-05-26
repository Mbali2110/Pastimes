<?php
// dashboard.php
session_start();

// Security: If not logged in, kick them back to login.php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$fullname = $_SESSION['user'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #000; margin: 0; }
        .container { width: 80%; margin: 40px auto; text-align: center; background: #fff; padding: 40px; border: 2px solid #000; }
        .menu-btn { display: inline-block; background-color: #000; color: #fff; padding: 15px 30px; margin: 10px; text-decoration: none; font-weight: bold; font-size: 1.1em; border: 2px solid #000; transition: 0.3s; }
        .menu-btn:hover { background-color: #fff; color: #000; }
        .success-banner { color: green; font-size: 1.2em; font-weight: bold; margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <!--  Display who is logged in -->
    <p class="success-banner">User <?php echo htmlspecialchars($fullname); ?> is logged in.</p>
    
    <h2>Welcome to your Pastimes account!</h2>
    <p>Select an option below to continue:</p>
    
    <!-- Navigation based on user role -->
    <?php if ($role == 'admin'): ?>
        <a href="admin.php" class="menu-btn">Admin Portal (Manage Users)</a>
        <a href="shop.php" class="menu-btn">View Live Shop</a>
        <a href="messages.php" class="menu-btn">Message Board</a>
    <?php endif; ?>

    <?php if ($role == 'buyer'): ?>
        <a href="shop.php" class="menu-btn">Browse Shop</a>
        <a href="cart.php" class="menu-btn">My Cart</a>
        <a href="history.php" class="menu-btn">Order History</a>
        <a href="messages.php" class="menu-btn">Message Board</a>
    <?php endif; ?>
    
    <?php if ($role == 'seller'): ?>
        <a href="shop.php" class="menu-btn">Browse Shop</a>
        <a href="seller.php" class="menu-btn">Seller Dashboard (Uploads)</a>
        <a href="messages.php" class="menu-btn">Message Board</a>
    <?php endif; ?>
</div>

</body>
</html>