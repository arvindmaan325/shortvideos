<!DOCTYPE html>
<html>
<body style="background:#111;color:white;text-align:center">

<h2>Upload Video</h2>

<input type="file" id="file">

<div style="width:100%;background:#333;margin-top:20px">
<div id="bar" style="width:0;height:20px;background:lime"></div>
</div>

<div id="status"></div>

<script>
document.getElementById("file").onchange=e=>{
 let file=e.target.files[0];
 let xhr=new XMLHttpRequest();
 let form=new FormData();
 form.append("video",file);

 xhr.open("POST","process_upload.php");

 xhr.upload.onprogress=e=>{
  let p=(e.loaded/e.total)*100;
  document.getElementById("bar").style.width=p+"%";
 };

 xhr.onload=()=>document.getElementById("status").innerHTML=xhr.responseText;

 xhr.send(form);
};
</script>

</body>
</html>

