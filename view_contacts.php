<?php 
require 'config.php';
require 'header.php';
require_login();

// ✅ Check if contact was successfully added or deleted (used for showing messages)
$added = isset($_GET['added']);
$deleted = isset($_GET['deleted']);

// 🔎 Read the selected category/group filter from the URL
$group_id = $_GET['group_id'] ?? '';

// 📂 Fetch all groups created by the logged-in user for the filter dropdown
$groupStmt = $pdo->prepare('SELECT id, name FROM groups WHERE user_id = ?');
$groupStmt->execute([$_SESSION['user_id']]);
$groups = $groupStmt->fetchAll();

// 📥 Fetch contacts filtered by group (if a group ID is selected)
if ($group_id !== '') {

    $stmt = $pdo->prepare('SELECT c.*, a.street, a.city, a.state, a.postal_code, g.name AS group_name
                           FROM contacts c
                           LEFT JOIN address a ON c.id = a.contact_id
                           LEFT JOIN groups g ON c.group_id = g.id
                           WHERE c.user_id = ? AND c.group_id = ? AND c.deleted_at IS NULL
                           ORDER BY c.name ASC');

    $stmt->execute([$_SESSION['user_id'], $group_id]);

} else {

    // 📥 If no group filter chosen, fetch ALL contacts for the user
    $stmt = $pdo->prepare('SELECT c.*, a.street, a.city, a.state, a.postal_code, g.name AS group_name
                           FROM contacts c
                           LEFT JOIN address a ON c.id = a.contact_id
                           LEFT JOIN groups g ON c.group_id = g.id
                           WHERE c.user_id = ? AND c.deleted_at IS NULL
                           ORDER BY c.name ASC');

    $stmt->execute([$_SESSION['user_id']]);
}

// 📦 Final list of contacts (with address + group info included)
$contacts = $stmt->fetchAll();


// ⭐ NEW — Load favourite_settings
$settingsStmt = $pdo->prepare("SELECT * FROM favourite_settings WHERE user_id = ?");
$settingsStmt->execute([$_SESSION['user_id']]);
$settings = $settingsStmt->fetchAll(PDO::FETCH_ASSOC);

// Organise by contact_id
$settingsByContact = [];
foreach ($settings as $s) {
    $settingsByContact[$s['contact_id']] = $s;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Contacts</title>

<?= /* YOUR FULL CSS — EXACTLY AS YOU SENT */ "" ?>

<style>
/* ===========================
       View Contacts - Cleaned Styles
       =========================== */

/* Color scheme */
:root {
  --primary: #4a6cf7;
  --primary-light: #eef2ff;
  --secondary: #6c757d;
  --success: #28a745;
  --danger: #dc3545;
  --light: #f8f9fa;
  --dark: #343a40;
  --border: #dee2e6;
  --shadow: rgba(0, 0, 0, 0.1);
}

body {
  background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: var(--dark);
  line-height: 1.6;
  margin: 0;
  padding: 0;
  min-height: 100vh;
}

/* -----------------------------------------
       ❌ REMOVED HEADER + NAVIGATION CSS
----------------------------------------- */

.contacts-container {
  max-width: 1200px;
  margin: 30px auto;
  padding: 20px;
}

h2 {
  text-align: center;
  color: var(--primary);
  font-weight: 700;
  font-size: 32px;
  margin-bottom: 30px;
  position: relative;
  padding-bottom: 15px;
}
h2:after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 80px;
  height: 4px;
  background: var(--primary);
  border-radius: 2px;
}

.message {
  padding: 12px 20px;
  border-radius: 8px;
  margin-bottom: 20px;
  text-align: center;
  font-weight: 500;
}
.success {
  background: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}

/* Search + Category filter bar */
.search-filter-bar {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  align-items: center;
  justify-content: space-between;
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px var(--shadow);
  margin-bottom: 30px;
}

select,
input[type="text"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 1px solid var(--border);
  font-size: 16px;
  transition: all 0.3s ease;
}

select:focus,
input[type="text"]:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.2);
}

