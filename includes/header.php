<?php
// Start session only if none is active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default values if not set
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin User';
$userRole = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'Administrator';

// Optional: set page title fallback
if (!isset($pageTitle)) {
    $pageTitle = "Dashboard";
}
?>
<!-- Top Navbar -->
<header class="top-navbar">
  <button onclick="toggleSidebar()" class="mobile-menu-btn">☰</button>
  <h1 class="page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
  <div class="nav-icons">
    <button class="notification-btn">
      <i class="fas fa-bell"></i>
      <span class="notification-badge">3</span>
    </button>
    <div class="profile-container">
      <img src="images/profile.jpeg" class="profile-img" alt="profile">
      <div class="profile-info">
        <span class="profile-name"><?php echo htmlspecialchars($userName); ?></span>
        <span class="profile-role"><?php echo htmlspecialchars($userRole); ?></span>
      </div>
    </div>
  </div>
</header>
