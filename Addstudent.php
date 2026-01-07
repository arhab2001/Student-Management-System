<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .header {
            background: #4a6fc7;
            color: white;
            padding: 25px 30px;
            text-align: center;
        }

        .header h1 {
            font-weight: 600;
            font-size: 28px;
        }

        .header p {
            margin-top: 5px;
            opacity: 0.9;
        }

        .form-container {
            padding: 30px;
        }

        .form-section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            color: #4a6fc7;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f0f4ff;
            font-weight: 600;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .form-group {
            flex: 1 0 300px;
            padding: 0 10px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #334e68;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 12px;
            top: 12px;
            color: #7b8793;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 1px solid #dce4f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #4a6fc7;
            box-shadow: 0 0 0 3px rgba(74, 111, 199, 0.2);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .required::after {
            content: " *";
            color: #ff5252;
        }

        .btn-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        button {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit {
            background: #4a6fc7;
            color: white;
        }

        .btn-submit:hover {
            background: #3b5aa6;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 111, 199, 0.3);
        }

        .btn-reset {
            background: #f0f4ff;
            color: #4a6fc7;
        }

        .btn-reset:hover {
            background: #e1e8ff;
        }

        @media (max-width: 600px) {
            .form-group {
                flex: 1 0 100%;
            }
            
            .btn-container {
                flex-direction: column;
            }
            
            button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-user-graduate"></i> Add New Student</h1>
            <p>Register a new student to the system</p>
        </div>
        
        <div class="form-container">
            <form id="studentForm">
                <div class="form-section">
                    <h3 class="section-title">Personal Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName" class="required">First Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="firstName" name="firstName" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="lastName" class="required">Last Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="lastName" name="lastName" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="dob" class="required">Date of Birth</label>
                            <div class="input-with-icon">
                                <i class="fas fa-calendar"></i>
                                <input type="date" id="dob" name="dob" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="gender" class="required">Gender</label>
                            <div class="input-with-icon">
                                <i class="fas fa-venus-mars"></i>
                                <select id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3 class="section-title">Contact Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email" class="required">Email Address</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone" class="required">Phone Number</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address" class="required">Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-home"></i>
                            <input type="text" id="address" name="address" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city" class="required">City</label>
                            <div class="input-with-icon">
                                <i class="fas fa-city"></i>
                                <input type="text" id="city" name="city" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="zipCode" class="required">Zip Code</label>
                            <div class="input-with-icon">
                                <i class="fas fa-mail-bulk"></i>
                                <input type="text" id="zipCode" name="zipCode" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3 class="section-title">Academic Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentId" class="required">Student ID</label>
                            <div class="input-with-icon">
                                <i class="fas fa-id-card"></i>
                                <input type="text" id="studentId" name="studentId" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="department" class="required">Department</label>
                            <div class="input-with-icon">
                                <i class="fas fa-building"></i>
                                <select id="department" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="computer-science">Computer Science</option>
                                    <option value="business">Business Administration</option>
                                    <option value="engineering">Engineering</option>
                                    <option value="arts">Arts & Humanities</option>
                                    <option value="science">Natural Sciences</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="enrollmentDate" class="required">Enrollment Date</label>
                            <div class="input-with-icon">
                                <i class="fas fa-calendar-check"></i>
                                <input type="date" id="enrollmentDate" name="enrollmentDate" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="year" class="required">Academic Year</label>
                            <div class="input-with-icon">
                                <i class="fas fa-graduation-cap"></i>
                                <select id="year" name="year" required>
                                    <option value="">Select Year</option>
                                    <option value="1">First Year</option>
                                    <option value="2">Second Year</option>
                                    <option value="3">Third Year</option>
                                    <option value="4">Fourth Year</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3 class="section-title">Additional Information</h3>
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <div class="input-with-icon">
                            <i class="fas fa-sticky-note"></i>
                            <textarea id="notes" name="notes"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="btn-container">
                    <button type="submit" class="btn-submit"><i class="fas fa-plus-circle"></i> Add Student</button>
                    <button type="reset" class="btn-reset"><i class="fas fa-redo"></i> Reset Form</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('studentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple validation
            const requiredFields = document.querySelectorAll('input[required], select[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ff5252';
                } else {
                    field.style.borderColor = '#dce4f0';
                }
            });
            
            if (isValid) {
                // In a real application, you would submit the form data to a server here
                alert('Student added successfully!');
                this.reset();
            } else {
                alert('Please fill in all required fields.');
            }
        });
        
        // Reset border color when user starts typing
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                this.style.borderColor = '#dce4f0';
            });
        });
    </script>
