<?php
include 'Connection.php';
include 'sessionChecker.php';

$send = $_POST['send'];
$message = $_POST['message'];

if(isset($message)){
    $sql = "INSERT INTO messages (sender_id, receiver_id, message) VALUES (:user, :sendUser, :message)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":user" => $_SESSION['user_id'],
        ":sendUser" => $send,
        ":message" => $message
    ]);

    if($stmt){
        echo "Success";
    }else{
        echo "Something went wrong";
    }
}else{
    echo "No Message";
}
?>