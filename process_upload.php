<?php
include "db.php";

$file = $_FILES['video'];

$filename = time()."_".$file['name'];
$input = "uploads/".$filename;
move_uploaded_file($file['tmp_name'],$input);

$output = "videos/480p_".time().".mp4";

exec("ffmpeg -i $input -vf scale=-2:480 -c:v libx264 -preset fast -crf 28 -c:a aac -b:a 128k $output");

$stmt = $conn->prepare("INSERT INTO videos (video_path) VALUES (?)");
$stmt->bind_param("s",$output);
$stmt->execute();

echo "
<div style='color:lime;text-align:center;margin-top:50px'>
✅ Upload complete! Redirecting... <br><br>
<a href='index.php?latest=".urlencode($output)."'>Click to return to feed</a>
</div>

<script>
setTimeout(()=>{
 window.location.href='index.php?latest=".urlencode($output)."';
},1500);
</script>
";
?>

