
<?php
include 'db.php';
//include 'header.php';

// Insert User
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role  = $_POST['role'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO Users (name, email, phone, role, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $role, $pass]);

    echo "<p style='color:green;'>✅ User added successfully!</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RentEase</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
<div class="container">
<h1>RentEase</h1>
<nav>
<a href="index.php">Home</a>
<a href="users.php">Users</a>
<a href="properties.php">Properties</a>
<a href="rentals.php">Rentals</a>
<a href="payments.php">Payments</a>
<a href="maintenance.php">Maintenance</a>
<a href="reviews.php">Reviews</a>

 <?php
            session_start();
            if(isset($_SESSION['user_id'])) {
                echo "<span style='color:#fff; margin-left:10px;'>Hello, {$_SESSION['name']}</span>";
                echo "<a href='logout.php'>Logout</a>";
            } else {
                echo "<a href='login.php'>Login</a>";
                echo "<a href='register.php'>Register</a>";
            }
            ?>
</nav>
</div>
</header>
<main class="container">



<div class="card">
    <h2>Add User</h2>
    <form method="post">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Phone:</label>
        <input type="text" name="phone">

        <label>Role:</label>
        <select name="role" required>
            <option value="tenant">Tenant</option>
            <option value="owner">Owner</option>
            <option value="admin">Admin</option>
        </select>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Add User</button>
    </form>
</div>

<div class="card">
    <h2>All Users</h2>
    <table class="table">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT user_id, name, email, phone, role FROM Users ORDER BY user_id DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>
                    <td>{$row['user_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['role']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>
