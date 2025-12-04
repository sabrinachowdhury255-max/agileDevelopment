<?php

require 'config.php';         

require_login();              
ob_start();                   

// 🔍 Validate that a contact ID is provided in the URL
if (!isset($_GET['id'])) {
    header("Location: favourites.php");
    exit;
}

$id = (int)$_GET['id'];   // 🆔 Convert ID to a safe integer value

// Backend security check: ensure the favourite contact belongs to the logged-in user
$stmt = $pdo->prepare("
    SELECT id FROM contacts 
    WHERE id = ? AND user_id = ? AND is_favourite = 1
");
$stmt->execute([$id, $_SESSION['user_id']]);
$contact = $stmt->fetch();

// ❌ If the contact is not found or not favourite, block unauthorized removal
if (!$contact) {
    header("Location: favourites.php?error=notfound");
    exit;
}

// 🗑️ Remove the contact from favourites by setting is_favourite = 0 (not deleting the contact)
$stmt = $pdo->prepare("
    UPDATE contacts 
    SET is_favourite = 0
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);

// ✅ Redirect back with a success message after removal
header("Location: favourites.php?removed=1");
exit;

ob_end_flush();  
?>
