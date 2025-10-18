<?php 
include '../Server/sessionChecker.php';
checkSession();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../Styles/authentication.css">
</head>

<body>
    <div class="loginContainer">
        <form action="" id="loginForm">
            <h2>Student & Tutor Login Form</h2>
            <div class="buttonContainer"></div>
            <div class="inputContainer">
                <input type="text" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button>Submit</button>
            </div>
            <div class="bottomLine">
                <h3>Made Possible By <span>Name</span> <span>Name</span> <span>Name</span></h3>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('loginForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch('../Server/Authentication.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    if (data === "Student") {
                        Swal.fire({
                            title: "Logged In Successfuly!",
                            icon: "success",
                        });
                        setTimeout(() => {
                            window.location.href = "Student/student_home.php"
                        }, 600);
                    } else if (data === "Tutor") {
                        Swal.fire({
                            title: "Logged In Successfuly!",
                            icon: "success",
                        });
                        setTimeout(() => {
                            window.location.href = "Tutor/tutor_home.php"
                        }, 600);
                    } else {
                        console.log(data);
                    }
                })
        })
    </script>
</body>

</html>