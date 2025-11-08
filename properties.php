<?php
include 'db.php';
//include 'header.php';

// Insert Property
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_POST['owner_id'];
    $title    = $_POST['title'];
    $address  = $_POST['address'];
    $rent     = $_POST['rent'];
    $status   = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO Properties (owner_id, title, address, rent, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$owner_id, $title, $address, $rent, $status]);

    echo "<p style='color:green;'>✅ Property added successfully!</p>";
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
<h1>House Rental Management System</h1>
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
    <h2>Add Property</h2>
    <form method="post">
        <label>Owner:</label>
        <select name="owner_id" required>
            <option value="">-- Select Owner --</option>
            <?php
            $owners = $pdo->query("SELECT user_id, name FROM Users WHERE role='owner'");
            while ($owner = $owners->fetch()) {
                echo "<option value='{$owner['user_id']}'>{$owner['name']}</option>";
            }
            ?>
        </select>

        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Address:</label>
        <textarea name="address" required></textarea>

        <label>Rent:</label>
        <input type="number" step="0.01" name="rent" required>

        <label>Status:</label>
        <select name="status">
            <option value="available">Available</option>
            <option value="rented">Rented</option>
        </select>

        <button type="submit">Add Property</button>
    </form>
</div>

<div class="card">
    <h2>All Properties</h2>
    <table class="table">
        <tr>
            <th>ID</th><th>Owner</th><th>Title</th><th>Address</th><th>Rent</th><th>Status</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT p.property_id, u.name AS owner, p.title, p.address, p.rent, p.status 
                             FROM Properties p 
                             JOIN Users u ON p.owner_id=u.user_id 
                             ORDER BY p.property_id DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>
                    <td>{$row['property_id']}</td>
                    <td>{$row['owner']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['address']}</td>
                    <td>{$row['rent']}</td>
                    <td>{$row['status']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>
