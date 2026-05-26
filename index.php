<?php
// index.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Home</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        .hero { background-color: #000; color: #fff; padding: 60px 20px; text-align: center; border-bottom: 2px solid #fff; }
        .hero h1 { font-size: 2.8em; margin-bottom: 10px; letter-spacing: 2px; }
        .hero p { font-size: 1.2em; color: #ccc; margin-bottom: 30px; }
        .btn { background-color: #fff; color: #000; padding: 15px 30px; text-decoration: none; font-weight: bold; border: 2px solid #000; transition: 0.3s; font-size: 1.1em; }
        .btn:hover { background-color: #ccc; }
        .content { width: 80%; margin: 40px auto; text-align: center; background: #fff; padding: 40px; border: 2px solid #000; }
        .features-grid { display: flex; justify-content: space-around; margin-top: 30px; }
        .feature-box { width: 30%; padding: 20px; border: 1px solid #ccc; background-color: #fafafa; }
    </style>
</head>
<body>

<!-- navbar -->
<?php include 'navbar.php'; ?>

<div class="hero">
    <h1>PASTIMES</h1>
    <p>Turn Old to Gold. Discover curated, pre-loved fashion.</p>
    <a href="shop.php" class="btn">Shop The Collection</a>
</div>

<div class="content">
    <h2>Why Shop With Pastimes?</h2>
    <div class="features-grid">
        <div class="feature-box">
            <h3>Verified Sellers</h3>
            <p>Every seller on our platform is manually verified by an administrator to ensure quality and trust.</p>
        </div>
        <div class="feature-box">
            <h3>Secure Trading</h3>
            <p>Escrow-style protection means your purchases are safe until you receive the item.</p>
        </div>
        <div class="feature-box">
            <h3>Curated Fashion</h3>
            <p>We maintain a high visual standard, ensuring you only see the best second-hand pieces.</p>
        </div>
    </div>
</div>

</body>
</html>