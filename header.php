<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine dashboard & profile links
$dashboard_link = '#';
$profile_link = '#';
$role = $_SESSION['role'] ?? '';

if (!empty($role)) {
    switch (strtolower($role)) {
        case 'user':
            $dashboard_link = 'user-dashboard.php';
            $profile_link = 'profile.php';
            break;
        case 'admin':
            $dashboard_link = 'admin-dashboard.php';
            $profile_link = 'admin-profile.php';
            break;
        case 'staff':
            $dashboard_link = 'staff-dashboard.php';
            $profile_link = 'staff-profile.php';
            break;
    }
}

// Get current page filename
$current_page = strtolower(basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)));

// Pages where we want to hide Logout/Profile
$hide_logout_pages = ['view-bookings.php', 'new-booking.php'];

// Build menu links dynamically
$menu_links = [];

// Guests (not logged in)
if (!isset($_SESSION['user_id'])) {
    $menu_links[] = ['title' => 'Contact', 'url' => 'contact.php'];
}
// Logged-in users
else {
    $menu_links[] = ['title' => 'Dashboard', 'url' => $dashboard_link];
    // Only show Profile/Logout if NOT in hide pages
    if (!in_array($current_page, $hide_logout_pages)) {
        $menu_links[] = ['title' => 'Profile', 'url' => $profile_link];
        $menu_links[] = ['title' => 'Logout', 'url' => 'logout.php'];
    }
    // Users always get Contact
    if (strtolower($role) === 'user') {
        $menu_links[] = ['title' => 'Contact', 'url' => 'contact.php'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GlobeTrek Adventures</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; margin:0; background:#000; }

/* Navbar styling */
.navbar { position:absolute; width:100%; z-index:10; background:transparent; }
.navbar-brand { color:#fff !important; font-weight:600; }

/* Navbar links */
.nav-link { color:#fff !important; margin-left:15px; padding:6px 12px; border-radius:8px; text-decoration:none !important; transition:0.3s; }
.nav-link:hover { text-decoration:underline; }
.nav-link.active { font-weight:600; background:rgba(255,255,255,0.15); }

/* Optional: spacing for navbar container */
.navbar .container { display:flex; justify-content:space-between; align-items:center; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">GlobeTrek</a>
    <div class="ms-auto">
        <?php
        foreach ($menu_links as $link) {
            $active_class = ($current_page === strtolower(basename($link['url']))) ? 'active' : '';
            echo '<a href="'.$link['url'].'" class="nav-link d-inline '.$active_class.'">'.$link['title'].'</a>';
        }
        ?>
    </div>
  </div>
</nav>