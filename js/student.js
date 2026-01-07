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



 const ctx1 = document.getElementById('studentStatusChart');
    new Chart(ctx1, {
      type: 'pie',
      data: {
        labels: ['Active', 'Inactive'],
        datasets: [{
          data: [95, 25],
          backgroundColor: ['#16a34a', '#dc2626'],
        }]
      }
    });

    const ctx2 = document.getElementById('courseCountChart');
    new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: ['CS', 'Business', 'Eng'],
        datasets: [{
          label: 'Course Count',
          data: [50, 40, 30],
          backgroundColor: ['#3b82f6', '#10b981', '#f59e0b'],
        }]
      }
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