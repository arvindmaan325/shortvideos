<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>
body,html{
 margin:0;
 padding:0;
 background:black;
 overflow:hidden;
 font-family:Arial;
}

video{
 width:100%;
 height:100vh;
 object-fit:cover;
}

/* RIGHT SIDE UI */
#overlay{
 position:absolute;
 right:15px;
 bottom:140px;
 display:flex;
 flex-direction:column;
 align-items:center;
 gap:25px;
 color:white;
}

/* BUTTON STYLE */
.overlay-btn{
 font-size:32px;
 background:rgba(0,0,0,0.4);
 backdrop-filter: blur(10px);
 padding:14px;
 border-radius:50%;
 text-align:center;
 width:70px;
 height:70px;
 display:flex;
 flex-direction:column;
 justify-content:center;
 align-items:center;
}

/* COUNTS */
.overlay-count{
 font-size:14px;
 margin-top:5px;
}

/* COMMENTS PANEL */
#commentsBox{
 position:absolute;
 bottom:0;
 width:100%;
 background:rgba(0,0,0,0.9);
 color:white;
 max-height:50%;
 display:none;
 overflow:auto;
 padding:10px;
 border-top-left-radius:20px;
 border-top-right-radius:20px;
}

/* INPUT */
#commentInput{
 width:75%;
 padding:10px;
 border:none;
 border-radius:10px;
}

/* HEART ANIMATION */
.heart{
 position:absolute;
 color:white;
 font-size:80px;
 animation:pop 0.8s ease forwards;
 pointer-events:none;
}

@keyframes pop{
 0%{transform:scale(0.5);opacity:1}
 100%{transform:scale(1.5);opacity:0}
}
</style>

</head>

<body>

<video id="videoPlayer" autoplay playsinline></video>

<!-- UI -->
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
 <span id="commentCount" class="overlay-count">0</span>
</div>

</div>

<!-- COMMENTS -->
<div id="commentsBox">
<div id="commentsList"></div>

<input id="commentInput" placeholder="Add comment...">
<button onclick="sendComment()">Send</button>
</div>

<div id="preloadContainer" style="display:none;"></div>

<script>
let videos = [];
let currentIndex = 0;
let player = document.getElementById("videoPlayer");
let preloadContainer = document.getElementById("preloadContainer");

const PRELOAD_COUNT = 2;

/* LOAD VIDEOS */
async function loadVideos() {
 let urlParams = new URLSearchParams(window.location.search);
 let latest = urlParams.get("latest");

 let api = "load_videos.php";
 if (latest) api += "?latest=" + latest;

 let res = await fetch(api);
 let data = await res.json();

 videos = videos.concat(data);
}

/* CHANGE VIDEO */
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

/* UPDATE UI */
function updateUI(){
 let v = videos[currentIndex];

 document.getElementById("likeCount").innerText = v.likes;
 document.getElementById("viewCount").innerText = v.views;

 fetch("view.php",{method:"POST",body:new URLSearchParams({id:v.id})});
}

/* LIKE */
function likeVideo(){
 let v = videos[currentIndex];

 fetch("like.php",{method:"POST",body:new URLSearchParams({id:v.id})});
 v.likes++;

 document.getElementById("likeCount").innerText = v.likes;

 showHeart();
}

/* HEART ANIMATION */
function showHeart(){
 let heart = document.createElement("div");
 heart.className = "heart";
 heart.innerText = "❤️";

 heart.style.left = (window.innerWidth/2 - 20) + "px";
 heart.style.top = (window.innerHeight/2 - 40) + "px";

 document.body.appendChild(heart);

 setTimeout(()=>heart.remove(),800);
}

/* PRELOAD */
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

/* COMMENTS */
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
  data.forEach(c=> html+="<div style='padding:5px 0'>💬 "+c.comment+"</div>");
  document.getElementById("commentsList").innerHTML=html;
  document.getElementById("commentCount").innerText=data.length;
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

/* SWIPE */
let startY=0;

document.addEventListener("touchstart",e=>{
 startY=e.touches[0].clientY;
});

document.addEventListener("touchend",e=>{
 let endY=e.changedTouches[0].clientY;

 if(startY-endY>50) nextVideo();
 else if(endY-startY>50) prevVideo();
});

/* DOUBLE TAP LIKE */
let lastTap=0;

document.addEventListener("touchend",function(e){
 let now = new Date().getTime();
 if(now - lastTap < 300){
  likeVideo();
 }
 lastTap = now;
});

/* AUTO NEXT */
player.addEventListener("ended", nextVideo);

/* INIT */
(async()=>{
 await loadVideos();
 changeVideo();
})();
</script>

</body>
</html>

