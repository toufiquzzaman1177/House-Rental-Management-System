<?php
include 'db.php';
//include 'header.php';

// Insert Payment
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rental_id    = $_POST['rental_id'];
    $amount       = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $method       = $_POST['method'];

    $stmt = $pdo->prepare("INSERT INTO Payments (rental_id, amount, payment_date, method) VALUES (?, ?, ?, ?)");
    $stmt->execute([$rental_id, $amount, $payment_date, $method]);

    echo "<p style='color:green;'>✅ Payment added successfully!</p>";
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
    <h2>Add Payment</h2>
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

        <label>Amount:</label>
        <input type="number" step="0.01" name="amount" required>

        <label>Payment Date:</label>
        <input type="date" name="payment_date" required>

        <label>Method:</label>
        <select name="method">
            <option value="cash">Cash</option>
            <option value="bank">Bank</option>
            <option value="online">Online</option>
        </select>

        <button type="submit">Add Payment</button>
    </form>
</div>

<div class="card">
    <h2>All Payments</h2>
    <table class="table">
        <tr>
            <th>ID</th><th>Rental</th><th>Tenant</th><th>Property</th><th>Amount</th><th>Date</th><th>Method</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT pay.payment_id, r.rental_id, u.name AS tenant, p.title AS property, 
                                    pay.amount, pay.payment_date, pay.method
                             FROM Payments pay
                             JOIN Rentals r ON pay.rental_id=r.rental_id
                             JOIN Properties p ON r.property_id=p.property_id
                             JOIN Users u ON r.tenant_id=u.user_id
                             ORDER BY pay.payment_id DESC");
        while ($row = $stmt->fetch()) {
            echo "<tr>
                    <td>{$row['payment_id']}</td>
                    <td>Rental #{$row['rental_id']}</td>
                    <td>{$row['tenant']}</td>
                    <td>{$row['property']}</td>
                    <td>{$row['amount']}</td>
                    <td>{$row['payment_date']}</td>
                    <td>{$row['method']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>
