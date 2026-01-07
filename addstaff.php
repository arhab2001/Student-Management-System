<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Information Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .form-title {
            color: #1e40af;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 10px;
        }
        .form-input {
            border: 1px solid #d1d5db;
            transition: all 0.3s;
        }
        .form-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        .btn {
            transition: all 0.3s;
            font-weight: 500;
        }
        .btn-save {
            background-color: #10b981;
        }
        .btn-save:hover {
            background-color: #059669;
        }
        .btn-clear {
            background-color: #f59e0b;
        }
        .btn-clear:hover {
            background-color: #d97706;
        }
        .btn-cancel {
            background-color: #ef4444;
        }
        .btn-cancel:hover {
            background-color: #dc2626;
        }
        .radio-label {
            transition: all 0.3s;
        }
        .radio-label:hover {
            background-color: #f3f4f6;
        }
        input[type="radio"]:checked + span {
            color: #2563eb;
            font-weight: 500;
        }
    </style>
</head>
<body class="py-8 px-4 bg-gray-100">
    <div class="max-w-2xl mx-auto">
        <div class="form-container p-6">
            <h2 class="form-title text-2xl font-semibold mb-6 text-center">
                <i class="fas fa-user-tie mr-2"></i>ADD STAFF FORM
            </h2>
            
            <form id="staffForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Staff ID Field -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Staff ID</label>
                    <div class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-mono">
                        STF-<span id="staffId">00852</span> <span class="text-blue-500 text-sm">(Auto-generated)</span>
                    </div>
                </div>
                
                <!-- Full Name Field -->
                <div class="md:col-span-2">
                    <label for="fullName" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="fullName" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter full name" required>
                </div>
                
                <!-- Gender Field -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                    <div class="flex space-x-4">
                        <label class="radio-label inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="radio" name="gender" value="Male" class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Male</span>
                        </label>
                        <label class="radio-label inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="radio" name="gender" value="Female" class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Female</span>
                        </label>
                    </div>
                </div>
                
                <!-- DOB / Age Field -->
                <div>
                    <label for="dob" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                    <input type="date" id="dob" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label for="age" class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                    <input type="number" id="age" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Age" readonly>
                </div>
                
                <!-- Position Field -->
                <div>
                    <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                    <input type="text" id="position" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter position">
                </div>
                
                <!-- Department Field -->
                <div>
                    <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <input type="text" id="department" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter department">
                </div>
                
                <!-- Contact No Field -->
                <div>
                    <label for="contact" class="block text-sm font-medium text-gray-700 mb-1">Contact No</label>
                    <input type="tel" id="contact" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter contact number">
                </div>
                
                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter email address">
                </div>
                
                <!-- Address Field -->
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <textarea id="address" rows="3" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter full address"></textarea>
                </div>
                
                <!-- Date of Join Field -->
                <div>
                    <label for="doj" class="block text-sm font-medium text-gray-700 mb-1">Date of Join</label>
                    <input type="date" id="doj" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <!-- Salary Field -->
                <div>
                    <label for="salary" class="block text-sm font-medium text-gray-700 mb-1">Salary</label>
                    <input type="number" id="salary" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter salary">
                </div>
                
                <!-- Duty Shift Field -->
                <div class="md:col-span-2">
                    <label for="dutyShift" class="block text-sm font-medium text-gray-700 mb-1">Duty Shift</label>
                    <select id="dutyShift" class="form-input w-full px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Duty Shift</option>
                        <option value="morning">Morning Shift (8:00 AM - 4:00 PM)</option>
                        <option value="evening">Evening Shift (4:00 PM - 12:00 AM)</option>
                        <option value="night">Night Shift (12:00 AM - 8:00 AM)</option>
                        <option value="flexible">Flexible Hours</option>
                    </select>
                </div>
                
                <!-- Form Buttons -->
                <div class="md:col-span-2 flex justify-center space-x-4 mt-6">
                    <button type="button" id="saveBtn" class="btn btn-save text-white px-6 py-2 rounded-lg flex items-center">
                        <i class="fas fa-save mr-2"></i> Save
                    </button>
                    <button type="reset" class="btn btn-clear text-white px-6 py-2 rounded-lg flex items-center">
                        <i class="fas fa-eraser mr-2"></i> Clear
                    </button>
                    <button type="button" id="cancelBtn" class="btn btn-cancel text-white px-6 py-2 rounded-lg flex items-center">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Calculate age based on date of birth
            const dobInput = document.getElementById('dob');
            const ageInput = document.getElementById('age');
            
            dobInput.addEventListener('change', function() {
                if (this.value) {
                    const birthDate = new Date(this.value);
                    const today = new Date();
                    let age = today.getFullYear() - birthDate.getFullYear();
                    const monthDiff = today.getMonth() - birthDate.getMonth();
                    
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                        age--;
                    }
                    
                    ageInput.value = age;
                } else {
                    ageInput.value = '';
                }
            });
            
            // Generate a random staff ID for demonstration
            const staffIdElement = document.getElementById('staffId');
            staffIdElement.textContent = Math.floor(10000 + Math.random() * 90000);
            
            // Save button functionality
            const saveButton = document.getElementById('saveBtn');
            saveButton.addEventListener('click', function() {
                // Simple form validation
                const fullName = document.getElementById('fullName').value;
                if (!fullName) {
                    alert('Please enter the staff member\'s full name');
                    return;
                }
                
                alert('Staff information saved successfully!');
                // In a real application, you would submit the form data to a server here
            });
            
            // Cancel button functionality
            const cancelButton = document.getElementById('cancelBtn');
            cancelButton.addEventListener('click', function() {
                // Show confirmation dialog
                if (confirm('Are you sure you want to cancel? All unsaved data will be lost.')) {
                    // Reset the form
                    document.getElementById('staffForm').reset();
                    // Clear the age field as it's not reset by form reset
                    ageInput.value = '';
                    
                    // Redirect to staff page (replace with your actual staff page URL)
                    window.location.href = 'staff.php'; // Change this to your staff page URL
                }
            });
        });
    </script>
</body>
</html>