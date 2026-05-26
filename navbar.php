<?php
// navbar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<style>
    .navbar { background-color: #000; overflow: hidden; border-bottom: 2px solid #fff; font-family: Arial, sans-serif; }
    .navbar a { float: left; display: block; color: #fff; text-align: center; padding: 16px 20px; text-decoration: none; font-weight: bold; transition: 0.3s; }
    .navbar a:hover { background-color: #fff; color: #000; }
    .navbar .brand { font-size: 1.2em; letter-spacing: 2px; text-transform: uppercase; }
    .navbar-right { float: right; }
    .navbar-user-text { float: right; display: block; color: #ccc; text-align: center; padding: 16px 20px; font-style: italic; }
</style>

<div class="navbar">
    <a href="index.php" class="brand">Pastimes</a>
    <a href="index.php">Home</a>
    <a href="shop.php">Browse Shop</a>
    <a href="messages.php">Messages</a>
    
    
    <?php if (isset($_SESSION['user'])): ?>
        <!-- Links for LOGGED IN users -->
        <a href="dashboard.php">Dashboard</a>
        
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin.php">Admin Portal</a>
        <?php endif; ?>
        
        <div class="navbar-right">
            <span class="navbar-user-text">Logged in as: <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            <a href="logout.php">Log Out</a>
        </div>
        
    <?php else: ?>
        <!-- Links for GUESTS -->
        <div class="navbar-right">
            <a href="login.php">Sign In</a>
            <a href="register.php">Create Account</a>
        </div>
    <?php endif; ?>
</div>