<?php 
include '../Server/sessionChecker.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../Styles/registration.css">
</head>

<body>
    <div class="registerationContainer">
        <form action="" id="registerationForm">
            <h2>Student & Tutor Login Form</h2>
            <div class="buttonContainer"></div>
            <div class="inputContainer">
                <input type="text" name="firstName" placeholder="First Name" required>
                <input type="text" name="middleInitial" maxlength="1" placeholder="Middle Initial" required>
                <input type="text" name="lastName" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" id="password" placeholder="Password" autocomplete required>
                <input type="password" name="cpassword" id="cpassword" placeholder="Confirm Password" required>
                <label><input type="radio" name="user_Type" value="Student" onclick="addOns('deactivate')" required>
                    Student</label>
                <label><input type="radio" name="user_Type" value="Tutor" onclick="addOns('activate')" required>
                    Tutor</label>
                <div id="addOns">
                </div>
                <button>Submit</button>
                <p id="response"></p>
            </div>
            <div class="bottomLine">
                <h3>Made Possible By <span>Name</span> <span>Name</span> <span>Name</span></h3>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('registerationForm').addEventListener('submit', (e) => {
            e.preventDefault();

            const pass = document.getElementById('password').value;
            const cpass = document.getElementById('cpassword').value;
            const responseContainer = document.getElementById('response');

            if(pass != cpass){
                responseContainer.innerText = "Password Doesnt Match!";
                return false;
            }

            const formData = new FormData(e.target);
            fetch('../Server/Register.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    console.log(data);
                })
        })

        function addOns(value) {
            const addOn = document.getElementById('addOns');
            addOn.innerHTML = "";

            if (value === "activate") {
                addOn.style.display = 'flex';

                addOn.innerHTML = `<select name="subject" required>
                        <option value="" hidden>-- Select Subject --</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="Science">Science</option>
                        <option value="English">English</option>
                        <option value="Filipino">Filipino</option>
                        <option value="History">History</option>
                        <option value="Computer / ICT">Computer / ICT</option>
                        <option value="Economics">Economics</option>
                        <option value="Physics">Physics</option>
                        <option value="Chemistry">Chemistry</option>
                        <option value="Biology">Biology</option>
                    </select>
                    <textarea name="description" placeholder="Description..." required></textarea>`;
            } else {
                addOn.style.display = 'none';
            }
        }
    </script>
</body>

</html>