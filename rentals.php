<?php
include 'db.php';
//include 'header.php';

// Insert Rental
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $property_id = $_POST['property_id'];
    $tenant_id   = $_POST['tenant_id'];
    $start_date  = $_POST['start_date'];
    $end_date    = $_POST['end_date'];
    $rent_amount = $_POST['rent_amount'];
    $status      = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO Rentals (property_id, tenant_id, start_date, end_date, rent_amount, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$property_id, $tenant_id, $start_date, $end_date, $rent_amount, $status]);

    echo "<p style='color:green;'>✅ Rental added successfully!</p>";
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
    <h2>Add Rental</h2>
    <form method="post">
        <label>Property:</label>
        <select name="property_id" required>
            <option value="">-- Select Property --</option>
            <?php
            $properties = $pdo->query("SELECT property_id, title FROM Properties WHERE status='available'");
            while ($prop = $properties->fetch()) {
                echo "<option value='{$prop['property_id']}'>{$prop['title']}</option>";
            }
            ?>
        </select>

        <label>Tenant:</label>
        <select name="tenant_id" required>
            <option value="">-- Select Tenant --</option>
            <?php
            $tenants = $pdo->query("SELECT user_id, name FROM Users WHERE role='tenant'");
            while ($tenant = $tenants->fetch()) {
                echo "<option value='{$tenant['user_id']}'>{$tenant['name']}</option>";
            }
            ?>
        </select>

        <label>Start Date:</label>
        <input type="date" name="start_date" required>

        <label>End Date:</label>
        <input type="date" name="end_date">

        <label>Rent Amount:</label>
        <input type="number" step="0.01" name="rent_amount" required>

        <label>Status:</label>
        <select name="status">
            <option value="active">Active</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>

        <button type="submit">Add Rental</button>
    </form>
</div>

<div class="card">
    <h2>All Rentals</h2>
    <table class="table">
        <tr>
            <th>ID</th><th>Property</th><th>Tenant</th><th>Start Date</th><th>End Date</th><th>Rent Amount</th><th>Status</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT r.rental_id, p.title AS property, u.name AS tenant, r.start_date, r.end_date, r.rent_amount, r.status 
                             FROM Rentals r
                             JOIN Properties p ON r.property_id=p.property_id
                             JOIN Users u ON r.tenant_id=u.user_id
                             ORDER BY r.rental_id DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>
                    <td>{$row['rental_id']}</td>
                    <td>{$row['property']}</td>
                    <td>{$row['tenant']}</td>
                    <td>{$row['start_date']}</td>
                    <td>{$row['end_date']}</td>
                    <td>{$row['rent_amount']}</td>
                    <td>{$row['status']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>
