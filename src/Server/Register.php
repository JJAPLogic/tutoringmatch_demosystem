<?php
include 'Connection.php';

//Merge Into Full Name
$fullName = $_POST['firstName']." ".$_POST['middleInitial']."."." ".$_POST['lastName'];

$email = $_POST['email'];
$password = $_POST['password'];
$user_Type = $_POST['user_Type'];
$subject = isset($_POST['subject']) ? $_POST['subject'] : null;
$description = isset($_POST['description']) ? $_POST['description'] : null;

$sql = "SELECT * FROM users WHERE email = :EMAIL OR name = :fn";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ':EMAIL' => $email,
    ':fn' => $fullName
]);
$rows = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$rows){
    $PasswordHashed = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password, user_type, subject, description) VALUES (:name, :email, :password, :user_type, :subject, :description)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":name" => $fullName,
        ":email" => $email,
        ":password" => $PasswordHashed,
        ":user_type" => $user_Type,
        ":subject" => $subject,
        ":description" => $description,
    ]);

    if($stmt){
        echo "Success";
    }else{
        echo "Failed";
    }

}else{
    echo "User Already Existed";
}
?>