<?php
include 'Connection.php';
include 'sessionChecker.php';

$sql = "UPDATE sessions SET status = :status WHERE student_id = :student_id";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ":status" => $_POST['status'],
    ":student_id" => $_POST['student_id']
]);
?>