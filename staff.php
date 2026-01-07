<?php
// Start session for authentication (if needed)
session_start();

// Page title
$pageTitle = "Staff";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staff</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="css/staff.css">
</head>
<body>
  <div class="flex staff-screen">
    <!-- Include Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Include Header -->
      <?php include 'includes/header.php'; ?>
<div class="top-bar">
  <!-- Add Staff Button -->
  <button class="btn btn-add" onclick="window.location.href='addstaff.php'">
    <i class="fas fa-plus"></i> Add Staff
  </button>

  <!-- Search Box -->
  <div class="search-box">
    <input type="text" placeholder="Search staff...">
    <button class="btn btn-search">
      <i class="fas fa-search"></i> Search
    </button>
  </div>
</div>


  <!-- Staff Table -->
  <table class="data-table">
    <thead>
      <tr>
        <th>Staff ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Position</th>
        <th>Contact No</th>
        <th>Email</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>STF001</td>
        <td>John Smith</td>
        <td>Male</td>
        <td>Manager</td>
        <td>+1 555-1234</td>
        <td>john@example.com</td>
        <td class="action-buttons">
          <button class="btn btn-update"><i class="fas fa-edit"></i> Update</button>
          <button class="btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
        </td>
      </tr>
      <tr>
        <td>STF002</td>
        <td>Emily Johnson</td>
        <td>Female</td>
        <td>Developer</td>
        <td>+1 555-5678</td>
        <td>emily@example.com</td>
        <td class="action-buttons">
          <button class="btn btn-update"><i class="fas fa-edit"></i> Update</button>
          <button class="btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
        </td>
      </tr>
      <tr>
        <td>STF003</td>
        <td>Michael Brown</td>
        <td>Male</td>
        <td>Designer</td>
        <td>+1 555-9012</td>
        <td>michael@example.com</td>
        <td class="action-buttons">
          <button class="btn btn-update"><i class="fas fa-edit"></i> Update</button>
          <button class="btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
        </td>
      </tr>
    </tbody>
  </table>

  </div>
  <script src="js/staff.js"></script>
</body>
</html>