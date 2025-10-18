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
    <link rel="stylesheet" href="../../Styles/tutor_home.css">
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
            <button class="menuButton" onclick="window.location.href='tutor_chat.php'">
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
        <div class="textHolder">
            <h1>Tutor Request</h1>
        </div>
        <div id="requestContainer">

        </div>
    </div>
    <script type="module">
        import { users, sessions } from '../../Scripts/data.js';

        window.logout = function () {
            const formData = new FormData(this);
            fetch('../../Server/logout.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    console.log("Logged Out");
                    Swal.fire({
                        title: "Logged Out Successfuly!",
                        icon: "success",
                    });
                    setTimeout(() => {
                        window.location.href = "";
                    }, 600);
                })
        }

        window.updateSession = function(id){
            console.log(id);
            
            const formData = new FormData(this);
            formData.append("status", "approved");
            formData.append("student_id", id);
            fetch('../../Server/updateSession.php', {
                method: 'POST',
                body: formData
            })
                .then(response=>response.text())
                .then(data=>{
                    console.log(data);
                    
                })
        }

        window.reloadStudentResult = function () {
            let requestContainer = document.getElementById('requestContainer');
            requestContainer.innerHTML = " ";

            const currentTutorId = Number(<?php echo json_encode($_SESSION['user_id']); ?>);
            const result = sessions.filter(s => s.tutor_id === currentTutorId && s.status === "pending");

            result.forEach(r => {
                const student = users.find(u => u.id === r.student_id);
                if (!student) return;

                requestContainer.innerHTML += `<div class="studentContainer">
                    <div class="studentProfileContainer">
                        <img src="../../Assets/image/profiles/people.png" alt="Not Available"> ${student.name}
                    </div>
                    <div class="studentContentContainer">
                        <div class="miscContainer">
                            <p>Active</p>
                            <button onclick="updateSession(${student.id})">Accept</button>
                            <button>Decline</button>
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
                })
        }

        function reloadSession() {
            const formData = new FormData(this);
            fetch('../../Server/fetchSession.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    console.log(data);

                    sessions.length = 0;
                    sessions.push(...data);
                    reloadStudentResult();
                })
        }

        window.addEventListener('load', () => {
            reloadData();
            reloadSession();
        });
    </script>
</body>

</html>