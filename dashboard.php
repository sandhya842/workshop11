<?php
require 'config/session.php';

// Part 7.3: Handle Logout
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>
    <?php if (isLoggedIn()): ?>
    <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong></p>
    
    <a href="logout.php">
        <button type="button" style="cursor:pointer; background-color: #f44336; color: white; border: none; padding: 10px 20px;">
            Logout
        </button>
    </a>

<?php else: ?>
    <p>Please log in to access your account.</p>
    <a href="login.php"><button type="button">Login</button></a>
<?php endif; ?>
</body>
</html>