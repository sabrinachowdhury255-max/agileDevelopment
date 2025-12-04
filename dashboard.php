<?php 
require 'config.php';
require 'header.php';
require_login();

/* ------------------------------
   FETCH TOTAL CONTACT COUNT
--------------------------------*/
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM contacts 
    WHERE user_id = ? 
      AND deleted_at IS NULL
");
$stmt->execute([$_SESSION['user_id']]);
$total_contacts = $stmt->fetchColumn();

/* ------------------------------
   FETCH RECENT CONTACTS
--------------------------------*/
$stmt = $pdo->prepare("
    SELECT 
        c.id, 
        c.name, 
        c.phone, 
        c.country_code,
        c.email, 
        c.is_favourite,
        a.city, 
        a.state
    FROM contacts c
    LEFT JOIN address a ON c.id = a.contact_id
    WHERE c.user_id = ? 
      AND c.deleted_at IS NULL
    ORDER BY c.created_at DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$contacts = $stmt->fetchAll();

/* ------------------------------
   FETCH UPCOMING REMINDERS
   (Backend query: gets only valid future reminders)
--------------------------------*/
$stmt = $pdo->prepare("
    SELECT 
        id,
        name,
        reminder_note,
        reminder_date,
        reminder_time
    FROM contacts
    WHERE user_id = ?
      AND is_favourite = 1
      AND reminder_note IS NOT NULL 
      AND reminder_note != ''
      AND reminder_date IS NOT NULL
      AND reminder_time IS NOT NULL
      AND STR_TO_DATE(CONCAT(reminder_date, ' ', reminder_time, ':00'), '%Y-%m-%d %H:%i:%s') >= NOW()
    ORDER BY 
        reminder_date ASC,
        reminder_time ASC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$reminders = $stmt->fetchAll();


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Contact Book</title>

    <style>

/* ==========================
   Dashboard Styling
   ========================== */
:root {
  --primary: #5d6df7;
  --primary-dark: #4a5bd9;
  --primary-light: #e8edff;
  --secondary: #6b7280;
  --accent: #8b5cf6;
  --success: #10b981;
  --warning: #f59e0b;
  --danger: #ef4444;
  --light: #f8fafc;
  --dark: #1f2937;
  --darker: #111827;
  --border: #e5e7eb;
  --shadow: rgba(0, 0, 0, 0.08);
  --shadow-hover: rgba(0, 0, 0, 0.15);
}

body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
    font-family: "Segoe UI", Tahoma, sans-serif;
    margin: 0;
    padding: 0;
}

.dash-container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px 60px;
}

/* Quick Actions */
.quick-actions h2,
.recent-contacts h2 {
    text-align: center;
    font-size: 32px;
    color: var(--darker);
    margin-bottom: 30px;
    font-weight: 700;
    position: relative;
    padding-bottom: 10px;
}

.quick-actions h2::after,
.recent-contacts h2::after {
    content: '';
    position: absolute;
    left: 50%;
    bottom: 0;
    width: 80px;
    height: 4px;
    transform: translateX(-50%);
    background: linear-gradient(90deg, var(--primary), var(--accent));
    border-radius: 4px;
}

.action-buttons {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
}

.action-btn {
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 30px 25px;
    text-decoration: none;
    text-align: center;
    color: var(--dark);
    box-shadow: 0 4px 20px var(--shadow);
    transition: .3s;
}

.action-btn:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px var(--shadow-hover);
}

.icon {
    font-size: 40px;
    margin-bottom: 12px;
}

/* Overview Cards */
.overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px,1fr));
    gap: 30px;
    margin-top: 40px;
}

.card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    border: 1px solid var(--border);
    box-shadow: 0 6px 20px var(--shadow);
}

.stat-card p {
    font-size: 42px;
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary), var(--accent));
    -webkit-text-fill-color: transparent;
    -webkit-background-clip: text;
}

/* Recent contacts section */
.contact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px,1fr));
    gap: 30px;
    margin-top: 20px;
}

.contact-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px;
    position: relative;
    box-shadow: 0 4px 20px var(--shadow);
    transition: .3s;
}

.contact-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px var(--shadow-hover);
}

/* Favourite star */
.star-icon {
    float: right;
    font-size: clamp(20px, 4vw, 32px); /* Responsive size */
    text-decoration: none;
    display: inline-block;
    margin-left: 10px;
    cursor: pointer;
    transition: transform 0.2s ease;
}

/* Hover effect */
.star-icon:hover {
    transform: scale(1.15);
}

