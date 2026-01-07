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


const lecIdInput=document.getElementById('lecId');
const lecNameInput=document.getElementById('lecName');
const lecCourseInput=document.getElementById('lecCourse');
const lecDurationInput=document.getElementById('lecDuration');
const lecEmailInput=document.getElementById('lecEmail');
const lecPhoneInput=document.getElementById('lecPhone');
const lectureTable=document.getElementById('lectureTable');
const searchInput=document.getElementById('searchInput');
const messageBox=document.getElementById('messageBox');

let editRow=null;
let allRows=[];

// ✅ Message box
function showMessage(type,text){
  messageBox.textContent=text;
  messageBox.className="fixed top-5 right-5 px-6 py-3 rounded-lg shadow-lg text-white text-lg";
  if(type==="success"){messageBox.classList.add("bg-green-500");}
  else if(type==="error"){messageBox.classList.add("bg-red-500");}
  else{messageBox.classList.add("bg-blue-500");}
  messageBox.classList.remove("hidden");
  setTimeout(()=>{messageBox.classList.add("hidden");},3000);
}

// ✅ Reset form
function resetForm(){
  lecIdInput.value="";
  lecNameInput.value="";
  lecCourseInput.value="";
  lecDurationInput.value="";
  lecEmailInput.value="";
  lecPhoneInput.value="";
  editRow=null;
}

// ✅ Validate
function validateForm(){
  // Required check
  if(!lecIdInput.value || !lecNameInput.value || !lecCourseInput.value || !lecDurationInput.value || !lecEmailInput.value || !lecPhoneInput.value){
    showMessage("error","⚠️ Please fill all fields");
    return false;
  }

  // Email check
  const emailRegex=/^\S+@\S+\.\S+$/;
  if(!emailRegex.test(lecEmailInput.value)){
    showMessage("error","⚠️ Invalid Email format");
    return false;
  }

  // Phone numeric check
  if(!/^\d{7,15}$/.test(lecPhoneInput.value)){
    showMessage("error","⚠️ Phone number must be numeric (7-15 digits)");
    return false;
  }

  return true;
}

// ✅ Save lecture
function saveLecture(){
  if(!validateForm()) return;

  const id=lecIdInput.value.trim();
  const name=lecNameInput.value.trim();
  const course=lecCourseInput.value;
  const duration=lecDurationInput.value.trim();
  const email=lecEmailInput.value.trim();
  const phone=lecPhoneInput.value.trim();

  const rowHTML=`<td class="border py-2 px-4 text-center">${id}</td>
  <td class="border py-2 px-4">${name}</td>
  <td class="border py-2 px-4">${course}</td>
  <td class="border py-2 px-4">${duration}</td>
  <td class="border py-2 px-4">${email}</td>
  <td class="border py-2 px-4">${phone}</td>
  <td class="border py-2 px-4 text-center">
    <button onclick="editLecture(this)" class="bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500 mr-2">Edit</button>
    <button onclick="deleteLecture(this)" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 text-white">Delete</button>
  </td>`;

  if(editRow){
    editRow.innerHTML=rowHTML;
    editRow=null;
    showMessage("success","✅ Lecture Updated Successfully!");
  }else{
    const tr=document.createElement('tr');
    tr.innerHTML=rowHTML;
    if(lectureTable.querySelector('td[colspan="7"]')) lectureTable.innerHTML="";
    lectureTable.appendChild(tr);
    allRows.push(tr);
    showMessage("success","✅ Lecture Saved Successfully!");
  }
  resetForm();
}

// ✅ Edit lecture
function editLecture(btn){
  editRow=btn.closest('tr');
  const c=editRow.querySelectorAll('td');
  lecIdInput.value=c[0].textContent;
  lecNameInput.value=c[1].textContent;
  lecCourseInput.value=c[2].textContent;
  lecDurationInput.value=c[3].textContent;
  lecEmailInput.value=c[4].textContent;
  lecPhoneInput.value=c[5].textContent;
}

// ✅ Delete lecture
function deleteLecture(btn){
  const row=btn.closest('tr');
  row.remove();
  allRows=allRows.filter(r=>r!==row);
  if(lectureTable.children.length===0){
    lectureTable.innerHTML='<tr><td colspan="7" class="border py-2 px-4 text-center">No lectures added yet</td></tr>';
  }
  showMessage("error","❌ Lecture Deleted Successfully!");
}

// ✅ Live search
searchInput.addEventListener('input',()=>{
  const val=searchInput.value.trim().toLowerCase();
  allRows.forEach(row=>{
    const tds=row.querySelectorAll('td');
    const text=Array.from(tds).map(td=>td.textContent.toLowerCase()).join(" ");
    row.style.display=text.includes(val)?"table-row":"none";
  });
});