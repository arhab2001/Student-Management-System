<?php
// Start session for authentication (if needed)
session_start();

// Page title
$pageTitle = "Lecture";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lecture</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="css/lecture.css">
</head>
<body>
  <div class="flex lecture-screen">
    <!-- Include Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Include Header -->
      <?php include 'includes/header.php'; ?>

      <!-- ✅ Success / Error Message -->
<div id="messageBox" class="hidden fixed top-5 right-5 px-6 py-3 rounded-lg shadow-lg text-white text-lg"></div>

<!-- Lecture Info Section -->
<div class="bg-white shadow-lg rounded-2xl p-6 mb-6">
<h2 class="text-xl font-semibold mb-4 text-blue-600">Lecture Information</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
  <div>
    <label class="block mb-1 font-medium">Lecture ID</label>
    <input type="text" id="lecId" placeholder="Enter Lecture ID" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300">
  </div>
  <div>
    <label class="block mb-1 font-medium">Name</label>
    <input type="text" id="lecName" placeholder="Lecture Name" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300">
  </div>
  <div>
    <label class="block mb-1 font-medium">Course</label>
    <select id="lecCourse" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300">
      <option value="">Select Course</option>
      <option value="Computer Science">Computer Science</option>
      <option value="Information Technology">Information Technology</option>
      <option value="Data Science">Data Science</option>
    </select>
  </div>
  <div>
    <label class="block mb-1 font-medium">Course Duration</label>
    <input type="text" id="lecDuration" placeholder="e.g. 6 Months" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300">
  </div>
  <div>
    <label class="block mb-1 font-medium">Email</label>
    <input type="email" id="lecEmail" placeholder="Enter Email" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300">
  </div>
  <div>
    <label class="block mb-1 font-medium">Phone No</label>
    <input type="text" id="lecPhone" placeholder="Enter Phone Number" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300">
  </div>
</div>

<div class="mt-6 flex gap-4 flex-wrap">
  <button onclick="saveLecture()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition"> Save</button>
  <button onclick="resetForm()" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 transition"> Reset</button>
</div>
</div>

<!-- Search -->
<div class="bg-white shadow-lg rounded-2xl p-6 mb-6">
<h2 class="text-xl font-semibold mb-4 text-blue-600">Search Lectures</h2>
<input type="text" id="searchInput" placeholder="Search by ID, Name, Course, Duration, Email, Phone" class="w-full md:w-1/2 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-300">
</div>

<!-- Lecture Table -->
<div class="bg-white shadow-lg rounded-2xl p-6">
<h2 class="text-xl font-semibold mb-4 text-blue-600">Lecture List</h2>
<div class="overflow-x-auto max-h-80">
  <table class="w-full border-collapse border border-gray-300">
    <thead class="bg-blue-100 sticky top-0">
      <tr>
        <th class="border py-2 px-4">Lecture ID</th>
        <th class="border py-2 px-4">Name</th>
        <th class="border py-2 px-4">Course</th>
        <th class="border py-2 px-4">Duration</th>
        <th class="border py-2 px-4">Email</th>
        <th class="border py-2 px-4">Phone</th>
        <th class="border py-2 px-4">Actions</th>
      </tr>
    </thead>
    <tbody id="lectureTable">
      <tr>
        <td colspan="7" class="border py-2 px-4 text-center">No lectures added yet</td>
      </tr>
    </tbody>
  </table>
</div>
</div>

  </div>
  <script src="js/lecture.js"></script>
</body>
</html>