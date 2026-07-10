<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | JAR Nexus</title>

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
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:50px 0;
overflow-x:hidden;
color:white;
position:relative;
}

body::before{
content:"";
position:absolute;
width:350px;
height:350px;
background:#7C3AED;
border-radius:50%;
filter:blur(170px);
top:-120px;
left:-120px;
opacity:.35;
}

body::after{
content:"";
position:absolute;
width:350px;
height:350px;
background:#4F46E5;
border-radius:50%;
filter:blur(170px);
bottom:-120px;
right:-120px;
opacity:.35;
}

.register-card{
position:relative;
z-index:10;
background:rgba(22,27,46,.95);
backdrop-filter:blur(15px);
border:1px solid rgba(255,255,255,.08);
border-radius:30px;
overflow:hidden;
box-shadow:0 25px 60px rgba(0,0,0,.4);
}

.left-side{
background:linear-gradient(160deg,#7C3AED,#4F46E5);
padding:60px 40px;
height:100%;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
text-align:center;
}

.left-side i{
font-size:90px;
margin-bottom:25px;
}

.left-side h2{
font-size:36px;
font-weight:700;
margin-bottom:20px;
}

.left-side p{
line-height:1.8;
margin-bottom:30px;
}

.left-side ul{
list-style:none;
padding:0;
width:100%;
}

.left-side li{
margin:15px 0;
font-size:17px;
}

.left-side li i{
margin-right:10px;
font-size:18px;
}

.right-side{
padding:50px;
}

.right-side h2{
font-weight:700;
margin-bottom:10px;
}

.right-side p{
color:#C5C7D0;
margin-bottom:30px;
}

.form-control{
background:#10182D;
border:1px solid #2B3553;
color:white;
padding:14px;
border-radius:12px;
margin-bottom:18px;
}

.form-control::placeholder{
color:#9CA3AF;
}

.form-control:focus{
background:#10182D;
border-color:#7C3AED;
box-shadow:none;
color:white;
}

.password-box{
position:relative;
}

.password-box i{
position:absolute;
top:18px;
right:18px;
cursor:pointer;
color:#A78BFA;
}

.btn-register{
width:100%;
padding:15px;
background:linear-gradient(135deg,#7C3AED,#4F46E5);
border:none;
border-radius:12px;
font-size:18px;
font-weight:600;
color:white;
transition:.3s;
}

.btn-register:hover{
transform:translateY(-3px);
box-shadow:0 15px 30px rgba(124,58,237,.35);
}

@media(max-width:992px){

.left-side{
display:none;
}

.right-side{
padding:35px;
}

}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-11">

<div class="register-card">

<div class="row g-0">

<div class="col-lg-5">

<div class="left-side">

<i class="bi bi-rocket-takeoff-fill"></i>

<h2>Join JAR Nexus</h2>

<p>
Start your entrepreneurial journey with India's growing startup ecosystem.
</p>

<ul>

<li><i class="bi bi-check-circle-fill"></i> Expert Mentorship</li>

<li><i class="bi bi-check-circle-fill"></i> Startup Networking</li>

<li><i class="bi bi-check-circle-fill"></i> Funding Opportunities</li>

<li><i class="bi bi-check-circle-fill"></i> Learning Resources</li>

</ul>

</div>

</div>

<div class="col-lg-7">

<div class="right-side">

<h2>Create Account</h2>

<p>Create your JAR Nexus account to continue.</p>

<form>

<div class="row">

<div class="col-md-6">

<input type="text" class="form-control" placeholder="Full Name">

</div>

<div class="col-md-6">

<input type="email" class="form-control" placeholder="Email Address">

</div>

</div>

<div class="row">

<div class="col-md-6">

<input type="text" class="form-control" placeholder="Phone Number">

</div>

<div class="col-md-6">

<input type="text" class="form-control" placeholder="Startup Name">

</div>

</div>

<div class="password-box">

<input type="password" class="form-control" placeholder="Password">

<i class="bi bi-eye-fill"></i>

</div>

<div class="password-box">

<input type="password" class="form-control" placeholder="Confirm Password">

<i class="bi bi-eye-fill"></i>

</div><div class="form-check mb-4">

<input
class="form-check-input"
type="checkbox"
id="terms">

<label
class="form-check-label"
for="terms">

I agree to the

<a
href="#"
style="color:#A78BFA;text-decoration:none;">

Terms & Conditions

</a>

</label>

</div>

<button
type="submit"
class="btn-register">

<i class="bi bi-person-plus-fill"></i>

Create Account

</button>

<div class="text-center mt-4">

<p style="color:#C5C7D0;">

Already have an account?

<a
href="login.php"
style="color:#A78BFA;text-decoration:none;font-weight:600;">

Login Here

</a>

</p>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

const eyes = document.querySelectorAll(".password-box i");

const passwords = document.querySelectorAll(".password-box input");

eyes.forEach((eye,index)=>{

eye.addEventListener("click",()=>{

if(passwords[index].type==="password"){

passwords[index].type="text";

eye.classList.remove("bi-eye-fill");

eye.classList.add("bi-eye-slash-fill");

}

else{

passwords[index].type="password";

eye.classList.remove("bi-eye-slash-fill");

eye.classList.add("bi-eye-fill");

}

});

});

</script>

</body>

</html>