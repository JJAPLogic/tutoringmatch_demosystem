<?php
include 'Connection.php';
include 'sessionChecker.php';
header('Content-Type: application/json');
$chatData = [];

if(isset($_SESSION['sessionID'])){
    $sql = "SELECT * FROM messages WHERE sender_id = :thisUser OR receiver_id = :thisUser";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":thisUser" => $_SESSION['user_id']
    ]);
    $rows = $stmt->fetchALL(PDO::FETCH_ASSOC);
    if($rows){
        foreach($rows as $row){
            $chatData[] = [
            "sender_id" => $row['sender_id'],
            "receiver_id" => $row['receiver_id'],
            "message" => $row['message'],
            "timestamp" => $row['timestamp']
            ];
        }
        echo json_encode($chatData);
    }else{
        echo json_encode($chatData);
    }
}else{
    echo json_encode($chatData);
}
?>