<?php 
include 'Connection.php';
include 'sessionChecker.php';

if(isset($_SESSION['user_id'])){

    $sql = "INSERT INTO sessions (tutor_id, student_id, subject, session_date, status) VALUES (:tutor_id, :student_id, :subject, :session_date, :status)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":tutor_id" => $_POST['tutor_id'],
        ":student_id" => $_SESSION['user_id'],
        ":subject" => $_POST['subject'],
        ":session_date" => $_POST['session_date'],
        ":status" => $_POST['status']
    ]);

    echo "Requested";
}
?>