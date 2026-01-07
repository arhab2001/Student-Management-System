<?php
// Start session for authentication (if needed)
session_start();

// Page title
$pageTitle = "Payment";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="css/payment.css">
</head>
<body>
  <div class="flex payment-screen">
    <!-- Include Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Include Header -->
      <?php include 'includes/header.php'; ?>

     <!-- Main Content -->
  <div class="main-content p-4 md:p-8 transition-all duration-300">
    <!-- Success/Error Message Box -->
    <div id="messageBox" class="hidden fixed top-5 right-5 px-6 py-3 rounded-lg shadow-lg text-white text-lg z-50 transition-opacity duration-300"></div>

    <!-- Student Info Section -->
    <div class="bg-white shadow-lg rounded-2xl p-6 mb-6 form-element">
      <h2 class="text-xl font-semibold mb-4 text-blue-600">Student Information</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label for="studentId" class="block mb-1 font-medium">Student Reg No <span class="text-red-500">*</span></label>
          <input type="text" id="studentId" placeholder="Enter Student Reg No" class="input-field">
          <span id="studentIdError" class="error-msg hidden">Please enter a valid student registration number</span>
        </div>
        <div>
          <label for="studentName" class="block mb-1 font-medium">Name</label>
          <input type="text" id="studentName" placeholder="Student Name" class="input-field bg-gray-100" readonly>
        </div>
        <div>
          <label for="studentCourse" class="block mb-1 font-medium">Course</label>
          <input type="text" id="studentCourse" placeholder="Course" class="input-field bg-gray-100" readonly>
        </div>
        <div>
          <label for="semester" class="block mb-1 font-medium">Semester <span class="text-red-500">*</span></label>
          <select id="semester" class="input-field">
            <option value="">Select Semester</option>
            <option>Semester 1</option>
            <option>Semester 2</option>
            <option>Semester 3</option>
            <option>Semester 4</option>
            <option>Semester 5</option>
            <option>Semester 6</option>
          </select>
          <span id="semesterError" class="error-msg hidden">Please select a semester</span>
        </div>
      </div>
    </div>

    <!-- Payment Details Section -->
    <div class="bg-white shadow-lg rounded-2xl p-6 mb-6 form-element">
      <h2 class="text-xl font-semibold mb-4 text-blue-600">Payment Details</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label for="feeType" class="block mb-1 font-medium">Fee Type <span class="text-red-500">*</span></label>
          <select id="feeType" class="input-field">
            <option value="">Select Fee Type</option>
            <option>Tuition</option>
            <option>Library</option>
            <option>Lab</option>
            <option>Registration</option>
            <option>Examination</option>
          </select>
          <span id="feeTypeError" class="error-msg hidden">Please select a fee type</span>
        </div>
        <div>
          <label for="amount" class="block mb-1 font-medium">Amount ($) <span class="text-red-500">*</span></label>
          <input type="number" id="amount" placeholder="Enter Amount" class="input-field">
          <span id="amountError" class="error-msg hidden">Please enter a valid amount</span>
        </div>
        <div>
          <label for="discount" class="block mb-1 font-medium">Discount ($)</label>
          <input type="number" id="discount" value="0" min="0" placeholder="Enter Discount" class="input-field">
          <span class="text-gray-500 text-xs mt-1">Enter 0 if no discount applies</span>
        </div>
        <div>
          <label for="netAmount" class="block mb-1 font-medium">Net Amount ($)</label>
          <input type="number" id="netAmount" placeholder="Net Amount" class="input-field bg-gray-100" readonly>
        </div>
        <div>
          <label for="paymentMode" class="block mb-1 font-medium">Payment Mode <span class="text-red-500">*</span></label>
          <select id="paymentMode" class="input-field">
            <option value="">Select Payment Mode</option>
            <option>Cash</option>
            <option>Card</option>
            <option>Bank Transfer</option>
            <option>Online</option>
          </select>
          <span id="paymentModeError" class="error-msg hidden">Please select a payment mode</span>
        </div>
        <div>
          <label for="paid" class="block mb-1 font-medium">Paid Amount ($) <span class="text-red-500">*</span></label>
          <input type="number" id="paid" placeholder="Enter Paid Amount" class="input-field">
          <span id="paidError" class="error-msg hidden">Paid amount cannot exceed net amount</span>
        </div>
        <div>
          <label for="balance" class="block mb-1 font-medium">Balance ($)</label>
          <input type="number" id="balance" placeholder="Balance" class="input-field bg-gray-100" readonly>
        </div>
      </div>

      <div class="mt-6 flex gap-4 flex-wrap action-buttons">
        <button onclick="savePayment()" class="btn-primary">Save</button>
        <button onclick="resetForm()" class="btn-secondary">Reset</button>
        <button onclick="printPayment()" class="btn-success">Print</button>
      </div>
    </div>

    <!-- Search Payments -->
    <div class="bg-white shadow-lg rounded-2xl p-6 mb-6 sticky-search form-element">
      <h2 class="text-xl font-semibold mb-4 text-blue-600">Search Payments</h2>
      <div class="flex flex-col md:flex-row gap-3">
        <input type="text" id="searchInput" placeholder="Search by Pay ID, Student Reg No, Name, Course, Fee Type" class="input-field flex-grow">
        <button onclick="clearSearch()" class="btn-secondary">Clear</button>
      </div>
    </div>

    <!-- Payment Table -->
    <div class="bg-white shadow-lg rounded-2xl p-6 form-element">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-blue-600">Payment History</h2>
        <div class="flex items-center space-x-2">
          <span class="text-sm text-gray-600">Records: <span id="recordCount">0</span></span>
          <button onclick="exportToCSV()" class="btn-success text-sm px-3 py-1">Export</button>
        </div>
      </div>
      <div class="overflow-x-auto max-h-96">
        <table class="custom-table">
          <thead class="bg-blue-100 sticky top-0">
            <tr>
              <th scope="col">Pay ID</th>
              <th scope="col">Student Reg No</th>
              <th scope="col">Name</th>
              <th scope="col">Course</th>
              <th scope="col">Semester</th>
              <th scope="col">Date</th>
              <th scope="col">Fee Type</th>
              <th scope="col" class="text-right">Amount</th>
              <th scope="col" class="text-right">Paid</th>
              <th scope="col" class="text-right">Balance</th>
              <th scope="col" class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="paymentHistory">
            <tr>
              <td colspan="11" class="text-center">No payment records yet</td>
            </tr>
          </tbody>
          <tfoot class="bg-blue-50 font-semibold" id="paymentTotals">
            <tr>
              <td colspan="7" class="text-center">Totals</td>
              <td id="totalAmount" class="text-right">0.00</td>
              <td id="totalPaid" class="text-right">0.00</td>
              <td id="totalBalance" class="text-right">0.00</td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  </div>
  <script src="js/payment.js"></script>
</body>
</html>