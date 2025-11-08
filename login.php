<?php
include 'db.php';
include 'header.php';
//session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM Users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        echo "<p style='color:green;'>✅ Login successful! Welcome, {$user['name']}.</p>";
    } else {
        echo "<p style='color:red;'>❌ Invalid email or password!</p>";
    }
}
?>

<div class="card">
    <h2>Login</h2>
    <form method="post">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <!--  <button type="submit">Login</button>  -->
          <button ><a href="users.php"> Login</a></button>
    </form>
</div>

<?php include 'footer.php'; ?>
