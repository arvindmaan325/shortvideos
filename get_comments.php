<?php
include "db.php";

$id = intval($_GET['id']);

$result = $conn->query("
    SELECT comment, created_at 
    FROM comments 
    WHERE video_id = $id 
    ORDER BY id DESC
");

$comments = [];

while ($row = $result->fetch_assoc()) {
    $comments[] = $row;
}

echo json_encode($comments);
?>
