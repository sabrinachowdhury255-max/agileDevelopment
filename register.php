<?php
require 'config.php'; // Load database connection

// Array to store error messages
$errors = [];
// Variable to track success status
$success = false;

// Check if registration form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data and remove extra spaces
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Basic validation checks
    if ($name === '' || $email === '' || $password === '') {
        $errors[] = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    } elseif ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    } else {

        // Check if email already exists in database
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {

            // Create new user account
            $hash = password_hash($password, PASSWORD_DEFAULT); // Hash password for security
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);
            $user_id = $pdo->lastInsertId(); // Get the new user's ID

            // Automatically add default categories for this user
            $defaultGroups = ['Family', 'Friends', 'Business', 'Work'];
            $groupStmt = $pdo->prepare('INSERT INTO groups (user_id, name) VALUES (?, ?)');
            foreach ($defaultGroups as $groupName) {
                $groupStmt->execute([$user_id, $groupName]); // Insert each default group
            }

            // Redirect to login page with success message
            header('Location: login.php?registered=1');
            exit; // Stop script execution
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Contact Book</title>
    <link rel="stylesheet" href="assets/home.css">
</head>
<body>
    <!-- Page header section -->
    <header class="small-header">
        <div class="container">
            <h1 class="logo">Contact Book</h1>
        </div>
    </header>

    <!-- Main content area -->
    <main class="auth-page">
        <div class="auth-card">
            <h2>Create Account</h2>
            <p class="subtitle">Sign up to manage your contacts</p>

            <!-- Show error messages if any exist -->
            <?php if (!empty($errors)): ?>
                <div class="error"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
            <?php endif; ?>

            <!-- Registration form -->
            <form method="post" action="register.php">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($name ?? '') ?>" required>

                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>

                <!-- Submit button -->
                <button type="submit" class="btn btn-primary full-width">Register</button>
            </form>

            <!-- Link to login page -->
            <p class="switch">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </main>

    <!-- Page footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Contact Book</p>
        </div>
    </footer>
</body>
</html>