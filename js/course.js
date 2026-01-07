// Toggle sidebar visibility
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  sidebar.classList.toggle('show');
}

// Staff dropdown toggle
document.addEventListener('DOMContentLoaded', () => {
  const staffLink = document.getElementById('staff-link');
  const staffDropdown = document.getElementById('staff-dropdown');
  const staffChevron = document.getElementById('staff-chevron');

  staffLink.addEventListener('click', (e) => {
    e.preventDefault();
    staffDropdown.classList.toggle('show');
    staffChevron.classList.toggle('rotate');
  });
});

// Student dropdown toggle
document.addEventListener('DOMContentLoaded', () => {
  const studentLink = document.getElementById('student-link');
  const studentDropdown = document.getElementById('student-dropdown');
  const studentChevron = document.getElementById('student-chevron');

  studentLink.addEventListener('click', (e) => {
    e.preventDefault();
    studentDropdown.classList.toggle('show');
    studentChevron.classList.toggle('rotate');
  });
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function (event) {
  const sidebar = document.getElementById('sidebar');
  const menuBtn = document.querySelector('.mobile-menu-btn');

  if (
    window.innerWidth < 768 &&
    !sidebar.contains(event.target) &&
    !menuBtn.contains(event.target) &&
    sidebar.classList.contains('show')
  ) {
    sidebar.classList.remove('show');
  }
});

// Notification functionality
document
  .querySelector('.notification-btn')
  .addEventListener('click', function () {
    alert('You have 3 new notifications!');
  });

// Logout functionality
document.querySelector('.logout-btn').addEventListener('click', function () {
  if (confirm('Are you sure you want to logout?')) {
    // Redirect to logout page or perform logout action
    window.location.href = 'logout.php';
  }
});

// Redirect to Add Course page
document.getElementById("openAddCourse").addEventListener("click", () => {
  window.location.href = "addcourse.php"; // change to your form page
});

// Filter functionality (placeholder)
document.getElementById("filterBtn").addEventListener("click", () => {
  alert("Filter button clicked!");
});

// Reset functionality
document.getElementById("resetBtn").addEventListener("click", () => {
  document.getElementById("searchInput").value = "";
  document.getElementById("statusFilter").value = "all";
});
