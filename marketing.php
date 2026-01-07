<?php
// Start session for authentication (if needed)
session_start();

// Page title
$pageTitle = "Marketing";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Marketing</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="css/marketing.css">
</head>
<body>
  <div class="flex marketing-screen">
    <!-- Include Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Include Header -->
      <?php include 'includes/header.php'; ?>

  <!-- Search & Filter Controls -->
  <div class="controls">
    <input type="text" id="searchInput" placeholder="Search by name, contact or course..." onkeyup="searchTable()">
    <select id="filterSelect" onchange="filterTable()">
      <option value="all">Show All</option>
      <option value="interested">Interested</option>
      <option value="discussion">On Discussion</option>
      <option value="noresponse">No Response</option>
      <option value="notinterested">Not Interested</option>
    </select>
  </div>

  <!-- Add New Lead Form -->
  <div class="form-container">
    <h3>Add New Lead</h3>
    <input type="text" id="name" placeholder="Name">
    <input type="text" id="contact" placeholder="Contact No">
    <select id="status">
      <option value="interested">Interested</option>
      <option value="discussion">On Discussion</option>
      <option value="noresponse">No Response</option>
      <option value="notinterested">Not Interested</option>
    </select>
    <select id="course">
      <option value="BBA in Acc">BBA in Acc</option>
      <option value="BBA in HRM">BBA in HRM</option>
      <option value="MBA">MBA</option>
      <option value="BSc IT">BSc IT</option>
    </select>
    <div style="display:flex; gap:10px;">
      <button onclick="addLead()">Add Lead</button>
      <button class="cancel" onclick="cancelForm()">Cancel</button>
    </div>
  </div>

  <!-- Summary -->
  <div class="summary">
    <div class="green">Interested: 1</div>
    <div class="blue">On Discussion: 2</div>
    <div class="purple">Registered: 1</div>
    <div class="brown">Degree: 1</div>
    <div class="orange">Next Intake: 4</div>
    <div class="teal">Reg. 4 & 6 Months: 0</div>
    <div class="red">No Response: 15</div>
  </div>

  <!-- Leads Table -->
  <table id="leadsTable">
    <thead>
      <tr>
        <th>Color Code</th>
        <th>Name</th>
        <th>Contact No</th>
        <th>Requested Date</th>
        <th>Interested Course</th>
        <th>Remarks</th>
        <th>1st</th>
        <th>2nd</th>
        <th>3rd</th>
        <th>4th</th>
      </tr>
    </thead>
    <tbody>
      <tr class="noresponse">
        <td>No Response</td>
        <td>Farhan</td>
        <td>769601054</td>
        <td>10.08.2024</td>
        <td>BBA in Acc</td>
        <td>Following AAT, may register later</td>
        <td>12.08.2024</td>
        <td>15.08.2024</td>
        <td>20.08.2024</td>
        <td>-</td>
      </tr>
      <tr class="interested">
        <td>Interested</td>
        <td>Fairoza Hana</td>
        <td>705746431</td>
        <td>12.08.2024</td>
        <td>BBA in Acc</td>
        <td>Interested, office visit planned</td>
        <td>13.08.2024</td>
        <td>15.08.2024</td>
        <td>18.08.2024</td>
        <td>-</td>
      </tr>
    </tbody>
  </table>

  </div>
  <script src="js/marketing.js"></script>
</body>
</html>