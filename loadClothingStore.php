<?php
// loadClothingStore.php
include 'DBConn.php';

echo "<h2>Pastimes Database Setup</h2>";

//  Drop existing tables to ensure a completely fresh start
$conn->query("DROP TABLE IF EXISTS tblOrders");
$conn->query("DROP TABLE IF EXISTS tblMessages");
$conn->query("DROP TABLE IF EXISTS tblClothes");
$conn->query("DROP TABLE IF EXISTS tblUser");
echo "Old tables cleared.<br>";

// Create the Tables
$sqlUser = "CREATE TABLE tbluser (
    user_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    address VARCHAR(255) NOT NULL,
    verification_status VARCHAR(20) DEFAULT 'Pending',
    user_type VARCHAR(20) NOT NULL
)";

$sqlClothes = "CREATE TABLE tblclothes (
    item_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    stock INT(5) DEFAULT '0',
    brand VARCHAR(100) DEFAULT 'Unbranded',
    description TEXT,
    seller_username VARCHAR(50) DEFAULT 'admin',
    listing_status VARCHAR(20) DEFAULT 'Active'
)";

$sqlMessages = "CREATE TABLE tblmessages (
    message_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_username VARCHAR(50) NOT NULL,
    receiver_username VARCHAR(50) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'Unread'
)";

$sqlOrders = "CREATE TABLE tblorders (
    order_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    buyer_name VARCHAR(100) NOT NULL,
    item_id INT(6) UNSIGNED NOT NULL,
    item_title VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Execute the creation queries
if ($conn->query($sqlUser)) echo "<b>tblUser</b> created successfully.<br>";
if ($conn->query($sqlClothes)) echo "<b>tblClothes</b> created successfully.<br>";
if ($conn->query($sqlMessages)) echo "<b>tblMessages</b> created successfully.<br>";
if ($conn->query($sqlOrders)) echo "<b>tblOrders</b> created successfully.<br>";

echo "<h3>Loading Data from Text Files...</h3>";

//   IMPORT USERS 
if (file_exists("userData.txt")) {
    $file = fopen("userData.txt", "r");
    $count = 0;
    while (($line = fgets($file)) !== false) {
        $line = trim($line);
        if (empty($line)) continue;
        
        $data = explode(",", $line);
        if (count($data) == 7) {
            $stmt = $conn->prepare("INSERT INTO tbluser (fullname, email, username, password_hash, address, verification_status, user_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $data[0], $data[1], $data[2], $data[3], $data[4], $data[5], $data[6]);
            if($stmt->execute()) $count++;
        }
    }
    fclose($file);
    echo "<span style='color:green;'>Imported $count records into tbluser from userData.txt.</span><br>";
} else {
    echo "<span style='color:red;'>Error: userData.txt not found in root folder.</span><br>";
}

// IMPORT INVENTORY & LOGS 
function importData($filepath, $tableName, $conn) {
    if (!file_exists($filepath)) {
        echo "<span style='color:red;'>Error: $filepath not found. Skipping.</span><br>";
        return;
    }
    $file = fopen($filepath, "r");
    $count = 0;
    while (($line = fgetcsv($file, 2000, "|")) !== FALSE) {
        // Convert the string "NULL" into an actual database NULL
        foreach($line as $key => $val) { if($val === "NULL") $line[$key] = null; }
        
        $placeholders = array_fill(0, count($line), "?");
        $sql = "INSERT INTO $tableName VALUES (" . implode(",", $placeholders) . ")";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(str_repeat("s", count($line)), ...$line);
        if($stmt->execute()) $count++;
    }
    fclose($file);
    echo "<span style='color:green;'>Imported $count records into $tableName.</span><br>";
}

// Execute Data Folder Imports
importData('data/clothes.txt', 'tblclothes', $conn);
importData('data/messages.txt', 'tblmessages', $conn);
importData('data/orders.txt', 'tblorders', $conn);

echo "<br><hr>";
echo "<h3>Initialization 100% Complete!</h3>";
echo "<a href='index.php' style='padding: 10px; background: #000; color: #fff; text-decoration: none;'>Go to Home Page</a>";
?>