<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | JAR Nexus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

background:linear-gradient(135deg,#0B1020,#151B33);

color:white;

min-height:100vh;

display:flex;

justify-content:center;

align-items:center;

overflow:hidden;

}

/* Background Glow */

body::before{

content:"";

position:absolute;

width:350px;

height:350px;

background:#7C3AED;

filter:blur(180px);

top:-100px;

left:-100px;

opacity:.35;

}

body::after{

content:"";

position:absolute;

width:350px;

height:350px;

background:#4F46E5;

filter:blur(180px);

bottom:-120px;

right:-120px;

opacity:.35;

}

/* Main Card */

.login-card{

position:relative;

z-index:2;

background:rgba(22,27,46,.92);

backdrop-filter:blur(15px);

border:1px solid rgba(255,255,255,.08);

border-radius:30px;

overflow:hidden;

box-shadow:0 20px 60px rgba(0,0,0,.35);

}

/* Left Side */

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

font-size:100px;

margin-bottom:25px;

}

.left-side h2{

font-size:36px;

font-weight:700;

margin-bottom:15px;

}

.left-side p{

font-size:16px;

line-height:1.8;

opacity:.9;

}

/* Right Side */

.right-side{

padding:60px;

}

.right-side h2{

font-weight:700;

margin-bottom:10px;

}

.right-side p{

color:#BFC7DA;

margin-bottom:30px;

}

.form-control{

background:#10182D;

border:1px solid #2B3553;

padding:15px;

border-radius:12px;

color:white;

margin-bottom:20px;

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

right:18px;

top:18px;

cursor:pointer;

color:#A78BFA;

}

.form-check-label{

color:#BFC7DA;

}

.btn-login{

width:100%;

padding:15px;

border:none;

border-radius:12px;

background:linear-gradient(135deg,#7C3AED,#4F46E5);

color:white;

font-size:18px;

font-weight:600;

transition:.3s;

}

.btn-login:hover{

transform:translateY(-3px);

box-shadow:0 15px 35px rgba(124,58,237,.30);

}

.extra-links{

display:flex;

justify-content:space-between;

margin-top:20px;

}

.extra-links a{

text-decoration:none;

color:#A78BFA;

}

.extra-links a:hover{

color:white;

}

.register{

text-align:center;

margin-top:35px;

color:#BFC7DA;

}

.register a{

color:#A78BFA;

text-decoration:none;

font-weight:600;

}

.register a:hover{

color:white;

}

@media(max-width:992px){

.left-side{

display:none;

}

.right-side{

padding:40px;

}

}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-10">

<div class="login-card">

<div class="row g-0">

<!-- LEFT -->

<div class="col-lg-5">

<div class="left-side">

<i class="bi bi-rocket-takeoff-fill"></i>

<h2>Welcome Back!</h2>

<p>

Login and continue your startup journey with JAR Nexus.

</p>

</div>

</div>

<!-- RIGHT -->

<div class="col-lg-7">

<div class="right-side">

<h2>Sign In</h2>

<p>Enter your credentials to access your account.</p>

<form>

<input
type="email"
class="form-control"
placeholder="Email Address">

<div class="password-box">

<input
type="password"
class="form-control"
placeholder="Password">

<i class="bi bi-eye-fill"></i>

</div>

<div class="d-flex justify-content-between mb-4">

<div class="form-check">

<input
class="form-check-input"
type="checkbox">

<label class="form-check-label">

Remember Me

</label>

</div></div>

<button type="submit" class="btn-login">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

<div class="extra-links">

<a href="#">Forgot Password?</a>

<a href="register.php">Register</a>

</div>

<div class="register">

Don't have an account?

<a href="register.php">

Create One

</a>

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

// Show / Hide Password

const eye = document.querySelector(".password-box i");

const password = document.querySelector(".password-box input");

eye.addEventListener("click",()=>{

if(password.type==="password"){

password.type="text";

eye.classList.remove("bi-eye-fill");

eye.classList.add("bi-eye-slash-fill");

}

else{

password.type="password";

eye.classList.remove("bi-eye-slash-fill");

eye.classList.add("bi-eye-fill");

}

});

</script>

</body>

</html>