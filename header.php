<?php

// Start session only if it isn't already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Simple helper function: checks if a user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}
?>

<style>
/* ---------- HEADER NAV BAR ---------- */

.main-header {
    background: #ffffff;
    padding: 18px 0;
    box-shadow: 0 2px 12px rgba(0,0,0,0.10);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.nav-container {
    max-width: 1250px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 25px;
}

.site-logo {
    font-size: 24px;
    font-weight: 700;
    color: #4a6cf7;
    text-decoration: none;
    letter-spacing: 0.5px;
}

.nav-menu {
    display: flex;
    align-items: center;
}

.nav-menu a {
    margin-left: 22px;
    text-decoration: none;
    color: #4b5563;
    font-size: 15px;
    font-weight: 500;
    padding: 8px 14px;
    border-radius: 6px;
    transition: 0.25s ease;
}

.nav-menu a:hover {
    background: #eef2ff;
    color: #4a6cf7;
}

.logout-btn {
    color: #dc3545 !important;
    font-weight: 600;
}

.logout-btn:hover {
    background: #ffe5e5;
    color: #b02a37 !important;
}

/* Optional active link highlight */
.nav-menu a.active {
    background: #eef2ff;
    color: #4a6cf7;
}
</style>


<!-- ---------- HEADER SECTION WITH NAVIGATION LINKS ---------- -->

<header class="main-header">
    <div class="nav-container">

    <!-- Logo linking back to dashboard -->
        <a href="dashboard.php" class="site-logo">📘 Contact Book</a>

        <!-- Main navigation menu for the system -->
        <nav class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="view_contacts.php">My Contacts</a>
            <a href="add_contact.php">Add Contact</a>
            <a href="favourites.php">⭐ Favourite Contacts</a>
            <a href="trash.php">🗑️ Trash</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        

        </nav>

    </div>
</header>
