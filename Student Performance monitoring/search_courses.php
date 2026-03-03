<?php
include 'database.php';

$query = "SELECT Subject_Code AS code, Subject_Name AS name FROM student_detail__1_"; 
$result = $conn->query($query);

$courses = [];
while($row = $result->fetch_assoc()){
    $courses[] = $row;
}

header('Content-Type: application/json');
echo json_encode($courses);
?>
