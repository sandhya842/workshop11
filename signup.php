<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    // Part 5: Validation
    if (!$email) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        // Part 3: Password Hashing
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Part 4: Prepared Statements
        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        try {
            $stmt->execute([$email, $hashed_password]);
            header("Location: login.php");
            exit;
        } catch (Exception $e) {
            $error = "Registration failed. Email may already exist.";
        }
    }
}
?>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Signup</button>
</form>
<?php if(isset($error)) echo "<p>$error</p>"; ?>