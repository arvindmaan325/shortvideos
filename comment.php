<?php
include "db.php";

$id = intval($_POST['id']);
$comment = $_POST['comment'];

$stmt = $conn->prepare("INSERT INTO comments (video_id, comment) VALUES (?, ?)");
$stmt->bind_param("is", $id, $comment);
$stmt->execute();

echo "OK";
?>
