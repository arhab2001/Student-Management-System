<?php
// Start session for authentication (if needed)
session_start();

// Page title
$pageTitle = "Course";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Course</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="css/course.css">
</head>
<body>
  <div class="flex course-screen">
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content w-full">
      <!-- Header -->
      <?php include 'includes/header.php'; ?>

      <!-- Filters + Add Course -->
<div class="filters-container">
  <div class="filters-grid">
    
    <!-- Search -->
    <div class="filter-item double">
      <label for="searchInput">Search by course or lecture</label>
      <input id="searchInput" type="text" placeholder="Search...">
    </div>

    <!-- Status -->
    <div class="filter-item">
      <label for="statusFilter">Status</label>
      <select id="statusFilter">
        <option value="all">All Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
    </div>

    <!-- Filter -->
    <div class="filter-item">
      <button id="filterBtn" class="btn-primary">Filter</button>
    </div>

    <!-- Reset -->
    <div class="filter-item">
      <button id="resetBtn" class="btn-secondary">Reset</button>
    </div>

    <!-- Add Course -->
    <div class="filter-item flex-end">
      <button id="openAddCourse" class="btn-primary">
        <i class="fas fa-plus"></i> Add Course
      </button>
    </div>
  </div>

  <div class="course-total">
    Total Courses: <span id="totalCourses">12</span>
  </div>
</div>

<!-- Courses Table -->
<div class="table-container">
  <table id="coursesTable">
    <thead>
      <tr>
        <th>No</th>
        <th>Course ID</th>
        <th>Course Name</th>
        <th>Lecture ID</th>
        <th>Lecture Name</th>
        <th>Duration</th>
        <th>Total Hours</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody id="tableBody">
      <tr>
        <td>1</td>
        <td>C101</td>
        <td>Introduction to Programming</td>
        <td>L1</td>
        <td>John Doe</td>
        <td>3 months</td>
        <td>40</td>
        <td><span class="badge active">Active</span></td>
      </tr>
      <tr>
        <td>2</td>
        <td>C102</td>
        <td>Data Structures</td>
        <td>L2</td>
        <td>Jane Smith</td>
        <td>4 months</td>
        <td>50</td>
        <td><span class="badge inactive">Inactive</span></td>
      </tr>
    </tbody>
  </table>
</div>

<script src="js/course.js"></script>
</body>
</html>
