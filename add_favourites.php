<?php

require 'config.php';
require_login();

// 🔍 If no contact ID is provided, redirect user safely
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

// 🆔 Convert the received contact ID into a safe integer value
$id = (int)$_GET['id'];

// ⭐ BACKEND: Mark the selected contact as favourite (is_favourite = 1)
$stmt = $pdo->prepare("
    UPDATE contacts
    SET is_favourite = 1
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);

// ✅ Redirect back with success message after adding favourite
header("Location: dashboard.php?fav_added=1");
exit;
