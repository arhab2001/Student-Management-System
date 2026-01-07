<?php
// Start session for authentication (if needed)
session_start();

// Page title
$pageTitle = "Students";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>UBT Campus Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Corrected CSS path -->
  <link rel="stylesheet" href="css/student.css">
</head>
<body class="bg-gray-100 font-sans">
  <div class="flex min-h-screen">
    <!-- Include Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content flex-1">
      <!-- Include Header -->
      <?php include 'includes/header.php'; ?>

      <!-- Page Content -->
      <div>
      <!-- Summary Cards -->
      <div class="summary">
        <div class="card blue"><h2>Total</h2><p>120</p></div>
        <div class="card green"><h2>Active</h2><p>95</p></div>
        <div class="card yellow"><h2>Pending</h2><p>15</p></div>
        <div class="card purple"><h2>Done</h2><p>8</p></div>
        <div class="card red"><h2>Refund</h2><p>2</p></div>
      </div>

      <!-- Filter -->
      <div class="filter">
        <input type="text" placeholder="Search by Name or Reg No">
        <select>
          <option>All Courses</option>
          <option>Computer Science</option>
          <option>Business</option>
          <option>Engineering</option>
        </select>
        <select>
          <option>Status</option>
          <option>Active</option>
          <option>Inactive</option>
        </select>
        <button>Reset</button>
      </div>

      <!-- Student Table -->
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Reg No</th><th>Name</th><th>Contact</th>
              <th>Email</th><th>Course</th><th>Total Amount</th>
              <th>Payment</th><th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>UBT001</td><td>Ali</td><td>0771234567</td>
              <td>ali@mail.com</td><td>Computer Science</td>
              <td>$1500</td><td class="paid">Paid</td>
              <td class="active">Active</td>
            </tr>
            <tr>
              <td>UBT002</td><td>Sara</td><td>0779876543</td>
              <td>sara@mail.com</td><td>Business</td>
              <td>$1200</td><td class="pending">Pending</td>
              <td class="inactive">Inactive</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Charts -->
      <div class="charts">
        <div class="chart">
          <h2>Students Status</h2>
          <canvas id="studentStatusChart"></canvas>
        </div>
        <div class="chart">
          <h2>Course Count</h2>
          <canvas id="courseCountChart"></canvas>
        </div>
      </div>
    </main>

  <!-- Add Student Modal -->
  <div id="addStudentModal" class="modal hidden">
    <div class="modal-content">
      <h2>Add Student</h2>
      <form class="form-grid">
        <input type="text" placeholder="Registration No">
        <input type="text" placeholder="Student Name">
        <input type="text" placeholder="Contact No">
        <input type="email" placeholder="Email Address">
        <select>
          <option>Course Name</option>
          <option>Computer Science</option>
          <option>Business</option>
          <option>Engineering</option>
        </select>
        <input type="number" placeholder="Course Total Amount">
        <select>
          <option>Payment</option>
          <option>Paid</option>
          <option>Pending</option>
        </select>
        <select>
          <option>Status</option>
          <option>Active</option>
          <option>Inactive</option>
        </select>
      </form>
      <div class="modal-buttons">
        <button onclick="document.getElementById('addStudentModal').classList.add('hidden')" class="cancel">Cancel</button>
        <button class="save">Save</button>
      </div>
    </div>
  </div>
  <!-- Corrected JS path -->
  <script src="js/student.js"></script>
</body>
</html>