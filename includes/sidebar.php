<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <img src="images/logo.png" alt="UBT Campus Logo" class="logo">
    <span>UBT CAMPUS</span>
  </div>
  <nav class="sidebar-nav">
    <a href="index.php" class="sidebar-link">
      <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>

    <!-- Student Dropdown -->
    <a href="student.php" class="sidebar-link" id="student-link">
  <i class="fas fa-user-graduate"></i> Student
  <i class="fas fa-chevron-down ml-auto" id="student-chevron"></i>
</a>

<div class="dropdown-container" id="student-dropdown">
  <a href="student.php" class="dropdown-link">
    <i class="fas fa-list"></i> All Student
  </a>
  <a href="addstudent.php" class="dropdown-link">
    <i class="fas fa-user-plus"></i> Add Student
  </a>
</div>


    <!-- Staff Dropdown -->
    <a href="staff.php" class="sidebar-link" id="staff-link">
      <i class="fas fa-chalkboard-teacher"></i> Staff
      <i class="fas fa-chevron-down ml-auto" id="staff-chevron"></i>
    </a>
    <div class="dropdown-container" id="staff-dropdown">
      <a href="staff.php" class="dropdown-link">
        <i class="fas fa-list"></i> All Staff
      </a>
      <a href="addstaff.php" class="dropdown-link">
        <i class="fas fa-user-plus"></i> Add Staff
      </a>
      <a href="attendance.php" class="sidebar-link">
      <i class="fas fa-calendar-check"></i> Staff Attendance
    </a>
    </div>

    <a href="lecture.php" class="sidebar-link">
      <i class="fas fa-book-reader"></i> Lectures
    </a>

    <!-- Course Dropdown -->
    <a href="course.php" class="sidebar-link" id="course-link">
  <i class="fas fa-book"></i> Courses
  <i class="fas fa-chevron-down ml-auto" id="course-chevron"></i>
</a>

<div class="dropdown-container" id="course-dropdown">
  <a href="course.php" class="dropdown-link">
    <i class="fas fa-list"></i> All Courses
  </a>
  <a href="addcourse.php" class="dropdown-link">
    <i class="fas fa-user-plus"></i> Add Courses
  </a>
</div>
    <a href="marketing.php" class="sidebar-link">
      <i class="fas fa-bullhorn"></i> Marketing
    </a>
    <a href="payment.php" class="sidebar-link">
      <i class="fas fa-credit-card"></i> Payments
    </a>
    <a href="#" class="sidebar-link">
      <i class="fas fa-graduation-cap"></i> LMS Access
    </a>
    <a href="#" class="sidebar-link">
      <i class="fas fa-chart-line"></i> Marks / Credits
    </a>
    <a href="staff/salary.php" class="sidebar-link">
      <i class="fas fa-money-check-alt"></i> Salary
    </a>
  </nav>
  <div class="sidebar-footer">
    <button class="logout-btn">
      <i class="fas fa-sign-out-alt"></i> Logout
    </button>
  </div>
</aside>