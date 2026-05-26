<?php
// admin.php
session_start();
include 'DBConn.php';

// Security:only the admin can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<h2 style='text-align:center; color:red; margin-top:50px;'>Access Denied. Administrator privileges required.</h2>");
}

$message = "";
$editMode = false;
$editUser = [];

// 1. Handle CREATE Action (Add New User)
if (isset($_POST['create_user'])) {
    $fullname = $conn->real_escape_string(trim($_POST['fullname']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = md5(trim($_POST['password'])); 
    $address = $conn->real_escape_string(trim($_POST['address']));
    $user_type = $conn->real_escape_string($_POST['user_type']);

    $checkSql = "SELECT * FROM tblUser WHERE email='$email' OR username='$username'";
    if ($conn->query($checkSql)->num_rows > 0) {
        $message = "<span style='color:red;'>Error: Email or Username already exists!</span>";
    } else {
        $sqlInsert = "INSERT INTO tblUser (fullname, email, username, password_hash, address, verification_status, user_type) 
                      VALUES ('$fullname', '$email', '$username', '$password', '$address', 'Verified', '$user_type')";
        if ($conn->query($sqlInsert)) {
            $message = "New user successfully created!";
        }
    }
}

// 2. Handle FETCH Action (Load details for Editing)
if (isset($_POST['edit_user_btn'])) {
    $userId = (int)$_POST['user_id'];
    $result = $conn->query("SELECT * FROM tblUser WHERE user_id = $userId");
    if ($result->num_rows > 0) {
        $editUser = $result->fetch_assoc();
        $editMode = true;
    }
}

// 3. Handle UPDATE Action (Save Edited Details)
if (isset($_POST['update_user'])) {
    $userId = (int)$_POST['user_id'];
    $fullname = $conn->real_escape_string(trim($_POST['fullname']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $username = $conn->real_escape_string(trim($_POST['username']));
    $address = $conn->real_escape_string(trim($_POST['address']));
    $user_type = $conn->real_escape_string($_POST['user_type']);
    $status = $conn->real_escape_string($_POST['verification_status']);

    $sqlUpdate = "UPDATE tblUser SET 
                  fullname='$fullname', email='$email', username='$username', 
                  address='$address', user_type='$user_type', verification_status='$status' 
                  WHERE user_id = $userId";

    if ($conn->query($sqlUpdate)) {
        $message = "User details updated successfully!";
        $editMode = false;
    } else {
        $message = "<span style='color:red;'>Error updating user: " . $conn->error . "</span>";
    }
}

// 4. Handle VERIFY Action
if (isset($_POST['verify_user'])) {
    $userId = (int)$_POST['user_id'];
    $conn->query("UPDATE tblUser SET verification_status = 'Verified' WHERE user_id = $userId");
    $message = "User successfully verified!";
}

// 5. Handle DELETE Action
if (isset($_POST['delete_user'])) {
    $userId = (int)$_POST['user_id'];
    if ($userId != 1) { 
        $conn->query("DELETE FROM tblUser WHERE user_id = $userId");
        $message = "User successfully deleted.";
    }
}

// 6. Handle ITEM APPROVAL Action
if (isset($_POST['approve_item'])) {
    $itemId = (int)$_POST['item_id'];
    $conn->query("UPDATE tblClothes SET listing_status = 'Active' WHERE item_id = $itemId");
    $message = "Item successfully approved!";
}

// Fetch all users and pending items
$resultUsers = $conn->query("SELECT * FROM tblUser ORDER BY user_id ASC");
$resultPendingItems = $conn->query("SELECT * FROM tblClothes WHERE listing_status = 'Pending' ORDER BY item_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pastimes - Admin Portal</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        .admin-container { width: 90%; margin: 20px auto; background: #fff; padding: 20px; border: 2px solid #000; }
        .form-section { background-color: #fafafa; padding: 20px; border: 1px solid #ccc; margin-bottom: 30px; }
        .form-grid { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 15px; }
        .form-group { flex: 1 1 30%; display: flex; flex-direction: column; }
        .form-group input, .form-group select { padding: 8px; border: 1px solid #000; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background-color: #000; color: #fff; }
        .btn { padding: 6px 10px; border: none; cursor: pointer; font-weight: bold; color: white; margin-right: 5px; }
        .btn-create { background-color: #000; width: 100%; padding: 12px; }
        .btn-edit { background-color: #007bff; }
        .btn-verify { background-color: green; }
        .btn-delete { background-color: red; }
        .btn-update { background-color: #ff8c00; width: 100%; padding: 12px; }
        .action-form { display: inline-block; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="admin-container">
    <h2 style="text-align:center;">User & Inventory Management</h2>
    <?php if($message != "") echo "<p style='text-align:center; color:green;'>$message</p>"; ?>

    <!-- DYNAMIC FORM: SWITCHES BETWEEN ADD AND UPDATE -->
    <div class="form-section">
        <?php if ($editMode): ?>
            <h3>Edit User: <?php echo htmlspecialchars($editUser['fullname']); ?></h3>
            <form method="POST">
                <input type="hidden" name="user_id" value="<?php echo $editUser['user_id']; ?>">
                <div class="form-grid">
                    <div class="form-group"><label>Full Name:</label><input type="text" name="fullname" value="<?php echo htmlspecialchars($editUser['fullname']); ?>" required></div>
                    <div class="form-group"><label>Email:</label><input type="email" name="email" value="<?php echo htmlspecialchars($editUser['email']); ?>" required></div>
                    <div class="form-group"><label>Username:</label><input type="text" name="username" value="<?php echo htmlspecialchars($editUser['username']); ?>" required></div>
                    <div class="form-group"><label>Delivery Address:</label><input type="text" name="address" value="<?php echo htmlspecialchars($editUser['address']); ?>" required></div>
                    <div class="form-group">
                        <label>Account Type:</label>
                        <select name="user_type">
                            <option value="buyer" <?php if($editUser['user_type'] == 'buyer') echo 'selected'; ?>>Buyer</option>
                            <option value="seller" <?php if($editUser['user_type'] == 'seller') echo 'selected'; ?>>Seller</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status:</label>
                        <select name="verification_status">
                            <option value="Pending" <?php if($editUser['verification_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="Verified" <?php if($editUser['verification_status'] == 'Verified') echo 'selected'; ?>>Verified</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="update_user" class="btn btn-update">Update User Details</button>
                <p style="text-align:center;"><a href="admin.php">Cancel Edit</a></p>
            </form>
        <?php else: ?>
            <h3>+ Add New User</h3>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group"><label>Full Name:</label><input type="text" name="fullname" required></div>
                    <div class="form-group"><label>Email:</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Username:</label><input type="text" name="username" required></div>
                    <div class="form-group"><label>Password:</label><input type="password" name="password" required></div>
                    <div class="form-group"><label>Delivery Address:</label><input type="text" name="address" required></div>
                    <div class="form-group">
                        <label>Account Type:</label>
                        <select name="user_type"><option value="buyer">Buyer</option><option value="seller">Seller</option></select>
                    </div>
                </div>
                <button type="submit" name="create_user" class="btn btn-create">Create User</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- USER LIST TABLE -->
    <h3>Current System Users</h3>
    <table>
        <tr>
            <th>Full Name</th>
            <th>Email</th>
            <th>Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $resultUsers->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo ucfirst($row['user_type']); ?></td>
            <td><?php echo $row['verification_status']; ?></td>
            <td>
                <!-- Edit Button -->
                <form method="POST" class="action-form">
                    <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                    <button type="submit" name="edit_user_btn" class="btn btn-edit">Edit</button>
                </form>

                <?php if ($row['verification_status'] == 'Pending'): ?>
                    <form method="POST" class="action-form">
                        <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                        <button type="submit" name="verify_user" class="btn btn-verify">Verify</button>
                    </form>
                <?php endif; ?>

                <?php if ($row['user_type'] != 'admin'): ?>
                    <form method="POST" class="action-form" onsubmit="return confirm('Delete this user?');">
                        <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                        <button type="submit" name="delete_user" class="btn btn-delete">Delete</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- ITEM APPROVAL TABLE -->
    <h3 style="margin-top: 40px; border-top: 2px solid #ccc; padding-top: 20px;">Pending Clothing Approvals</h3>
    <table>
        <tr><th>Image</th><th>Title</th><th>Seller</th><th>Price</th><th>Action</th></tr>
        <?php while($itemRow = $resultPendingItems->fetch_assoc()): ?>
            <tr>
                <td><img src="<?php echo htmlspecialchars($itemRow['image_path']); ?>" style="width:50px;"></td>
                <td><?php echo htmlspecialchars($itemRow['title']); ?></td>
                <td><?php echo htmlspecialchars($itemRow['seller_username']); ?></td>
                <td>R<?php echo number_format($itemRow['price'], 2); ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="item_id" value="<?php echo $itemRow['item_id']; ?>">
                        <button type="submit" name="approve_item" class="btn btn-verify">Approve</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>