.manage-link {
  background: var(--primary);
  color: white;
  padding: 10px 15px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}

#search {
  flex: 1;
  min-width: 250px;
  max-width: 400px;
}

/* Contact Grid */
.contact-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 25px;
  margin-top: 20px;
  align-items: start; /* ⭐ FIX FOR YOUR ISSUE */
}


.contact-card {
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 12px var(--shadow);
  transition: all 0.3s ease;
  border-top: 4px solid var(--primary);
}

.actions a {
  text-decoration: none !important;
  padding: 8px 15px;
  border-radius: 6px;
  font-weight: 500;
  transition: all 0.3s ease;
  flex: 1;
  text-align: center;
}

.actions {
  margin-top: 20px;
  display: flex;
  gap: 10px;
}

.actions a:first-child {
  background: var(--primary);
  color: white;
}

.actions a.delete {
  background: var(--danger);
  color: white;
}

/* Hidden */
.hidden {
  display: none !important;
}


/* Modal */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.5);
}
.modal-content {
  background: white;
  margin: 15% auto;
  padding: 0;
  border-radius: 12px;
  width: 90%;
  max-width: 450px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  overflow: hidden;
}
.modal-header {
  padding: 25px;
  text-align: center;
}
.modal-header h3 {
  margin: 0;
  font-size: 24px;
  font-weight: 700;
}
.modal-body {
  padding: 25px;
  text-align: center;
}
.modal-footer {
  padding: 25px;
  display: flex;
  gap: 12px;
}
.modal-btn {
  flex: 1;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
}
.modal-btn.confirm {
  background: var(--danger);
  color: white;
}
.modal-btn.cancel {
  background: var(--light);
}

</style>
</head>

<body>

<main class="contacts-container">

<h2>Your Contacts</h2>

<?php if ($added): ?>
<div class="message success">Contact added successfully.</div>
<?php endif; ?>

<?php if ($deleted): ?>
<div class="message success">Contact deleted successfully.</div>
<?php endif; ?>

