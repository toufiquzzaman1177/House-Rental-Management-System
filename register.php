<?php
include 'db.php';
include 'header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role  = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE email=?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        echo "<p style='color:red;'>❌ Email already registered!</p>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO Users (name,email,phone,role,password) VALUES (?,?,?,?,?)");
        $stmt->execute([$name,$email,$phone,$role,$password]);
        echo "<p style='color:green;'>✅ Registration successful! You can now login.</p>";
    }
}
?>

<div class="card">
    <h2>Register</h2>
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
        </select>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button><a href="login.php"> Register </a></button>
    </form>
</div>

<?php include 'footer.php'; ?>
