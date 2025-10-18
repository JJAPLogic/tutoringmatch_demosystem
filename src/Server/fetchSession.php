<?php 
include 'Connection.php';
include 'sessionChecker.php';
header('Content-Type: application/json');

$session = [];
if(isset($_SESSION['user_type'])){
    $user_type_column = $_SESSION['user_type'] . "_id";

    $sql = "SELECT * FROM sessions WHERE $user_type_column = :userID";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":userID" => $_SESSION['user_id']
    ]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if($rows){
        foreach($rows as $row){
            $session[] = [
                "id" => $row['id'],
                "tutor_id" => $row['tutor_id'],
                "student_id" => $row['student_id'],
                "subject" => $row['subject'],
                "session_date" => $row['session_date'],
                "status" => $row['status'],
                "created_at" => $row['created_at'],
            ];
        }
    }
}

echo json_encode($session);
?>