<div class="search-filter-bar">
  <form method="get" style="display:flex; gap:10px;">
    <select name="group_id" onchange="this.form.submit()">
      <option value="">All Categories</option>
      <?php foreach ($groups as $g): ?>
        <option value="<?= $g['id'] ?>" <?= ($group_id == $g['id']) ? "selected" : "" ?>>
          <?= htmlspecialchars($g['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <a href="manage_groups.php" class="manage-link">⚙️ Manage Categories</a>

  <input type="text" id="search" placeholder="Search contacts by name, phone, or email...">
</div>


<div class="contact-grid" id="contactGrid">

<?php foreach ($contacts as $c): ?>

<div class="contact-card"
     data-name="<?= strtolower($c['name']); ?>"
     data-phone="<?= strtolower($c['phone']); ?>"
     data-email="<?= strtolower($c['email']); ?>">

<h3>
  <?= htmlspecialchars($c['name']); ?>

  <?php if ($c['is_favourite'] == 1): ?>
    <span style="float:right; font-size:30px; color:gold;">★</span>
  <?php else: ?>
    <a href="add_favourites.php?id=<?= $c['id']; ?>"
       style="float:right; font-size:30px; color:#ccc; text-decoration:none;">☆</a>
  <?php endif; ?>
</h3>

<p>📞 <?= htmlspecialchars($c['phone']); ?></p>
<p>✉️ <?= htmlspecialchars($c['email'] ?: '—'); ?></p>
<p>📂 <?= htmlspecialchars($c['group_name'] ?? 'Uncategorized'); ?></p>
<p>📍 
  <?php 
    $addr = array_filter([$c['street'], $c['city'], $c['state'], $c['postal_code']]);
    echo htmlspecialchars(empty($addr) ? "—" : implode(", ", $addr));
  ?>
</p>


<!-- ⭐ Show Extra Favourite Settings only when the contact is favourite + has saved settings -->
<?php 
if (
    $c['is_favourite'] == 1 &&
    !empty($settingsByContact[$c['id']]) &&
    (
        $settingsByContact[$c['id']]['is_urgent'] == 1 ||
        $settingsByContact[$c['id']]['priority_score'] !== null ||
        $settingsByContact[$c['id']]['colour_tag'] !== "" ||
        $settingsByContact[$c['id']]['description'] !== ""
    )
) {
    $s = $settingsByContact[$c['id']];
    echo '<div style="margin-top:15px; padding:12px; background:#f8f9ff; border-left:4px solid var(--primary); border-radius:8px;">';

    echo '<strong>⭐ Extra Favourite Settings</strong><br><br>';

    // 🔥 Urgent label 
    if ($s["is_urgent"] == 1) {
        echo '<p>🔥 <strong>Urgent Favourite</strong></p>';
    }

    // 🏆 Priority score display -->
    if ($s["priority_score"] !== null && $s["priority_score"] !== "") {
        echo '<p>🏆 Priority Score: <strong>' . htmlspecialchars($s["priority_score"]) . '</strong></p>';
    }

    // 🎨 Colour tag display -->
    if (!empty($s["colour_tag"])) {
        echo '<p>🎨 Colour Tag: <strong>' . htmlspecialchars($s["colour_tag"]) . '</strong></p>';
    }

    //📝 Description display -->
    if (!empty($s["description"])) {
        echo '<p>📝 Description: ' . htmlspecialchars($s["description"]) . '</p>';
    }

    echo '</div>';
}
?>


<!-- 📝 Actions for editing and deleting the contact -->
<div class="actions">
  <a href="edit_contact.php?id=<?= $c['id']; ?>">✏️ Edit</a>

  <!-- 🗑️ Delete button triggers the modal confirmation -->
  <a href="#" class="delete" data-id="<?= $c['id']; ?>" data-name="<?= htmlspecialchars($c['name']); ?>">
    🗑️ Delete
  </a>
</div>

</div>

<?php endforeach; ?>

</div>
</main>


<!-- 🗑️ DELETE MODAL (frontend confirmation popup) -->
<div id="deleteModal" class="modal">
  <div class="modal-content">

    <div class="modal-header">
      <h3>Delete Contact</h3>
    </div>

    <div class="modal-body">
      <p>Are you sure you want to delete <strong id="contactName"></strong>?</p>
    </div>

    <div class="modal-footer">
      <button class="modal-btn cancel">Cancel</button>
      <button class="modal-btn confirm">Delete</button>
    </div>

  </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", () => {

  // 🔍 LIVE SEARCH: Filters contacts by name/phone/email as user types
  const search = document.getElementById("search");
  const cards = document.querySelectorAll(".contact-card");

  search.addEventListener("input", () => {
    let q = search.value.toLowerCase();

    cards.forEach(card => {
      let match =
        card.dataset.name.includes(q) ||
        card.dataset.phone.includes(q) ||
        card.dataset.email.includes(q);

      card.classList.toggle("hidden", !match);
    });
  });

  // 🗑️ DELETE MODAL HANDLING (open modal, show name, confirm delete)
  const modal = document.getElementById("deleteModal");
  const nameSpan = document.getElementById("contactName");
  let deleteId = null;

  // 👇 Open modal when clicking a delete button
  document.querySelectorAll(".delete").forEach(btn => {
    btn.addEventListener("click", e => {
      e.preventDefault();

      deleteId = btn.dataset.id;
      nameSpan.textContent = btn.dataset.name;

      modal.style.display = "block";
    });
  });

  // ❌ Close modal when user clicks "Cancel"
  document.querySelector(".modal-btn.cancel").addEventListener("click", () => {
    modal.style.display = "none";
  });

  // ✅ Confirm delete → redirect to delete_contact.php with the ID
  document.querySelector(".modal-btn.confirm").addEventListener("click", () => {
    if (deleteId) {
      window.location.href = "delete_contact.php?id=" + deleteId;
    }
  });

  // 🖱️ Close modal if user clicks outside the modal box
  window.onclick = e => {
    if (e.target === modal) modal.style.display = "none";
  };
});
</script>

</body>
</html>