/* Fix float issues on small screens */
@media (max-width: 480px) {
    .star-icon {
        float: none;
        display: inline-block;
        margin-left: 0;
        position: absolute;
        right: 15px;
        top: 15px;
    }

    .contact-card { 
        position: relative; 
    }
}

footer {
    text-align: center;
    padding: 25px;
    background: white;
    border-top: 1px solid var(--border);
    margin-top: 40px;
    color: var(--secondary);
}

</style>

</head>
<body>

<main class="dash-container">

    <!-- Quick Actions Section -->
    <section class="quick-actions">
        <h2>Quick Actions</h2>

        <div class="action-buttons">
            <a href="add_contact.php" class="action-btn">
                <div class="icon">➕</div>
                <div class="text">Add New Contact</div>
            </a>

            <a href="view_contacts.php" class="action-btn">
                <div class="icon">👥</div>
                <div class="text">View All Contacts</div>
            </a>

            <a href="manage_groups.php" class="action-btn">
                <div class="icon">📂</div>
                <div class="text">Manage Categories</div>
            </a>
        </div>
    </section>

    <!-- Overview -->
    <section class="overview">
        <div class="card stat-card">
            <h3>Total Contacts</h3>
            <p><?= (int)$total_contacts; ?></p>
        </div>

        <div class="card stat-card">
            <h3>Welcome Back</h3>
            <p><?= htmlspecialchars($_SESSION['user_name']); ?></p>
        </div>
    </section>

    <!-- Recent Contacts -->
    <section class="recent-contacts">
        <h2>Recent Contacts</h2>

        <?php if (empty($contacts)): ?>
            <div class="no-data">
                <p>You have no contacts yet. <a href="add_contact.php">Add your first contact</a>.</p>
            </div>
        <?php else: ?>

        <div class="contact-grid">

            <?php foreach ($contacts as $c): ?>
                <div class="contact-card">

                <!-- 🔹 FRONTEND: Display contact name and favourite status -->
<h3>
    <?= htmlspecialchars($c['name']); ?>

    <!-- ⭐ If contact is already favourite, show non-clickable gold star -->
    <?php if ($c['is_favourite'] == 1): ?>
        <span 
            class="star-icon"
            title="Already in favourites"
            style="color: gold; filter: drop-shadow(0 0 6px gold); cursor: default;">
            ★
        </span>

    <?php else: ?>

        <!-- ☆ If not favourite, show clickable star that adds to favourites -->
        <a href="add_favourites.php?id=<?= $c['id']; ?>"
           class="star-icon"
           title="Add to favourites"
           style="color: #ccc; text-decoration:none; filter: drop-shadow(0 0 4px #999);">
            ☆
        </a>

    <?php endif; ?>

                    </h3>

                    <!-- Contact details -->
                    <p>📞 <?= htmlspecialchars($c['country_code'] . " " . $c['phone']); ?></p>
                    <p>✉️ <?= $c['email'] ?: '—'; ?></p>
                    <p>📍 <?= ($c['city'] || $c['state']) ? htmlspecialchars($c['city'] . ", " . $c['state']) : '—'; ?></p>
                </div>
            <?php endforeach; ?>

        </div>

        <?php endif; ?>
    </section>

</main>

<!-- 🔔 FRONTEND: Upcoming reminders section (only shows future reminders from favourite contacts) -->
<section class="recent-contacts">
  <h2>Upcoming Reminders</h2>

  <?php if (empty($reminders)): ?>
    <!-- 📭 If no reminders found, show empty state message -->
    <div class="no-data">
      <p>No reminders set yet. Edit a favourite contact to add one.</p>
    </div>

  <?php else: ?>
    <div class="contact-grid">

      <!-- 🔁 Loop through each reminder and display its details -->
      <?php foreach ($reminders as $r): ?>
      <div class="card contact-card">

        <!-- 👤 Show contact name -->
        <h3>
          <?= htmlspecialchars($r['name']); ?>
        </h3>

        <!-- 📝 Show reminder note, date, and time -->
        <p>🗒️ <?= htmlspecialchars($r['reminder_note']); ?></p>
        <p>📅 <?= htmlspecialchars($r['reminder_date']); ?></p>
        <p>⏰ <?= htmlspecialchars($r['reminder_time']); ?></p>

      </div>
      <?php endforeach; ?>

    </div>
  <?php endif; ?>
</section>

<footer>
    <p>&copy; 2025 Contact Book - Dashboard</p>
</footer>

</body>
</html>

