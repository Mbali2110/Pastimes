<?php
// shop.php
session_start();
include 'DBConn.php';

// Initialize the shopping cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle adding an item to the cart
if (isset($_POST['item_id'])) {
    $itemId = (int)$_POST['item_id'];
    $_SESSION['cart'][] = $itemId; // Add the item ID to the session array
}

// Search and Filter Logic
$searchQuery = "";
$sortQuery = "ORDER BY item_id DESC"; 

if (isset($_GET['search']) && trim($_GET['search']) != '') {
    $search = $conn->real_escape_string(trim($_GET['search']));
    $searchQuery = " AND (title LIKE '%$search%' OR brand LIKE '%$search%')";
}

if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
    if ($sort == 'price_low') {
        $sortQuery = "ORDER BY price ASC";
    } elseif ($sort == 'price_high') {
        $sortQuery = "ORDER BY price DESC";
    } elseif ($sort == 'a_z') {
        $sortQuery = "ORDER BY title ASC";
    }
}

// Fetch active clothing items that match the search and sort criteria
$sql = "SELECT * FROM tblClothes WHERE listing_status = 'Active' AND stock > 0 $searchQuery $sortQuery";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Shop</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        .shop-container { width: 95%; margin: 20px auto; background: #fff; padding: 20px; border: 2px solid #000; }
        
        .filter-box { background: #fafafa; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px; }
        .filter-form { display: flex; gap: 10px; width: 100%; }
        .filter-form input[type="text"] { flex-grow: 1; padding: 10px; border: 1px solid #000; font-size: 1em; }
        .filter-form select { padding: 10px; border: 1px solid #000; font-size: 1em; }
        .btn-filter { background: #000; color: #fff; border: none; padding: 10px 20px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-filter:hover { background: #333; }
        .btn-clear { background: #ccc; color: #000; padding: 10px 20px; text-decoration: none; font-weight: bold; text-align: center; border: 1px solid #000; }
        .btn-clear:hover { background: #aaa; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 15px; text-align: center; vertical-align: middle; }
        th { background-color: #000; color: #fff; }
        img.item-pic { width: 100px; height: auto; border: 1px solid #ccc; }
        input[type="image"].cart-btn { width: 45px; cursor: pointer; transition: transform 0.2s; }
        input[type="image"].cart-btn:hover { transform: scale(1.1); }
        .cart-notice { text-align: right; font-weight: bold; margin-bottom: 10px; }
        .seller-badge { background: #eee; padding: 4px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold; }
    </style>
    <script>
        function showPrice(price, title) {
            alert("Added to Cart: " + title + "\nSell Price: R" + price);
        }
    </script>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="shop-container">
    <h2 style="text-align:center;">Shop Pre-Loved Fashion</h2>
    
    <div class="cart-notice">
        Items in Cart: <?php echo count($_SESSION['cart']); ?> 
        | <a href="cart.php" style="color: blue;">View Cart & Checkout</a>
    </div>
    
    <div class="filter-box">
        <form method="GET" action="shop.php" class="filter-form">
            <input type="text" name="search" placeholder="Search by item title or brand (e.g., Nike)..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            
            <select name="sort">
                <option value="newest" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'newest') echo 'selected'; ?>>Newest Arrivals</option>
                <option value="price_low" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'price_low') echo 'selected'; ?>>Price: Low to High</option>
                <option value="price_high" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'price_high') echo 'selected'; ?>>Price: High to Low</option>
                <option value="a_z" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'a_z') echo 'selected'; ?>>Name: A to Z</option>
            </select>
            
            <button type="submit" class="btn-filter">Apply</button>
            <a href="shop.php" class="btn-clear">Clear Filters</a>
        </form>
    </div>
    
    <table>
        <tr>
            <th>Image</th>
            <th>Item Details</th>
            <th>Price</th>
            <th>Seller</th> <!-- NEW COLUMN -->
            <th>Action</th>
        </tr>
        
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td><img src='" . htmlspecialchars($row["image_path"]) . "' class='item-pic'></td>";
                echo "<td><strong>" . htmlspecialchars($row["title"]) . "</strong><br><small>" . htmlspecialchars($row["brand"]) . "</small></td>";
                echo "<td>R" . number_format($row["price"], 2) . "<br><small>Stock: " . $row["stock"] . "</small></td>";
                
                // DISPLAY THE SELLER NAME
                echo "<td><span class='seller-badge'>" . htmlspecialchars($row['seller_username']) . "</span></td>";
                
                echo "<td>
                        <form method='POST' action='shop.php' onsubmit='showPrice(" . $row["price"] . ", \"" . addslashes($row["title"]) . "\")'>
                            <input type='hidden' name='item_id' value='" . $row['item_id'] . "'>
                            <input type='image' src='images/cart_icon.jpg' alt='Add to Cart' class='cart-btn'>
                        </form>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='padding: 30px;'>No items found matching your search. Try different keywords or <a href='shop.php'>clear your filters</a>.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>