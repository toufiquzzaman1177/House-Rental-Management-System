<?php
include 'db.php';
//include 'header.php';

// Insert Review
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $property_id = $_POST['property_id'];
    $tenant_id   = $_POST['tenant_id'];
    $rating      = $_POST['rating'];
    $comment     = $_POST['comment'];

    $stmt = $pdo->prepare("INSERT INTO Reviews (property_id, tenant_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$property_id, $tenant_id, $rating, $comment]);

    echo "<p style='color:green;'>✅ Review added successfully!</p>";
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
    <h2>Add Review</h2>
    <form method="post">
        <label>Property:</label>
        <select name="property_id" required>
            <option value="">-- Select Property --</option>
            <?php
            $properties = $pdo->query("SELECT property_id, title FROM Properties");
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

        <label>Rating (1-5):</label>
        <input type="number" name="rating" min="1" max="5" required>

        <label>Comment:</label>
        <textarea name="comment"></textarea>

        <button type="submit">Add Review</button>
    </form>
</div>

<div class="card">
    <h2>All Reviews</h2>
    <table class="table">
        <tr>
            <th>ID</th><th>Property</th><th>Tenant</th><th>Rating</th><th>Comment</th><th>Date</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT r.review_id, p.title AS property, u.name AS tenant, r.rating, r.comment, r.review_date
                             FROM Reviews r
                             JOIN Properties p ON r.property_id=p.property_id
                             JOIN Users u ON r.tenant_id=u.user_id
                             ORDER BY r.review_id DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>
                    <td>{$row['review_id']}</td>
                    <td>{$row['property']}</td>
                    <td>{$row['tenant']}</td>
                    <td>{$row['rating']}</td>
                    <td>{$row['comment']}</td>
                    <td>{$row['review_date']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>
