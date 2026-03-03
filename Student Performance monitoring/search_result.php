<?php
include 'database.php';

$keyword = $_GET['keyword'] ?? '';
$keyword = trim($keyword);
$result = ['type' => '', 'id' => ''];

if ($keyword) {
    $stmt = $conn->prepare("SELECT ID FROM student_detail__1_ WHERE Name = ? LIMIT 1");
    $stmt->bind_param("s", $keyword);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $result['type'] = 'student';
        $result['id'] = $row['ID'];
    } else {
        $stmt = $conn->prepare("SELECT ID FROM student_detail__1_ WHERE ID = ? LIMIT 1");
        $stmt->bind_param("s", $keyword);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $result['type'] = 'student';
            $result['id'] = $row['ID'];
        } else {
            $stmt = $conn->prepare("SELECT ID FROM course_table WHERE Course_Name = ? LIMIT 1");
            $stmt->bind_param("s", $keyword);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows > 0) {
                $row = $res->fetch_assoc();
                $result['type'] = 'course';
                $result['id'] = $row['ID'];
            }
        }
    }
}

header('Content-Type: application/json');
echo json_encode($result);
?>
