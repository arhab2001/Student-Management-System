<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .form-section {
            transition: all 0.3s ease;
        }
        .form-section.collapsed {
            opacity: 0.7;
        }
        .form-section.collapsed .section-content {
            display: none;
        }
    </style>
</head>
<body class="bg-primary-50 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-primary-800 mb-2">Add New Course</h1>
            <p class="text-primary-600">Fill in the details below to create a new course</p>
        </div>

        <!-- Progress Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm font-medium text-primary-700">Progress</div>
                <div class="text-sm font-medium text-primary-700">25%</div>
            </div>
            <div class="h-2 bg-primary-200 rounded-full">
                <div class="h-full bg-primary-600 rounded-full" style="width: 25%"></div>
            </div>
        </div>

        <!-- Course Form -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Basic Information Section -->
            <div class="form-section border-b border-primary-100">
                <div class="section-header bg-primary-50 px-6 py-4 flex items-center justify-between cursor-pointer">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-white mr-3">1</div>
                        <h2 class="text-lg font-semibold text-primary-800">Basic Information</h2>
                    </div>
                    <i class="fas fa-chevron-down text-primary-600"></i>
                </div>
                <div class="section-content px-6 py-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Course ID</label>
                            <input type="text" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., C-101">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Course Name</label>
                            <input type="text" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., Web Development">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Category</label>
                            <select class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <option value="">Select a category</option>
                                <option value="programming">Programming</option>
                                <option value="design">Design</option>
                                <option value="business">Business</option>
                                <option value="marketing">Marketing</option>
                                <option value="language">Language</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Difficulty Level</label>
                            <select class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <option value="">Select difficulty</option>
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-primary-700 mb-1">Course Description</label>
                            <textarea class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" rows="3" placeholder="Describe the course content and objectives..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Duration & Schedule Section -->
            <div class="form-section border-b border-primary-100">
                <div class="section-header bg-primary-50 px-6 py-4 flex items-center justify-between cursor-pointer">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-white mr-3">2</div>
                        <h2 class="text-lg font-semibold text-primary-800">Duration & Schedule</h2>
                    </div>
                    <i class="fas fa-chevron-down text-primary-600"></i>
                </div>
                <div class="section-content px-6 py-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Duration</label>
                            <div class="flex">
                                <input type="number" class="w-full border border-primary-300 rounded-l-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., 3">
                                <select class="w-32 border border-primary-300 border-l-0 rounded-r-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                    <option value="months">Months</option>
                                    <option value="weeks">Weeks</option>
                                    <option value="days">Days</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Total Hours</label>
                            <input type="number" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., 120">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Start Date</label>
                            <input type="date" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">End Date</label>
                            <input type="date" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-primary-700 mb-1">Schedule</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-primary-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-primary-700">Monday</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-primary-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-primary-700">Tuesday</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-primary-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-primary-700">Wednesday</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-primary-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-primary-700">Thursday</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-primary-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-primary-700">Friday</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-primary-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-primary-700">Saturday</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-primary-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-primary-700">Sunday</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instructor Details Section -->
            <div class="form-section border-b border-primary-100">
                <div class="section-header bg-primary-50 px-6 py-4 flex items-center justify-between cursor-pointer">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-white mr-3">3</div>
                        <h2 class="text-lg font-semibold text-primary-800">Instructor Details</h2>
                    </div>
                    <i class="fas fa-chevron-down text-primary-600"></i>
                </div>
                <div class="section-content px-6 py-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Lecture ID</label>
                            <input type="text" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., L-101">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Lecture Name</label>
                            <input type="text" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., John Doe">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Email</label>
                            <input type="email" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., john@example.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Phone Number</label>
                            <input type="tel" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., +1 234 567 8900">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-primary-700 mb-1">Instructor Bio</label>
                            <textarea class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" rows="3" placeholder="Brief description of the instructor's background and expertise..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Details Section -->
            <div class="form-section">
                <div class="section-header bg-primary-50 px-6 py-4 flex items-center justify-between cursor-pointer">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-white mr-3">4</div>
                        <h2 class="text-lg font-semibold text-primary-800">Additional Details</h2>
                    </div>
                    <i class="fas fa-chevron-down text-primary-600"></i>
                </div>
                <div class="section-content px-6 py-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Status</label>
                            <select class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-primary-700 mb-1">Maximum Students</label>
                            <input type="number" class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="e.g., 30">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-primary-700 mb-1">Prerequisites</label>
                            <textarea class="w-full border border-primary-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" rows="2" placeholder="List any prerequisites for this course..."></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-primary-700 mb-1">Course Materials</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-primary-300 border-dashed rounded-lg">
                                <div class="space-y-1 text-center">
                                    <div class="flex text-sm text-primary-600">
                                        <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-primary-600 hover:text-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500">
                                            <span>Upload files</span>
                                            <input id="file-upload" name="file-upload" type="file" class="sr-only">
                                        </label>
                                        <p class="pl-1">or drag and drop</p>
                                    </div>
                                    <p class="text-xs text-primary-500">PDF, PPT, DOC up to 10MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-8 flex flex-col-reverse md:flex-row justify-between gap-4">
            <button type="button" 
                onclick="cancelForm()" 
                class="px-6 py-3 border border-primary-300 rounded-lg text-primary-700 font-medium hover:bg-primary-50 transition-colors">
                <i class="fas fa-times mr-2"></i> Cancel
            </button>

            <div class="flex gap-4">
                <button class="px-6 py-3 border border-primary-300 rounded-lg text-primary-700 font-medium hover:bg-primary-50 transition-colors">
                    <i class="fas fa-save mr-2"></i> Save Draft
                </button>
                <button class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i> Add Course
                </button>
            </div>
        </div>
    </div>

    <script>
        // Toggle form sections
        document.querySelectorAll('.section-header').forEach(header => {
            header.addEventListener('click', () => {
                const section = header.parentElement;
                section.classList.toggle('collapsed');
                
                const icon = header.querySelector('i');
                if (section.classList.contains('collapsed')) {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-right');
                } else {
                    icon.classList.remove('fa-chevron-right');
                    icon.classList.add('fa-chevron-down');
                }
            });
        });

        // Initially collapse all sections except the first one
        document.querySelectorAll('.form-section:not(:first-child)').forEach(section => {
            section.classList.add('collapsed');
            const icon = section.querySelector('.section-header i');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-right');
        });

        function cancelForm() {
    // Reset the form
    const form = document.querySelector("form");
    if (form) form.reset();

    // Redirect to course page
    window.location.href = "course.php";
  }
    </script>
</body>
</html>