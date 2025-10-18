<?php
session_start();

function checkSession() {
    $currentFile = basename($_SERVER['PHP_SELF']);
    $allowedPages = ['authentication.php', 'register.php'];

    if (!isset($_SESSION['sessionID'])) {
        if (!in_array($currentFile, $allowedPages)) {
            header("Location: ../authentication.php");
            exit();
        }
    } else {
        if (in_array($currentFile, $allowedPages)) {
            if($_SESSION['user_type'] === "student"){
                header("Location: ../Pages/Student/student_home.php");
                exit();
            }else if($_SESSION['user_type'] === "tutor"){
                header("Location: ../Pages/Tutor/tutor_home.php");
                exit();
            }else{
                echo "Something Went Wrong...";
            }
        }
    }
}
?>