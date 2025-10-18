<?php
include 'Connection.php';
include 'sessionChecker.php';

$user = $_POST['email'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = :EMAIL";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ':EMAIL' => $user
]);
$rows = $stmt->fetch(PDO::FETCH_ASSOC);

if($rows){
    $cpassword = password_verify($pass, $rows['password']);
    if($cpassword){
        if($rows['user_type'] === "student"){
            $_SESSION['sessionID'] = session_id();
            $_SESSION['user_id'] = $rows['id'];
            $_SESSION['user_type'] = $rows['user_type'];    
            $_SESSION['user_name'] = $rows['name'];
            echo "Student";
        }else{
            $_SESSION['sessionID'] = session_id();
            $_SESSION['user_id'] = $rows['id'];
            $_SESSION['user_type'] = $rows['user_type'];    
            $_SESSION['user_name'] = $rows['name'];
            echo "Tutor";
        }
    }else{
        echo "Incorrect Email Or Password";
    }
}else{
    echo "Incorrect Email Or Password";
}
?>