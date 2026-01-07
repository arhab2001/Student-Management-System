<?php
// Start session for authentication (if needed)
session_start();

// Page title
$pageTitle = "Dashboard";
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
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-gray-100 font-sans">
  <div class="flex h-screen">
    <!-- Include Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Include Header -->
      <?php include 'includes/header.php'; ?>

      <!-- Dashboard Content -->
      <main class="dashboard-content">
        <!-- Quick Stats -->
        <div class="stats-grid">
          <div class='stat-card'>
            <h2 class='stat-title'><i class="fas fa-user-graduate text-blue-500"></i> Students</h2>
            <p class='stat-value'>1,230</p>
            <div class="stat-change">
              <i class="fas fa-arrow-up"></i> 5% from last month
            </div>
          </div>
          <div class='stat-card'>
            <h2 class='stat-title'><i class="fas fa-chalkboard-teacher text-green-500"></i> Staff</h2>
            <p class='stat-value'>78</p>
            <div class="stat-change">
              <i class="fas fa-arrow-up"></i> 2% from last month
            </div>
          </div>
          <div class='stat-card'>
            <h2 class='stat-title'><i class="fas fa-book text-yellow-500"></i> Courses</h2>
            <p class='stat-value'>56</p>
            <div class="stat-change">
              <i class="fas fa-arrow-up"></i> 3 new courses
            </div>
          </div>
          <div class='stat-card'>
            <h2 class='stat-title'><i class="fas fa-credit-card text-red-500"></i> Payments</h2>
            <p class='stat-value'>$12,300</p>
            <div class="stat-change negative">
              <i class="fas fa-arrow-down"></i> 2% from last month
            </div>
          </div>
        </div>

        <!-- Charts -->
        <div class="charts-grid">
          <div class="chart-card">
            <h2 class="chart-title"><i class="fas fa-chart-line"></i> Student Growth</h2>
            <div class="chart-container">
              <canvas id="studentChart"></canvas>
            </div>
          </div>
          <div class="chart-card">
            <h2 class="chart-title"><i class="fas fa-money-bill-wave"></i> Payments Overview</h2>
            <div class="chart-container">
              <canvas id="paymentChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Recent Activity and Table -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
          <!-- Recent Activity -->
          <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-xl font-semibold text-blue-800 mb-4 flex items-center">
              <i class="fas fa-history mr-2"></i> Recent Activity
            </h2>
            <div class="space-y-4">
              <div class="flex items-start">
                <div class="bg-blue-100 p-2 rounded-full mr-3">
                  <i class="fas fa-user-plus text-blue-600"></i>
                </div>
                <div>
                  <p class="font-medium">New student registered</p>
                  <p class="text-sm text-gray-500">John Doe registered for Computer Science</p>
                  <p class="text-xs text-gray-400">2 hours ago</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="bg-green-100 p-2 rounded-full mr-3">
                  <i class="fas fa-money-check text-green-600"></i>
                </div>
                <div>
                  <p class="font-medium">Payment received</p>
                  <p class="text-sm text-gray-500">Jane Smith paid tuition fee</p>
                  <p class="text-xs text-gray-400">5 hours ago</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="bg-purple-100 p-2 rounded-full mr-3">
                  <i class="fas fa-chalkboard-teacher text-purple-600"></i>
                </div>
                <div>
                  <p class="font-medium">New lecture scheduled</p>
                  <p class="text-sm text-gray-500">Advanced Programming at Room B203</p>
                  <p class="text-xs text-gray-400">Yesterday</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Upcoming Events -->
          <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-xl font-semibold text-blue-800 mb-4 flex items-center">
              <i class="fas fa-calendar-alt mr-2"></i> Upcoming Events
            </h2>
            <div class="space-y-4">
              <div class="flex items-start">
                <div class="bg-red-100 p-2 rounded-full mr-3">
                  <i class="fas fa-graduation-cap text-red-600"></i>
                </div>
                <div>
                  <p class="font-medium">Graduation Ceremony</p>
                  <p class="text-sm text-gray-500">Annual graduation ceremony for class of 2023</p>
                  <p class="text-xs text-gray-400">Aug 30, 2023</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="bg-yellow-100 p-2 rounded-full mr-3">
                  <i class="fas fa-book-open text-yellow-600"></i>
                </div>
                <div>
                  <p class="font-medium">Midterm Exams</p>
                  <p class="text-sm text-gray-500">Midterm examination period begins</p>
                  <p class="text-xs text-gray-400">Sep 15, 2023</p>
                </div>
              </div>
              <div class="flex items-start">
                <div class="bg-indigo-100 p-2 rounded-full mr-3">
                  <i class="fas fa-users text-indigo-600"></i>
                </div>
                <div>
                  <p class="font-medium">Faculty Meeting</p>
                  <p class="text-sm text-gray-500">Quarterly faculty meeting</p>
                  <p class="text-xs text-gray-400">Sep 5, 2023</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="table-card">
          <div class="table-header">
            <h2 class="table-title"><i class="fas fa-list-alt mr-2"></i> Latest Student Registrations</h2>
            <a href="#" class="view-all-btn">View All</a>
          </div>
          <div class="overflow-x-auto">
            <table class="data-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Course</th>
                  <th>Status</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>ST123</td>
                  <td>John Doe</td>
                  <td>Computer Science</td>
                  <td><span class="status-badge status-active">Active</span></td>
                  <td>2023-08-20</td>
                </tr>
                <tr>
                  <td>ST124</td>
                  <td>Jane Smith</td>
                  <td>Business Administration</td>
                  <td><span class="status-badge status-active">Active</span></td>
                  <td>2023-08-21</td>
                </tr>
                <tr>
                  <td>ST125</td>
                  <td>Robert Johnson</td>
                  <td>Electrical Engineering</td>
                  <td><span class="status-badge status-pending">Pending</span></td>
                  <td>2023-08-22</td>
                </tr>
                <tr>
                  <td>ST126</td>
                  <td>Sarah Williams</td>
                  <td>Graphic Design</td>
                  <td><span class="status-badge status-active">Active</span></td>
                  <td>2023-08-22</td>
                </tr>
                <tr>
                  <td>ST127</td>
                  <td>Michael Brown</td>
                  <td>Mechanical Engineering</td>
                  <td><span class="status-badge status-pending">Pending</span></td>
                  <td>2023-08-23</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="js/script.js"></script>
</body>
</html>