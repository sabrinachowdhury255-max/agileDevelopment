<?php 
require 'config.php';        
require 'header.php';       
require_login();             

// ----------------------------------------------------
// VALIDATION: ID must exist to know which favourite 
// ----------------------------------------------------
if (!isset($_GET['id'])) {
    header("Location: favourites.php");
    exit;
}

// Get the favourite contact ID from the URL safely
$id = (int)$_GET['id'];


// 🔍 Load a favourite contact safely (only if it belongs to the logged-in user)
function loadContact($pdo, $id) {
    $stmt = $pdo->prepare("
        SELECT * FROM contacts 
        WHERE id = ? AND user_id = ? AND is_favourite = 1
    ");
    $stmt->execute([$id, $_SESSION['user_id']]);
    return $stmt->fetch();
}

//  Fetch the favourite contact data using the secure loader function
$contact = loadContact($pdo, $id);

// Block access if the favourite contact doesn't exist or doesn't belong to this user
if (!$contact) {
    exit("❌ Favourite contact not found or you are not allowed to edit it.");
}

//  Store validation errors (used to show messages after form submission)
$errors = [];

// 🔁 Restore previous validation errors and reload contact data after a failed form submission
if (!empty($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);
    $contact = loadContact($pdo, $id);
}

// 🔧 Load the saved extra favourite settings for this contact (if any exist)
$settingsStmt = $pdo->prepare("
    SELECT * FROM favourite_settings 
    WHERE user_id = ? AND contact_id = ?
");
$settingsStmt->execute([$_SESSION['user_id'], $id]);
$settings = $settingsStmt->fetch();


//  Handle the form submission when the user edits a favourite contact
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //  Security check: confirm the logged-in user still owns this contact
    $ownerCheck = $pdo->prepare("SELECT id FROM contacts WHERE id = ? AND user_id = ?");
    $ownerCheck->execute([$id, $_SESSION['user_id']]);
    if (!$ownerCheck->fetch()) {
        exit("❌ You cannot edit this favourite contact.");
    }

    //  Get the updated form inputs sent by the user
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $note  = trim($_POST['reminder_note']);
    $date  = $_POST['reminder_date'];
    $time  = $_POST['reminder_time'];

    // Prepare today’s date and current time for validation later
    $today = date('Y-m-d');
    $now   = date('H:i');

    $errors = [];

    // Backend validation: Name and phone fields must not be empty
    if ($name === '')  $errors[] = "Name is required.";
    if ($phone === '') $errors[] = "Phone is required.";

    //  Validation: Reminder note must be 100 characters or less
    if (!empty($note) && strlen($note) > 100) {
        $errors[] = "Note cannot be more than 100 characters.";
    }

    // VALIDATION: Reminder date cannot be in the past
    if ($date !== "" && $date < $today) {
        $errors[] = "Reminder date cannot be in the past.";
    }

    // VALIDATION: If reminder is today, time must not be earlier than current time
    if ($date === $today) {
        if (!empty($time) && $time < $now) {
            $errors[] = "Reminder time cannot be earlier than the current time.";
        }
    }

    // VALIDATION: Email format check (if provided)
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }


    // ⭐ Optional setting: check if the user marked this contact as urgent
$is_urgent = isset($_POST['is_urgent']) ? 1 : 0;

// 🔢 Optional field: validate priority score (must be a number between 0 and 10)
$priority_score = trim($_POST['priority_score']);
if ($priority_score !== "") {
    if (!is_numeric($priority_score) || $priority_score < 0 || $priority_score > 10) {
        $errors[] = "Priority score must be between 0 and 10.";
    }
} else {
    $priority_score = null; // allow empty
}

// 🎨 Optional field: validate colour tag (max 20 characters or empty)
$colour_tag = trim($_POST['colour_tag']);
if ($colour_tag === "") {
    $colour_tag = null;
} else if (strlen($colour_tag) > 20) {
    $errors[] = "Colour tag cannot exceed 20 characters.";
}

// 📝 Optional field: validate description (must be 5+ characters if provided)
$description = trim($_POST['description']);
if ($description === "") {
    $description = null;
} else if (strlen($description) < 5) {
    $errors[] = "Description must be at least 5 characters long.";
}

// ❗ If any validation errors exist, save them and redirect back to the edit page
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: edit_favourites.php?id=" . $id);
    exit;
}


    // 🛠️ Update contact details and reminder fields (main edit functionality)
$stmt = $pdo->prepare("
    UPDATE contacts 
    SET name = ?, phone = ?, email = ?, reminder_note = ?, reminder_date = ?, reminder_time = ?
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$name, $phone, $email, $note, $date, $time, $id, $_SESSION['user_id']]);

