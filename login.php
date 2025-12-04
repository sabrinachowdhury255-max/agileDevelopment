```php
<?php
require 'config.php'; // Load database configuration

// Array to store error messages
$errors = [];

// Check if the form was submitted using POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get email from form and remove extra spaces
    $email = trim($_POST['email'] ?? '');
    // Get password from form
    $password = $_POST['password'] ?? '';

    // Check if email or password is empty
    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        // Prepare SQL to get user data by email
        $stmt = $pdo->prepare('SELECT id, password, name FROM users WHERE email = ?');

        // Execute query with email parameter
        $stmt->execute([$email]);

        // Fetch user data
        $user = $stmt->fetch();

        // Check if user exists and password matches with user
        if ($user && password_verify($password, $user['password'])) {

            // Create new session ID for security 
            session_regenerate_id(true);

            // Store user ID in session 
            $_SESSION['user_id'] = $user['id'];

            // Store user name in session
            $_SESSION['user_name'] = $user['name'];

            // Redirect to dashboard page
            header('Location: dashboard.php');
            
            // Stop script execution
            exit;
        } else {
            // Add error message for wrong credentials
            $errors[] = 'Invalid credentials.';
        }
    }
}

// Check if user came from registration page
$registered = isset($_GET['registered']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Contact Book</title>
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
            <h2>Welcome Back</h2>
            <p class="subtitle">Login to access your contacts</p>
            
            <!-- Show success message after registration -->
            <?php if ($registered): ?>
                <div class="success">Registration successful! Please log in.</div>
            <?php endif; ?>
            
            <!-- Show error messages if any exist -->
            <?php if (!empty($errors)): ?>
                <div class="error"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
            <?php endif; ?>

            <!-- Login form -->
            <form method="post" action="login.php">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>

                <!-- Submit button -->
                <button type="submit" class="btn btn-primary full-width">Login</button>
            </form>

            <!-- Link to registration page -->
            <p class="switch">Don't have an account? <a href="register.php">Register here</a></p>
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
```