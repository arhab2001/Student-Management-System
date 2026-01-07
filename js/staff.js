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

document.addEventListener('DOMContentLoaded', function() {
            const addButton = document.querySelector('.btn-add');
            const updateButton = document.querySelector('.btn-update');
            const deleteButton = document.querySelector('.btn-delete');
            const searchButton = document.querySelector('.btn-search');
            const logoutButton = document.querySelector('.logout-btn');
            
            addButton.addEventListener('click', function() {
                alert('Add Staff member Details!');
                clearForm();
            });
            
            updateButton.addEventListener('click', function() {
                const staffId = document.getElementById('staffId').value;
                if (staffId) {
                    alert(`Staff ID ${staffId} updated successfully!`);
                } else {
                    alert('Please enter a Staff ID to update');
                }
            });
            
            deleteButton.addEventListener('click', function() {
                const staffId = document.getElementById('staffId').value;
                if (staffId) {
                    const confirmDelete = confirm(`Are you sure you want to delete staff member ${staffId}?`);
                    if (confirmDelete) {
                        alert(`Staff ID ${staffId} deleted successfully!`);
                        clearForm();
                    }
                } else {
                    alert('Please enter a Staff ID to delete');
                }
            });
            
            searchButton.addEventListener('click', function() {
                const staffId = document.getElementById('staffId').value;
                if (staffId) {
                    alert(`Searching for Staff ID: ${staffId}`);
                } else {
                    alert('Please enter a Staff ID to search');
                }
            });
            
            logoutButton.addEventListener('click', function() {
                const confirmLogout = confirm('Are you sure you want to logout?');
                if (confirmLogout) {
                    alert('Logging out...');
                    // Redirect to login page would happen here
                }
            });
            
            function clearForm() {
                document.getElementById('staffId').value = '';
                document.getElementById('name').value = '';
                document.querySelectorAll('input[name="gender"]').forEach(radio => {
                    radio.checked = false;
                });
                document.getElementById('position').value = '';
                document.getElementById('contact').value = '';
                document.getElementById('email').value = '';
                document.getElementById('address').value = '';
            }
        });