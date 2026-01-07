<?php
// Start session for authentication (if needed)
session_start();

// Page title
$pageTitle = "Attendance";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="css/attendance.css">
</head>
<body>
  <div class="flex attendance-screen">
    <!-- Include Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Include Header -->
      <?php include 'includes/header.php'; ?>


      <!-- Search Section -->
    <div class="bg-white attendance-card p-6 mb-6">
      <h2 class="text-xl font-semibold text-blue-800 mb-4 border-b pb-2">Search Staff</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Staff ID</label>
          <div class="flex">
            <input type="text" class="flex-grow px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter Staff ID">
            <button class="bg-blue-600 text-white px-4 rounded-r-lg search-btn">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
          <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter Name">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
          <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter Department">
        </div>
      </div>
    </div>

    <!-- Attendance Records -->
    <div class="bg-white attendance-card p-6 mb-6">
      <h2 class="text-xl font-semibold text-blue-800 mb-4 border-b pb-2">Attendance Records</h2>
      <div class="overflow-x-auto">
        <table class="w-full table-auto">
          <thead>
            <tr class="bg-blue-100 text-blue-800">
              <th class="px-4 py-3 text-left">Date</th>
              <th class="px-4 py-3 text-left">In Time</th>
              <th class="px-4 py-3 text-left">Out Time</th>
              <th class="px-4 py-3 text-left">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-b hover:bg-blue-50">
              <td class="px-4 py-3">2025-08-23</td>
              <td class="px-4 py-3">09:00 AM</td>
              <td class="px-4 py-3">05:00 PM</td>
              <td class="px-4 py-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium status-present">Present</span>
              </td>
            </tr>
            <tr class="border-b hover:bg-blue-50">
              <td class="px-4 py-3">2025-08-23</td>
              <td class="px-4 py-3">09:15 AM</td>
              <td class="px-4 py-3">05:10 PM</td>
              <td class="px-4 py-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium status-late">Late</span>
              </td>
            </tr>
            <tr class="border-b hover:bg-blue-50">
              <td class="px-4 py-3">2025-08-23</td>
              <td class="px-4 py-3">09:00 AM</td>
              <td class="px-4 py-3">04:50 PM</td>
              <td class="px-4 py-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium status-early">Early Leave</span>
              </td>
            </tr>
            <tr class="border-b hover:bg-blue-50">
              <td class="px-4 py-3">2025-08-22</td>
              <td class="px-4 py-3">08:55 AM</td>
              <td class="px-4 py-3">05:05 PM</td>
              <td class="px-4 py-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium status-present">Present</span>
              </td>
            </tr>
            <tr class="hover:bg-blue-50">
              <td class="px-4 py-3">2025-08-21</td>
              <td class="px-4 py-3">-</td>
              <td class="px-4 py-3">-</td>
              <td class="px-4 py-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium status-absent">Absent</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-white attendance-card p-6">
      <h2 class="text-xl font-semibold text-blue-800 mb-4 border-b pb-2">Actions</h2>
      <div class="flex flex-wrap justify-center gap-4">
        <!-- Date Picker Button -->
        <button id="openCal" class="bg-blue-600 text-white px-4 py-2 rounded-lg action-btn flex items-center">
          <i class="fas fa-calendar-day mr-2"></i> Select Date
        </button>
        <input type="date" id="realDateInput" style="display:none;">
        <span id="picked" class="ml-2 text-gray-700 italic"></span>

        <!-- Other Buttons -->
        <button id="markBtn" class="bg-green-600 text-white px-4 py-2 rounded-lg action-btn flex items-center">
  <i class="fas fa-check-circle mr-2"></i> Mark Attendance
</button>
<button id="updateBtn" class="bg-yellow-500 text-white px-4 py-2 rounded-lg action-btn flex items-center">
  <i class="fas fa-edit mr-2"></i> Update
</button>
<button id="deleteBtn" class="bg-red-600 text-white px-4 py-2 rounded-lg action-btn flex items-center">
  <i class="fas fa-trash-alt mr-2"></i> Delete
</button>
      </div>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
      <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-blue-600">18</div>
        <div class="text-sm text-gray-600">Present Days</div>
      </div>
      <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-yellow-600">2</div>
        <div class="text-sm text-gray-600">Late Days</div>
      </div>
      <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-blue-500">1</div>
        <div class="text-sm text-gray-600">Early Leaves</div>
      </div>
      <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-red-600">1</div>
        <div class="text-sm text-gray-600">Absent Days</div>
      </div>
    </div>
  </div>

  </div>
  <script src="js/attendance.js"></script>
</body>
</html>