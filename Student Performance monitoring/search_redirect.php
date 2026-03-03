<?php
include 'database.php';

$keyword = trim($_GET['keyword'] ?? '');
$response = ['type' => '', 'id' => ''];

if ($keyword) {
    $like = "%$keyword%";

    $stmt = $conn->prepare("SELECT ID FROM student_detail__1_ WHERE Name LIKE ? OR ID LIKE ? LIMIT 1");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $response = ['type' => 'student', 'id' => $row['ID']];
    }
}

echo json_encode($response);
?>
