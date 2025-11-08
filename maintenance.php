<?php
include 'db.php';
//include 'header.php';

// Insert Maintenance Request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rental_id    = $_POST['rental_id'];
    $description  = $_POST['description'];
    $status       = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO MaintenanceRequests (rental_id, description, status) VALUES (?, ?, ?)");
    $stmt->execute([$rental_id, $description, $status]);

    echo "<p style='color:green;'>✅ Maintenance request added successfully!</p>";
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
    <h2>Add Maintenance Request</h2>
    <form method="post">
        <label>Rental:</label>
        <select name="rental_id" required>
            <option value="">-- Select Rental --</option>
            <?php
            $rentals = $pdo->query("SELECT r.rental_id, p.title, u.name 
                                    FROM Rentals r
                                    JOIN Properties p ON r.property_id=p.property_id
                                    JOIN Users u ON r.tenant_id=u.user_id");
            while ($rental = $rentals->fetch()) {
                echo "<option value='{$rental['rental_id']}'>Rental #{$rental['rental_id']} - {$rental['title']} ({$rental['name']})</option>";
            }
            ?>
        </select>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Status:</label>
        <select name="status">
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="resolved">Resolved</option>
        </select>

        <button type="submit">Add Request</button>
    </form>
</div>

<div class="card">
    <h2>All Maintenance Requests</h2>
    <table class="table">
        <tr>
            <th>ID</th><th>Rental</th><th>Tenant</th><th>Property</th><th>Description</th><th>Status</th><th>Date</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT m.request_id, r.rental_id, u.name AS tenant, p.title AS property,
                                    m.description, m.status, m.request_date
                             FROM MaintenanceRequests m
                             JOIN Rentals r ON m.rental_id=r.rental_id
                             JOIN Properties p ON r.property_id=p.property_id
                             JOIN Users u ON r.tenant_id=u.user_id
                             ORDER BY m.request_id DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>
                    <td>{$row['request_id']}</td>
                    <td>Rental #{$row['rental_id']}</td>
                    <td>{$row['tenant']}</td>
                    <td>{$row['property']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['request_date']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>