</body>
</html><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Student Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 900px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            margin: 20px 0;
        }

        .header {
            background: #4a6fc7;
            color: white;
            padding: 25px 30px;
            text-align: center;
        }

        .header h1 {
            font-weight: 600;
            font-size: 28px;
        }

        .header p {
            margin-top: 5px;
            opacity: 0.9;
        }

        .form-container {
            padding: 30px;
        }

        .form-section {
            margin-bottom: 25px;
            padding: 20px;
            background: #f9fafe;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-size: 18px;
            color: #4a6fc7;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e1e8ff;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .form-group {
            flex: 1 0 300px;
            padding: 0 10px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #334e68;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 12px;
            top: 12px;
            color: #7b8793;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 1px solid #dce4f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #4a6fc7;
            box-shadow: 0 0 0 3px rgba(74, 111, 199, 0.2);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .required::after {
            content: " *";
            color: #ff5252;
        }

        .btn-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        button {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit {
            background: #4a6fc7;
            color: white;
        }

        .btn-submit:hover {
            background: #3b5aa6;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 111, 199, 0.3);
        }

        .btn-reset {
            background: #f0f4ff;
            color: #4a6fc7;
        }

        .btn-reset:hover {
            background: #e1e8ff;
        }

        .qualification-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .qualification-table th, .qualification-table td {
            border: 1px solid #dce4f0;
            padding: 10px;
            text-align: left;
        }

        .qualification-table th {
            background-color: #eef2fa;
            font-weight: 600;
        }

        .add-row {
            margin-top: 10px;
            background: #4a6fc7;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .form-group {
                flex: 1 0 100%;
            }
            
            .btn-container {
                flex-direction: column;
            }
            
            button {
                width: 100%;
            }
            
            .form-section {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-user-graduate"></i> Complete Student Registration</h1>
            <p>Register a new student with comprehensive details</p>
        </div>
        
        <div class="form-container">
            <form id="studentForm">
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-user"></i> Personal Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName" class="required">First Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="firstName" name="firstName" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="lastName" class="required">Last Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="lastName" name="lastName" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="dob" class="required">Date of Birth</label>
                            <div class="input-with-icon">
                                <i class="fas fa-calendar"></i>
                                <input type="date" id="dob" name="dob" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="gender" class="required">Gender</label>
                            <div class="input-with-icon">
                                <i class="fas fa-venus-mars"></i>
                                <select id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Information Section -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-address-book"></i> Contact Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email" class="required">Email Address</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone" class="required">Phone Number</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address" class="required">Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-home"></i>
                            <input type="text" id="address" name="address" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city" class="required">City</label>
                            <div class="input-with-icon">
                                <i class="fas fa-city"></i>
                                <input type="text" id="city" name="city" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="zipCode" class="required">Zip Code</label>
                            <div class="input-with-icon">
                                <i class="fas fa-mail-bulk"></i>
                                <input type="text" id="zipCode" name="zipCode" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Parent Details Section -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-users"></i> Parent Details</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fatherName" class="required">Father's Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user-friends"></i>
                                <input type="text" id="fatherName" name="fatherName" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="motherName" class="required">Mother's Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user-friends"></i>
                                <input type="text" id="motherName" name="motherName" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fatherOccupation">Father's Occupation</label>
                            <div class="input-with-icon">
                                <i class="fas fa-briefcase"></i>
                                <input type="text" id="fatherOccupation" name="fatherOccupation">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="motherOccupation">Mother's Occupation</label>
                            <div class="input-with-icon">
                                <i class="fas fa-briefcase"></i>
                                <input type="text" id="motherOccupation" name="motherOccupation">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="parentEmail">Parent's Email</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="parentEmail" name="parentEmail">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="parentPhone" class="required">Parent's Phone</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="parentPhone" name="parentPhone" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Educational Qualification Section -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-graduation-cap"></i> Educational Qualification</h3>
                    
                    <table class="qualification-table">
                        <thead>
                            <tr>
                                <th>Examination</th>
                                <th>Board/University</th>
                                <th>Year</th>
                                <th>Percentage/CGPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>High School (10th)</td>
                                <td><input type="text" name="highSchoolBoard"></td>
                                <td><input type="number" name="highSchoolYear" min="1990" max="2030"></td>
                                <td><input type="text" name="highSchoolPercentage"></td>
                            </tr>
                            <tr>
                                <td>Senior Secondary (12th)</td>
                                <td><input type="text" name="seniorSchoolBoard"></td>
                                <td><input type="number" name="seniorSchoolYear" min="1990" max="2030"></td>
                                <td><input type="text" name="seniorSchoolPercentage"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Higher Academic Qualification Section -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-book-open"></i> Higher Academic Qualification</h3>
                    
                    <table class="qualification-table" id="higherQualificationTable">
                        <thead>
                            <tr>
                                <th>Degree</th>
                                <th>Institution</th>
                                <th>University</th>
                                <th>Year</th>
                                <th>Percentage/CGPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="degree[]" placeholder="e.g., B.Tech"></td>
                                <td><input type="text" name="institution[]"></td>
                                <td><input type="text" name="university[]"></td>
                                <td><input type="number" name="year[]" min="1990" max="2030"></td>
                                <td><input type="text" name="percentage[]"></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" class="add-row" onclick="addQualificationRow()">
                        <i class="fas fa-plus"></i> Add Another Qualification
                    </button>
                </div>
                
                <!-- Academic Information Section -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-university"></i> Academic Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentId" class="required">Student ID</label>
                            <div class="input-with-icon">
                                <i class="fas fa-id-card"></i>
                                <input type="text" id="studentId" name="studentId" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="department" class="required">Department</label>
                            <div class="input-with-icon">
                                <i class="fas fa-building"></i>
                                <select id="department" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="computer-science">Computer Science</option>
                                    <option value="business">Business Administration</option>
                                    <option value="engineering">Engineering</option>
                                    <option value="arts">Arts & Humanities</option>
                                    <option value="science">Natural Sciences</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="enrollmentDate" class="required">Enrollment Date</label>
                            <div class="input-with-icon">
                                <i class="fas fa-calendar-check"></i>
                                <input type="date" id="enrollmentDate" name="enrollmentDate" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="year" class="required">Academic Year</label>
                            <div class="input-with-icon">
                                <i class="fas fa-graduation-cap"></i>
                                <select id="year" name="year" required>
                                    <option value="">Select Year</option>
                                    <option value="1">First Year</option>
                                    <option value="2">Second Year</option>
                                    <option value="3">Third Year</option>
                                    <option value="4">Fourth Year</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Office Use Section -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-briefcase"></i> Office Use</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="admissionStatus" class="required">Admission Status</label>
                            <div class="input-with-icon">
                                <i class="fas fa-tasks"></i>
                                <select id="admissionStatus" name="admissionStatus" required>
                                    <option value="">Select Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="waiting">Waiting List</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="assignedAdvisor">Assigned Advisor</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user-tie"></i>
                                <input type="text" id="assignedAdvisor" name="assignedAdvisor">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="officeComments">Office Comments</label>
                        <div class="input-with-icon">
                            <i class="fas fa-comments"></i>
                            <textarea id="officeComments" name="officeComments"></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Additional Information Section -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-sticky-note"></i> Additional Information</h3>
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <div class="input-with-icon">
                            <i class="fas fa-sticky-note"></i>
                            <textarea id="notes" name="notes"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="btn-container">
                    <button type="submit" class="btn-submit"><i class="fas fa-plus-circle"></i> Submit Registration</button>
                    <button type="reset" class="btn-reset"><i class="fas fa-redo"></i> Reset Form</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('studentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple validation
            const requiredFields = document.querySelectorAll('input[required], select[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ff5252';
                } else {
                    field.style.borderColor = '#dce4f0';
                }
            });
            
            if (isValid) {
                // In a real application, you would submit the form data to a server here
                alert('Student registration submitted successfully!');
                this.reset();
            } else {
                alert('Please fill in all required fields.');
            }
        });
        
        // Reset border color when user starts typing
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                this.style.borderColor = '#dce4f0';
            });
        });
        
        // Function to add new qualification row
        function addQualificationRow() {
            const table = document.getElementById('higherQualificationTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const newRow = tbody.insertRow();
            
            newRow.innerHTML = `
                <td><input type="text" name="degree[]" placeholder="e.g., M.Tech"></td>
                <td><input type="text" name="institution[]"></td>
                <td><input type="text" name="university[]"></td>
                <td><input type="number" name="year[]" min="1990" max="2030"></td>
                <td><input type="text" name="percentage[]"></td>
            `;
        }
    </script>
</body>
</html>