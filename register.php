<?php
// register.php
include 'DBConn.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $conn->real_escape_string(trim($_POST['fullname']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = md5(trim($_POST['password'])); // Hash password immediately
    $address = $conn->real_escape_string(trim($_POST['address']));
    $user_type = $conn->real_escape_string($_POST['user_type']);

    // Check if email or username already exists
    $checkSql = "SELECT * FROM tblUser WHERE email='$email' OR username='$username'";
    $checkResult = $conn->query($checkSql);

    if ($checkResult->num_rows > 0) {
        $error = "Email or Username already exists. Please try another.";
    } else {
        // Insert new user with 'Pending' status
        $sqlInsert = "INSERT INTO tblUser (fullname, email, username, password_hash, address, verification_status, user_type) 
                      VALUES ('$fullname', '$email', '$username', '$password', '$address', 'Pending', '$user_type')";
        
        if ($conn->query($sqlInsert) === TRUE) {
            $message = "Registration successful! Your account is pending verification by an Administrator.";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Create Account</title>
    <style>
        /* Sleek Black and White CSS */
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #000; margin: 0; }
        .header { background-color: #000; color: #fff; padding: 15px; text-align: center; }
        .form-container { background: #fff; width: 400px; margin: 40px auto; padding: 30px; border: 2px solid #000; }
        input[type="text"], input[type="email"], input[type="password"], select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #000; }
        button { background-color: #000; color: #fff; padding: 12px; width: 100%; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #333; }
        .success { color: green; font-weight: bold; text-align: center; }
        .error { color: red; font-weight: bold; text-align: center; }
        .nav-link { display: block; text-align: center; margin-top: 15px; color: #000; text-decoration: none; }
        .nav-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="header">
    <h1>Pastimes - Turn Old to Gold</h1>
</div>

<div class="form-container">
    <h2 style="text-align: center;">Sign Up</h2>
    
    <?php 
    if ($message != "") echo "<p class='success'>$message</p>"; 
    if ($error != "") echo "<p class='error'>$error</p>"; 
    ?>

    <form method="POST" action="register.php">
        <label>Full Name:</label>
        <input type="text" name="fullname" required>
        
        <label>Username:</label>
        <input type="text" name="username" required>
        
        <label>Email Address:</label>
        <input type="email" name="email" required>
        
        <label>Password (8 characters min):</label>
        <input type="password" name="password" minlength="8" required>

        <label>Delivery Address:</label>
        <input type="text" name="address" required>

        <label>Account Type:</label>
        <select name="user_type" required>
            <option value="buyer">Buyer</option>
            <option value="seller">Seller</option>
        </select>
        
        <button type="submit">Create Account</button>
    </form>
    
    <a href="login.php" class="nav-link">Already have an account? Sign In here.</a>
</div>

</body>
</html>