// 🗂️ Save a snapshot of the reminder into history whenever a note or date is added
if (!empty($note) || !empty($date)) {

    $stmt2 = $pdo->prepare("
        INSERT INTO reminder_history 
            (contact_id, note, category, created_date, created_time, reminder_date, status)
        VALUES (?, ?, 'Personal', CURDATE(), CURTIME(), ?, 1)
    ");

    $stmt2->execute([$id, $note, $date]);
}

// ⭐ Check if the user filled in any extra settings (urgent, priority, colour, description)
$hasSettings =
    $is_urgent == 1 ||
    $priority_score !== null ||
    $colour_tag !== null ||
    $description !== null;

// 🗑️ If user cleared all settings, delete the existing settings record (if any)
if (!$hasSettings) {

    if (!empty($settings)) {
        $del = $pdo->prepare("
            DELETE FROM favourite_settings
            WHERE user_id = ? AND contact_id = ?
        ");
        $del->execute([ $_SESSION['user_id'], $id ]);
    }

    // (No insert needed when settings are cleared)
}


// ▶️ If user entered any extra settings, either insert a new row or update the existing one
else {

    // 🆕 Insert settings if none exist for this contact yet
    if (empty($settings)) {
        $stmt = $pdo->prepare("
            INSERT INTO favourite_settings 
            (user_id, contact_id, is_urgent, priority_score, colour_tag, description)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $_SESSION['user_id'], 
            $id,
            $is_urgent,
            $priority_score,
            $colour_tag,
            $description
        ]);

    } else {
        // 🔄 Update existing settings with the new values
        $stmt = $pdo->prepare("
            UPDATE favourite_settings
            SET is_urgent = ?, priority_score = ?, colour_tag = ?, description = ?
            WHERE user_id = ? AND contact_id = ?
        ");
        $stmt->execute([
            $is_urgent,
            $priority_score,
            $colour_tag,
            $description,
            $_SESSION['user_id'],
            $id
        ]);
    }
}

// ✅ Redirect user after successful update
header("Location: favourites.php?updated=1");
exit;
}
?>



<?php

// PROTECT THIS PAGE: Must pass favourite-login first
if (!isset($_SESSION['fav_auth']) || $_SESSION['fav_auth'] !== true) {
    header("Location: favourites.php");
    exit;
}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Favourite Contact</title>

    <style>
        /* NOTHING CHANGED BELOW — your CSS is EXACTLY the same */
        body {
            background: #f4f6fa;
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .edit-container {
            max-width: 650px;
            margin: 40px auto;
            background: #fff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 700;
            color: #333;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin: 25px 0 10px;
            color: #444;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #555;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccd1d9;
            font-size: 15px;
            margin-bottom: 18px;
            background: #fafbff;
            transition: .2s;
        }

        textarea {
            height: 90px;
        }

        input:focus, textarea:focus {
            border-color: #5d6df7;
            box-shadow: 0 0 5px rgba(93,109,247,.4);
            outline: none;
        }

        .reminder-box {
            background: #f3f4ff;
            border-left: 4px solid #5d6df7;
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .save-btn {
            width: 100%;
            background: linear-gradient(135deg, #5d6df7, #8b5cf6);
            color: #fff;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            margin-top: 10px;
            cursor: pointer;
            font-weight: bold;
            transition: .3s;
        }

        .save-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 16px rgba(93,109,247,0.3);
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-weight: 600;
            color: #5d6df7;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            background: #eef1ff;
        }

        .error {
            background: #ffe2e2;
            padding: 12px;
            border-left: 5px solid #ff4d4d;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #b30000;
            font-weight: 500;
        }
        
    </style>

</head>

<body>

<div class="edit-container">

    <h2>Edit Favourite Contact</h2>

    <!-- 🔔 Show backend validation errors returned after form submission -->
    <?php if (!empty($errors)): ?>
        <div class="error"><?= implode("<br>", array_map("htmlspecialchars", $errors)) ?></div>
    <?php endif; ?>

    <!-- 📝 Form for editing favourite contact details -->
    <form method="post">

        <!-- 📌 Contact basic information section -->
        <div class="section-title">Contact Information</div>

        <!-- 🖊️ Input: Contact name -->
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($contact['name']) ?>">

        <!-- 📞 Input: Phone number -->
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone']) ?>">

        <!-- 📧 Input: Email address -->
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($contact['email']) ?>">

        <!-- 🔔 Reminder settings section -->
        <div class="section-title">🔔 Reminder Settings</div>

        <!-- 💡 Info box explaining reminder usage -->
        <div class="reminder-box">
            Add a note & date to get reminded on your dashboard.
        </div>

        <!-- 📝 Input: Reminder note (max 100 chars) -->
        <label>Reminder Note</label>
        <textarea 
            name="reminder_note" 
            maxlength="100"
        ><?= htmlspecialchars($contact['reminder_note']) ?></textarea>

        <!-- 📅 Input: Reminder date (must be today or future) -->
        <label>Reminder Date</label>
        <input 
            type="date" 
            name="reminder_date" 
            min="<?= date('Y-m-d'); ?>" 
            value="<?= htmlspecialchars($contact['reminder_date']) ?>"
        >

        <!-- ⏰ Input: Reminder time -->
        <label>Reminder Time</label>
        <input type="time" name="reminder_time" value="<?= htmlspecialchars($contact['reminder_time']) ?>">


        <!-- ⭐ Extra favourite settings section -->
        <div class="section-title">⭐ Extra Favourite Settings</div>

        <!-- ❗ Checkbox: Is this contact urgent? -->
        <label>Is this urgent?</label>
        <input type="checkbox" name="is_urgent"
            <?= (!empty($settings) && $settings['is_urgent'] == 1) ? 'checked' : '' ?>>

        <!-- 🔢 Input: Priority score (optional number between 0–10) -->
        <label>Priority Score (0.00 - 10.00)</label>
        <input type="number" step="0.01" name="priority_score"
            value="<?= $settings['priority_score'] ?? '' ?>">

        <!-- 🎨 Input: Colour tag (max 20 chars) -->
        <label>Colour Tag</label>
        <input type="text" name="colour_tag" maxlength="20"
            value="<?= $settings['colour_tag'] ?? '' ?>">

        <!-- 📝 Input: Description (optional) -->
        <label>Description</label>
        <textarea name="description"><?= $settings['description'] ?? '' ?></textarea>

        <!-- 💾 Submit button to save changes -->
        <button type="submit" class="save-btn">Save Changes</button>

    </form>

    <!-- 🔙 Link back to favourite contacts list -->
    <a href="favourites.php" class="back-btn">← Back to Favourites</a>

</div>

</body>
</html>
