<?php
header('Content-Type: application/json');
include "db.php";

$videos = [];

// ✅ If latest video passed
if (isset($_GET['latest'])) {
    $latest = $_GET['latest'];

    // Add latest first
    $videos[] = [ "id" => 0, "video_path" => $latest, "views" => 0, "likes" => 0 ];

    // Then get random others excluding it
    $stmt = $conn->prepare("
        SELECT id, video_path, views, likes 
        FROM videos 
        WHERE video_path != ? 
        ORDER BY RAND() 
        LIMIT 9
    ");
    $stmt->bind_param("s", $latest);
    $stmt->execute();
    $result = $stmt->get_result();

} else {
    // Normal random feed
    $result = $conn->query("
        SELECT id, video_path, views, likes 
        FROM videos 
        ORDER BY RAND() 
        LIMIT 10
    ");
}

// Add remaining videos
while ($row = $result->fetch_assoc()) {
    $videos[] = $row;
}

echo json_encode($videos);
?>

