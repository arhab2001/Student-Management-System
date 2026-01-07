// Toggle sidebar visibility
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  sidebar.classList.toggle('show');
}

// Initialize charts when the page loads
document.addEventListener('DOMContentLoaded', function () {
  // Student Growth Chart
  new Chart(document.getElementById('studentChart'), {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
      datasets: [
        {
          label: 'Total Students',
          data: [850, 920, 1000, 1050, 1100, 1150, 1200, 1230],
          borderColor: 'rgb(59, 130, 246)',
          backgroundColor: 'rgba(59, 130, 246, 0.1)',
          fill: true,
          tension: 0.3,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
        },
      },
      scales: {
        y: {
          beginAtZero: false,
          grid: {
            drawBorder: false,
          },
        },
        x: {
          grid: {
            display: false,
          },
        },
      },
    },
  });

  // Payments Overview Chart
  new Chart(document.getElementById('paymentChart'), {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
      datasets: [
        {
          label: 'Payments ($)',
          data: [8500, 9200, 10000, 10500, 11000, 11500, 12000, 12300],
          backgroundColor: 'rgba(239, 68, 68, 0.7)',
          borderRadius: 5,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
        },
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            drawBorder: false,
          },
        },
        x: {
          grid: {
            display: false,
          },
        },
      },
    },
  });
});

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
