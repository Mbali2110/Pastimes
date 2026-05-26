<?php
// login.php
session_start();
include 'DBConn.php';

$enteredUsername = "";
$enteredEmail = "";
$loginError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $enteredUsername = $conn->real_escape_string($_POST['username']);
    $enteredEmail = $conn->real_escape_string($_POST['email']);
    $enteredPassword = md5($_POST['password']); 

    $sql = "SELECT * FROM tblUser WHERE username='$enteredUsername' AND email='$enteredEmail'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if ($enteredPassword == $row['password_hash']) {
            if ($row['verification_status'] == 'Verified' || $row['user_type'] == 'admin') {
                // Set session variables
                $_SESSION['user'] = $row['fullname'];
                $_SESSION['role'] = $row['user_type'];
                
                // Redirect to the dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                $loginError = "Account pending verification by Administrator.";
            }
        } else {
            $loginError = "Incorrect password.";
        }
    } else {
        $loginError = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #000; margin: 0; }
        .header { background-color: #000; color: #fff; padding: 15px; text-align: center; }
        .login-container { background: #fff; width: 300px; margin: 50px auto; padding: 30px; border: 2px solid #000; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #000; }
        button { background-color: #000; color: #fff; padding: 10px; width: 100%; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #333; }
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

<div class="login-container">
    <h2 style="text-align: center;">Sign In</h2>
     
    <?php if ($loginError != "") echo "<p class='error'>$loginError</p>"; ?>

    <form method="POST" action="login.php">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($enteredUsername); ?>" required>
        
        <label>Email Address:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($enteredEmail); ?>" required>
        
        <label>Password:</label>
        <input type="password" name="password" required>
        
        <button type="submit">Login</button>
    </form>

    <a href="register.php" class="nav-link">Don't have an account? Sign up here.</a>
</div>

</body>
</html>