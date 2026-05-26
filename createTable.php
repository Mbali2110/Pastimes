<?php
// createTable.php
include 'DBConn.php'; 

// Check if tblUser exists and delete it if it does
$conn->query("DROP TABLE IF EXISTS tblUser");

// (Re)create the table
$sqlCreate = "CREATE TABLE tblUser (
    user_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    address VARCHAR(255) NOT NULL,
    verification_status VARCHAR(20) DEFAULT 'Pending',
    user_type VARCHAR(20) NOT NULL
)";

if ($conn->query($sqlCreate) === TRUE) {
    echo "Table tblUser successfully created.<br>";
} else {
    die("Error creating table: " . $conn->error);
}

// Load the data into the table using userData.txt 
$file = fopen("userData.txt", "r");
$count = 0;

if ($file) {
    while (($line = fgets($file)) !== false) {
        $line = trim($line);
        if (empty($line)) continue;
        
        $data = explode(",", $line);
        
        if (count($data) == 7) {
            $fullname = $conn->real_escape_string(trim($data[0]));
            $email = $conn->real_escape_string(trim($data[1]));
            $username = $conn->real_escape_string(trim($data[2]));
            $password = $conn->real_escape_string(trim($data[3])); 
            $address = $conn->real_escape_string(trim($data[4]));
            $status = $conn->real_escape_string(trim($data[5]));
            $type = $conn->real_escape_string(trim($data[6]));
            
            $sqlInsert = "INSERT INTO tblUser (fullname, email, username, password_hash, address, verification_status, user_type) 
                          VALUES ('$fullname', '$email', '$username', '$password', '$address', '$status', '$type')";
            
            if ($conn->query($sqlInsert)) {
                $count++;
            }
        }
    }
    fclose($file);
    echo "$count users successfully loaded from userData.txt.<br>";
} else {
    echo "Error: Could not open userData.txt file.";
}
?>