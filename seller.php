<?php
// seller.php
session_start();
include 'DBConn.php';

// Security: Ensure only verified sellers can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    die("<h2 style='text-align:center; color:red; margin-top:50px;'>Access Denied. You must be logged in as a Seller.</h2>");
}

$message = "";
$error = "";
$sellerName = $_SESSION['user']; // The linked seller

//  Handle New Item Upload
if (isset($_POST['upload_item'])) {
    $title = $conn->real_escape_string(trim($_POST['title']));
    $brand = $conn->real_escape_string(trim($_POST['brand']));
    $price = (float)$_POST['price'];
    $description = $conn->real_escape_string(trim($_POST['description']));

    $target_dir = "images/";
    $file_name = time() . "_" . basename($_FILES["item_image"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        $error = "Sorry, only JPG, JPEG, & PNG files are allowed.";
    } else {
        if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $target_file)) {
            
            // Insert with stock set to 0 initially
            $sqlInsert = "INSERT INTO tblClothes (title, brand, price, description, image_path, listing_status, seller_username, stock) 
                          VALUES ('$title', '$brand', $price, '$description', '$target_file', 'Pending', '$sellerName', 0)";
            
            if ($conn->query($sqlInsert)) {
                $message = "Your item '$title' has been submitted and is pending approval!";
            } else {
                $error = "Database Error: " . $conn->error;
            }
        } else {
            $error = "Sorry, there was an error uploading your file.";
        }
    }
}

// Handle Stock Update
if (isset($_POST['update_stock'])) {
    $itemId = (int)$_POST['item_id'];
    $newStock = (int)$_POST['stock_qty'];

    // SECURITY CHECK: The WHERE clause guarantees the seller can ONLY update items linked to their name
    $sqlUpdateStock = "UPDATE tblClothes SET stock = $newStock WHERE item_id = $itemId AND seller_username = '$sellerName'";
    
    if ($conn->query($sqlUpdateStock)) {
        $message = "Stock quantity updated successfully!";
    } else {
        $error = "Error updating stock: " . $conn->error;
    }
}

// Fetch the seller's linked listings
$sqlMyItems = "SELECT * FROM tblClothes WHERE seller_username = '$sellerName' ORDER BY item_id DESC";
$resultMyItems = $conn->query($sqlMyItems);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Seller Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        .seller-container { width: 90%; margin: 20px auto; background: #fff; padding: 30px; border: 2px solid #000; }
        .upload-form { background-color: #fafafa; padding: 20px; border: 1px solid #ccc; margin-bottom: 30px; }
        .upload-form input, .upload-form textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #000; }
        .btn-upload { background-color: #000; color: #fff; padding: 12px; width: 100%; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-upload:hover { background-color: #333; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 12px; text-align: center; vertical-align: middle; }
        th { background-color: #000; color: #fff; }
        .status-pending { color: orange; font-weight: bold; }
        .status-active { color: green; font-weight: bold; }
        img.thumb { width: 60px; height: auto; border: 1px solid #ccc; }
        
        .stock-form { display: flex; justify-content: center; gap: 5px; margin: 0; }
        .stock-input { width: 60px; padding: 5px; border: 1px solid #000; text-align: center; }
        .btn-update { background-color: #000; color: #fff; border: none; padding: 5px 10px; cursor: pointer; font-weight: bold; }
        .btn-update:hover { background-color: #555; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="seller-container">
    <h2 style="text-align:center;">Seller Dashboard</h2>
    
    <?php 
    if ($message != "") echo "<p style='color:green; font-weight:bold; text-align:center;'>$message</p>"; 
    if ($error != "") echo "<p style='color:red; font-weight:bold; text-align:center;'>$error</p>"; 
    ?>

    <!-- UPLOAD NEW ITEM FORM -->
    <div class="upload-form">
        <h3>Submit a New Listing Request</h3>
        <form method="POST" action="seller.php" enctype="multipart/form-data">
            <label>Item Title:</label>
            <input type="text" name="title" required>
            
            <label>Brand:</label>
            <input type="text" name="brand" required>
            
            <label>Selling Price (ZAR):</label>
            <input type="number" step="0.01" name="price" required>
            
            <label>Description:</label>
            <textarea name="description" rows="3" required></textarea>
            
            <label>Upload Image (JPG/PNG):</label>
            <input type="file" name="item_image" accept="image/*" required>
            
            <button type="submit" name="upload_item" class="btn-upload">Submit for Approval (Stock defaults to 0)</button>
        </form>
    </div>

    <!-- SELLER'S INVENTORY -->
    <h3>My Uploaded Items & Stock Management</h3>
    <table>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Price</th>
            <th>Status</th>
            <th>Stock Quantity</th>
        </tr>
        <?php
        if ($resultMyItems && $resultMyItems->num_rows > 0) {
            while($row = $resultMyItems->fetch_assoc()) {
                echo "<tr>";
                echo "<td><img src='" . htmlspecialchars($row['image_path']) . "' class='thumb'></td>";
                echo "<td>" . htmlspecialchars($row['title']) . "<br><small style='color:gray;'>" . htmlspecialchars($row['brand']) . "</small></td>";
                echo "<td>R" . number_format($row['price'], 2) . "</td>";
                
                $statusClass = ($row['listing_status'] == 'Pending') ? 'status-pending' : 'status-active';
                echo "<td class='$statusClass'>" . $row['listing_status'] . "</td>";
                
                // The Stock Update Form
                echo "<td>
                        <form method='POST' action='seller.php' class='stock-form'>
                            <input type='hidden' name='item_id' value='" . $row['item_id'] . "'>
                            <input type='number' name='stock_qty' value='" . $row['stock'] . "' min='0' class='stock-input'>
                            <button type='submit' name='update_stock' class='btn-update'>Update</button>
                        </form>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>You haven't uploaded any items yet.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>