<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body,html{margin:0;padding:0;background:black;overflow:hidden}
video{width:100%;height:100vh;object-fit:cover}

#overlay{
 position:absolute;
 right:15px;
 bottom:180px;
 color:white;
 display:flex;
 flex-direction:column;
 align-items:center;
 gap:20px;
}

.overlay-btn{
 font-size:30px;
 background:rgba(0,0,0,0.5);
 padding:14px 16px;
 border-radius:50px;
 min-width:70px;
 text-align:center;
}

.overlay-count{
 display:block;
 font-size:18px;
 margin-top:6px;
}

#commentsBox{
 position:absolute;bottom:0;width:100%;background:black;color:white;
 max-height:40%;display:none;overflow:auto
}
</style>
</head>

<body>

<video id="videoPlayer" autoplay controls></video>

<div id="overlay">

<div class="overlay-btn" onclick="likeVideo()">
 ❤️
 <span id="likeCount" class="overlay-count">0</span>
</div>

<div class="overlay-btn">
 👁️
 <span id="viewCount" class="overlay-count">0</span>
</div>

<div class="overlay-btn" onclick="toggleComments()">
 💬
</div>

</div>

<div id="commentsBox">
<div id="commentsList"></div>
<input id="commentInput">
<button onclick="sendComment()">Send</button>
</div>

<div id="preloadContainer" style="display:none;"></div>

<script>
let videos = [];
let currentIndex = 0;
let player = document.getElementById("videoPlayer");
let preloadContainer = document.getElementById("preloadContainer");

const PRELOAD_COUNT = 2;

async function loadVideos() {
 let urlParams = new URLSearchParams(window.location.search);
 let latest = urlParams.get("latest");

 let api = "load_videos.php";
 if (latest) api += "?latest=" + latest;

 let res = await fetch(api);
 let data = await res.json();

 videos = videos.concat(data);
}

function changeVideo() {
 if (!videos[currentIndex]) return;

 player.src = videos[currentIndex].video_path;
 player.play();

 updateUI();
 preloadVideos();

 if (videos.length - currentIndex <= 3) loadVideos();
}

function nextVideo(){currentIndex++;changeVideo();}
function prevVideo(){currentIndex=Math.max(0,currentIndex-1);changeVideo();}

function updateUI(){
 let v = videos[currentIndex];

 document.getElementById("likeCount").innerText = v.likes;
 document.getElementById("viewCount").innerText = v.views;

 fetch("view.php",{method:"POST",body:new URLSearchParams({id:v.id})});
}

function likeVideo(){
 let v = videos[currentIndex];

 fetch("like.php",{method:"POST",body:new URLSearchParams({id:v.id})});
 v.likes++;
 document.getElementById("likeCount").innerText = v.likes;
}

function preloadVideos(){
 preloadContainer.innerHTML="";
 for(let i=1;i<=PRELOAD_COUNT;i++){
  let next=videos[currentIndex+i];
  if(next){
   let vid=document.createElement("video");
   vid.src=next.video_path;
   vid.preload="auto";
   vid.muted=true;
   preloadContainer.appendChild(vid);
  }
 }
}

player.addEventListener("ended", nextVideo);

// comments
function toggleComments(){
 let box=document.getElementById("commentsBox");
 box.style.display = box.style.display==="none"?"block":"none";
 loadComments();
}

function loadComments(){
 let v=videos[currentIndex];
 fetch("get_comments.php?id="+v.id)
 .then(r=>r.json())
 .then(data=>{
  let html="";
  data.forEach(c=> html+="<div>"+c.comment+"</div>");
  document.getElementById("commentsList").innerHTML=html;
 });
}

function sendComment(){
 let v=videos[currentIndex];
 let input=document.getElementById("commentInput");

 fetch("comment.php",{
  method:"POST",
  body:new URLSearchParams({id:v.id,comment:input.value})
 });

 input.value="";
 loadComments();
}

// swipe
let startY=0;
document.addEventListener("touchstart",e=>startY=e.touches[0].clientY);
document.addEventListener("touchend",e=>{
 let endY=e.changedTouches[0].clientY;
 if(startY-endY>50) nextVideo();
 else if(endY-startY>50) prevVideo();
});

// init
(async()=>{
 await loadVideos();
 changeVideo();
})();
</script>

</body>
</html>

