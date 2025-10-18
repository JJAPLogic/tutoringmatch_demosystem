<?php 
include '../../Server/sessionChecker.php';
checkSession();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../../Styles/student_home.css">
</head>

<body>
    <div class="menuContainer">
        <div class="profileContainer">
            <img src="../../Assets/image/profiles/people.png" alt="Not Available"> Jharold Padayao
        </div>
        <div class="menu">
            <button class="menuButton">
                home
            </button>
            <button class="menuButton" onclick="window.location.href='student_chat.php'">
                Chats
            </button>
            <button class="menuButton">
                Session History
            </button>
        </div>
        <div class="extras">
            V1.0.0
        </div>
    </div>
    <div class="displayContainer">
        <div class="topBar">
            <div class="leftContent">
                <h3>Pair To Pair Tutor</h3>
            </div>
            <div class="rightContent">
                <button onclick="logout()">Logout</button>
            </div>
        </div>
        <div class="content">
            <div class="filterContainer">
                <h3>Subjects</h3>
                <button onclick="reloadTutorResult()">RESET</button>
                <div class="filter-btn" onclick="toggleSubject(this, 'Biology')">Biology</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'Chemistry')">Chemistry</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'Computer / ICT')">Computer / ICT</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'Economics')">Economics</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'English')">English</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'Filipino')">Filipino</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'History')">History</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'Mathematics')">Mathematics</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'Physics')">Physics</div>
                <div class="filter-btn" onclick="toggleSubject(this, 'Science')">Science</div>
            </div>
            <div class="textContainer">
                <h3>MATCHED</h3>
            </div>
            <div id="resultContainer">
                <!-- <div class="tutorContainer">
                    <div class="tutorProfileContainer">
                        <img src="" alt="Not Available"> John S. Peter
                    </div>
                    <div class="tutorContentContainer">
                        <div class="subjectContainer">
                            <h4>Math</h4>
                        </div>
                        <div class="descriptionContainer">
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quisquam repellat deserunt odio
                                quam quasi similique? Temporibus itaque, exercitationem provident similique error nam
                                rem ex excepturi ea iusto iure quos? Fugit?</p>
                        </div>
                        <div class="miscContainer">
                            <p>Active</p>
                            <button>Request</button>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    <form id="blurBackground" style="display: none;">
    </form>
    <script type="module">
        import { users } from '../../Scripts/data.js';

        let activeSubjects = [];
        function getFormattedDateTime() {
            return new Date().toISOString().slice(0, 19).replace('T', ' ');
        }

        window.requestSession = function (id, subject) {
            let dateTime = getFormattedDateTime();
            const formData = new FormData(this);
            formData.append("tutor_id", id);
            formData.append("subject", subject)
            formData.append("session_date", dateTime);
            formData.append("status", "pending");
            fetch('../../Server/addSession.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    console.log(data);
                    
                    popUP(id);
                })
        }

        window.popUP = function (id) {
            console.log("Hi");
            
            let popUpContainer = document.getElementById('blurBackground');
            popUpContainer.style.display = 'flex'
            popUpContainer.innerHTML = " ";

            popUpContainer.innerHTML = `<div id="popUp">
                <input type="text" name="send" value="${id}" readOnly>
                <textarea name="message" placeholder="Send Message..." required></textarea>
                <button>Send</button>
            </div>`;
        }

        document.getElementById('blurBackground').addEventListener('submit', (e)=>{
            e.preventDefault();

            const formData = new FormData(e.target);
            
            fetch('../../Server/addMessage.php', {
                method: 'POST',
                body: formData
            })
                .then(response=>response.text())
                .then(data=>{
                    console.log(data);
                    let popUpContainer = document.getElementById('blurBackground');
                    popUpContainer.style.display = 'none';
                })
        })

        window.logout = function () {
            const formData = new FormData(this);
            fetch('../../Server/logout.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    console.log("Logged Out");
                    console.log(data);

                    Swal.fire({
                        title: "Logged Out Successfuly!",
                        icon: "success",
                    });
                    setTimeout(() => {
                        window.location.href = "";
                    }, 600);
                })
        }

        window.toggleSubject = function (el, subject) {
            console.log(activeSubjects);

            let resultContainer = document.getElementById('resultContainer');
            resultContainer.innerHTML = " ";

            if (activeSubjects.includes(subject)) {
                activeSubjects = activeSubjects.filter(s => s !== subject);
                el.classList.remove('selected');
            } else {
                activeSubjects.push(subject);
                el.classList.add('selected');
            }

            if (activeSubjects.length >= 0) {
                console.log("Hi");

                const result = users.filter(u => activeSubjects.includes(u.subject));
                result.forEach(r => {
                    resultContainer.innerHTML += `<div class="tutorContainer">
                    <div class="tutorProfileContainer">
                        <img src="../../Assets/image/profiles/people.png" alt="Not Available"> ${r.name}
                    </div>
                    <div class="tutorContentContainer">
                        <div class="subjectContainer">
                            <h4>${r.subject}</h4>
                        </div>
                        <div class="descriptionContainer">
                            ${r.description}
                        </div>
                        <div class="miscContainer">
                            <p>Active</p>
                            <button onclick="requestSession(${r.id},'${r.subject}')">Request</button>
                        </div>
                    </div>
                </div>`;
                });
            }
        }

        window.reloadTutorResult = function () {

            let resultContainer = document.getElementById('resultContainer');
            resultContainer.innerHTML = " ";
            activeSubjects = [];

            const result = users.filter(u => u.user_type === "tutor");

            result.forEach(r => {
                resultContainer.innerHTML += `<div class="tutorContainer">
                    <div class="tutorProfileContainer">
                        <img src="../../Assets/image/profiles/people.png" alt="Not Available"> ${r.name}
                    </div>
                    <div class="tutorContentContainer">
                        <div class="subjectContainer">
                            <h4>${r.subject}</h4>
                        </div>
                        <div class="descriptionContainer">
                            <p>${r.description}</p>
                        </div>
                        <div class="miscContainer">
                            <p>Active</p>
                            <button onclick="requestSession(${r.id},'${r.subject}')">Request</button>
                        </div>
                    </div>
                </div>`;
            });
        }

        function reloadData() {
            const formData = new FormData(this);
            fetch('../../Server/fetchUser.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    console.log(data);

                    users.length = 0;
                    users.push(...data);
                    reloadTutorResult();
                })
        }

        window.onload = reloadData();
    </script>
</body>

</html>