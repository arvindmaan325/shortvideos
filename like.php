<?php
include "db.php";

$id = intval($_POST['id']);

$conn->query("UPDATE videos SET likes = likes + 1 WHERE id = $id");
?>
