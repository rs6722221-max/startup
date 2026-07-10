<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Coming Soon | JAR Nexus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

background:#0B1020;

height:100vh;

display:flex;

justify-content:center;

align-items:center;

overflow:hidden;

color:white;

position:relative;

}

/* Background Glow */

.glow1{

position:absolute;

width:350px;

height:350px;

background:#7C3AED;

border-radius:50%;

filter:blur(170px);

top:-100px;

left:-100px;

opacity:.45;

animation:float 8s ease-in-out infinite;

}

.glow2{

position:absolute;

width:350px;

height:350px;

background:#4F46E5;

border-radius:50%;

filter:blur(170px);

bottom:-120px;

right:-120px;

opacity:.45;

animation:float2 8s ease-in-out infinite;

}

@keyframes float{

50%{

transform:translateY(30px);

}

}

@keyframes float2{

50%{

transform:translateY(-30px);

}

}

.card-box{

position:relative;

z-index:10;

width:900px;

max-width:95%;

background:rgba(22,27,46,.92);

border:1px solid rgba(255,255,255,.08);

backdrop-filter:blur(15px);

border-radius:30px;

padding:70px;

text-align:center;

box-shadow:0 25px 60px rgba(0,0,0,.40);

}

.video-circle{

width:130px;

height:130px;

margin:auto;

border-radius:50%;

background:linear-gradient(135deg,#7C3AED,#4F46E5);

display:flex;

justify-content:center;

align-items:center;

margin-bottom:30px;

animation:pulse 2s infinite;

}

.video-circle i{

font-size:60px;

}

@keyframes pulse{

0%{

transform:scale(1);

}

50%{

transform:scale(1.08);

}

100%{

transform:scale(1);

}

}

.badge-custom{

display:inline-block;

padding:10px 20px;

background:rgba(124,58,237,.15);

border:1px solid #7C3AED;

border-radius:50px;

color:#C4B5FD;

margin-bottom:20px;

}

h1{

font-size:65px;

font-weight:800;

margin-bottom:15px;

}

h1 span{

color:#8B5CF6;

}

.desc{

max-width:700px;

margin:auto;

color:#C5C7D0;

font-size:18px;

line-height:1.9;

margin-bottom:35px;

}

.launch{

display:inline-block;

padding:15px 28px;

background:#111827;

border-radius:12px;

border:1px solid rgba(255,255,255,.08);

margin-bottom:35px;

}

.launch strong{

color:#8B5CF6;

font-size:18px;

}

.btn-back{

display:inline-block;

padding:16px 40px;

background:linear-gradient(135deg,#7C3AED,#4F46E5);

border-radius:12px;

color:white;

text-decoration:none;

font-weight:600;

transition:.3s;

}

.btn-back:hover{

transform:translateY(-4px);

box-shadow:0 15px 35px rgba(124,58,237,.35);

color:white;

}

</style>

</head>

<body>

<div class="glow1"></div>

<div class="glow2"></div>

<div class="card-box">

<div class="video-circle">

<i class="bi bi-camera-video-fill"></i>

</div>

<div class="badge-custom">

🎬 JAR Nexus Learning Hub

</div>

<h1>

Coming <span>Soon</span>

</h1>

<p class="desc">

We're creating an exclusive collection of startup tutorials,
expert mentorship videos, founder interviews, investment masterclasses,
live webinars and practical learning resources to help entrepreneurs
grow faster.

</p>

<div class="launch">

<strong>Expected Launch:</strong>

Very Soon 🚀

</div>