// ==============================
// Sidebar Toggle
// ==============================
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  sidebar?.classList.toggle('show');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function (event) {
  const sidebar = document.getElementById('sidebar');
  const menuBtn = document.querySelector('.mobile-menu-btn');

  if (
    window.innerWidth < 768 &&
    sidebar?.classList.contains('show') &&
    !sidebar.contains(event.target) &&
    !menuBtn?.contains(event.target)
  ) {
    sidebar.classList.remove('show');
  }
});

// ==============================
// Dropdown toggles
// ==============================
document.addEventListener('DOMContentLoaded', () => {
  // Staff dropdown
  const staffLink = document.getElementById('staff-link');
  const staffDropdown = document.getElementById('staff-dropdown');
  const staffChevron = document.getElementById('staff-chevron');

  staffLink?.addEventListener('click', (e) => {
    e.preventDefault();
    staffDropdown?.classList.toggle('show');
    staffChevron?.classList.toggle('rotate');
  });

  // Student dropdown
  const studentLink = document.getElementById('student-link');
  const studentDropdown = document.getElementById('student-dropdown');
  const studentChevron = document.getElementById('student-chevron');

  studentLink?.addEventListener('click', (e) => {
    e.preventDefault();
    studentDropdown?.classList.toggle('show');
    studentChevron?.classList.toggle('rotate');
  });
});

// ==============================
// Notifications
// ==============================
document.querySelector('.notification-btn')?.addEventListener('click', function () {
  alert('You have 3 new notifications!');
});

// ==============================
// Logout
// ==============================
document.querySelector('.logout-btn')?.addEventListener('click', function () {
  if (confirm('Are you sure you want to logout?')) {
    window.location.href = 'logout.php';
  }
});

// ==============================
// Lead Form Functions
// ==============================
function showLeadForm() {
  const form = document.querySelector(".form-container");
  if (form) {
    form.scrollIntoView({ behavior: "smooth" });
    form.style.border = "2px solid #4CAF50";
    setTimeout(() => (form.style.border = "none"), 2000);
  }
}

function addLead() {
  const form = document.querySelector(".form-container form");
  if (form) {
    form.reset();
    alert("Lead added successfully!");
  }
}

function cancelForm() {
  const form = document.querySelector(".form-container form");
  if (form) form.reset();
  window.location.href = "course.php";
}

// ==============================
// Search Table
// ==============================
function searchTable() {
  const input = document.getElementById("searchInput").value.toLowerCase();
  const rows = document.querySelectorAll("#leadsTable tbody tr");
  rows.forEach((row) => {
    row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
  });
}

// ==============================
// Filter Table by Status
// ==============================
function filterTable() {
  const filter = document.getElementById("filterSelect").value;
  const rows = document.querySelectorAll("#leadsTable tbody tr");
  rows.forEach((row) => {
    if (filter === "all" || row.classList.contains(filter)) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  });
}
