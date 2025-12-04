<?php

require 'config.php';
require_login();

$contact_id = $_GET['contact_id'] ?? null;

// 🔍 Fetch the logged-in user's hashed password from database
$stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$error = "";

// 📨 Handle password form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 🔑 Password entered by the user
    $enteredPassword = $_POST['password'];

    // 🔐 Verify the password using PHP's built-in password hashing system
    if (password_verify($enteredPassword, $user['password'])) {

        // ✅ If password matches, allow access to the favourite edit page
        $_SESSION['fav_auth'] = true;

        header("Location: edit_favourites.php?id=" . $contact_id);
        exit;

    } else {
        // ❌ If password is wrong, show error message
        $error = "Incorrect password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Favourite Edit Login</title>

    <style>
        /* 🎨 Page background and full-screen layout */
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #5d6df7, #8b5cf6);
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* 📦 Password verification box styling */
        .login-box {
            width: 380px;
            background: #fff;
            padding: 35px 30px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.18);
            animation: fadeIn 0.5s ease-in-out;
        }

        /* ✨ Smooth fade-in animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* 🏷️ Title styling */
        .login-box h2 {
            margin: 0 0 10px;
            text-align: center;
            font-size: 26px;
            color: #333;
            font-weight: 700;
        }

        /* 🧾 Small explanatory text */
        .login-box p {
            text-align: center;
            color: #555;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* 🔑 Password input field */
        .input-field {
            width: 100%;
            padding: 12px;
            font-size: 15px;
            border-radius: 10px;
            border: 1px solid #d5d5d5;
            background: #fafafa;
            margin-bottom: 18px;
            transition: .2s ease;
        }

        /* ✨ Highlight input when user clicks */
        .input-field:focus {
            border-color: #6b6bff;
            box-shadow: 0 0 6px rgba(107,107,255,0.4);
            outline: none;
            background: #fff;
        }

        /* 🔘 Submit button styling */
        .login-btn {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6b6bff, #8f67f7);
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
        }

        /* 📌 Button hover animation */
        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(90,90,255,0.3);
        }

        /* ❌ Error message styling */
        .error-msg {
            background: #ffe2e2;
            padding: 10px;
            border-left: 4px solid #ff4d4d;
            border-radius: 8px;
            margin-bottom: 12px;
            color: #b30000;
            font-size: 14px;
        }
    </style>

</head>

<body>

    <!-- 🔐 Password verification box for secure favourite editing -->
    <div class="login-box">
        <h2>Secure Access</h2>
        <p>To edit this contact, please verify your password.</p>

        <!-- ❌ Show error message if password is incorrect -->
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- 📝 Form where user enters their password -->
        <form method="POST">
            <input 
                type="password" 
                name="password" 
                class="input-field"
                placeholder="Enter your password"
                required
            >

            <!-- ▶️ Submit password to continue -->
            <button type="submit" class="login-btn">Continue</button>
        </form>
    </div>

</body>
</html>
