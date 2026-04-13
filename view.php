<?php
include "db.php";

$id = intval($_POST['id']);

$conn->query("UPDATE videos SET views = views + 1 WHERE id = $id");
?>
