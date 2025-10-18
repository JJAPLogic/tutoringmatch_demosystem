<?php 
include 'connection.php';
header('Content-Type: application/json');

$users = [];

$sql = "SELECT * FROM users";
$stmt = $conn->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if($rows){
    foreach($rows as $row){
    $users[] = [
        "id" => $row['id'],
        "name" => $row['name'],
        "email" => $row['email'],
        "user_type" => $row['user_type'],
        "subject" => $row['subject'],
        "description" => $row['description'],
        "created_at"=> $row['created_at'],
    ];
    }
    echo json_encode($users);
}else{
    echo json_encode($users);
}
?>