<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subject Filter</title>
<style>
.filter-btn {
    border: 1px solid #ccc;
    padding: 10px 20px;
    border-radius: 20px;
    cursor: pointer;
    margin: 5px;
    background-color: white;
    transition: 0.2s;
    display: inline-block;
}
.filter-btn.selected {
    background-color: #007BFF;
    color: white;
    border-color: #007BFF;
}
</style>
</head>
<body>

<h3>Subjects</h3>
<div id="subjectContainer"></div>

<h3>Active Filters:</h3>
<div id="activeFilters">None</div>

<script>
const subjects = [
    'Biology',
    'Chemistry',
    'Computer / ICT',
    'Economics',
    'English',
    'Filipino',
    'History',
    'Mathematics',
    'Physics',
    'Science'
];

let activeSubjects = [];

const container = document.getElementById('subjectContainer');

// Generate buttons dynamically
subjects.forEach(subject => {
    const btn = document.createElement('div');
    btn.className = 'filter-btn';
    btn.innerText = subject;
    btn.onclick = () => toggleSubject(btn, subject);
    container.appendChild(btn);
});

function toggleSubject(el, subject) {
    if (activeSubjects.includes(subject)) {
        activeSubjects = activeSubjects.filter(s => s !== subject);
        el.classList.remove('selected');
    } else {
        activeSubjects.push(subject);
        el.classList.add('selected');
    }

    document.getElementById('activeFilters').innerText = activeSubjects.length > 0 
        ? activeSubjects.join(', ') 
        : 'None';
}
</script>

</body>
</html>
