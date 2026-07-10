<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact | JAR Nexus</title>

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
color:#fff;
overflow-x:hidden;
}

/* Hero */

.hero{
padding:90px 0 70px;
}

.badge-title{
display:inline-block;
padding:10px 20px;
border:1px solid #7C3AED;
background:rgba(124,58,237,.15);
border-radius:50px;
color:#C084FC;
margin-bottom:20px;
}

.hero h1{
font-size:60px;
font-weight:700;
line-height:1.2;
}

.hero span{
color:#8B5CF6;
}

.hero p{
margin-top:20px;
font-size:18px;
color:#BFC7DA;
line-height:1.8;
}

/* Contact Cards */

.contact-card{
background:#161B2E;
padding:30px;
border-radius:22px;
border:1px solid rgba(255,255,255,.08);
margin-bottom:25px;
transition:.4s;
}

.contact-card:hover{
transform:translateY(-10px);
border-color:#7C3AED;
box-shadow:0 20px 45px rgba(124,58,237,.30);
}

.contact-icon{
width:65px;
height:65px;
background:linear-gradient(135deg,#7C3AED,#4F46E5);
border-radius:18px;
display:flex;
justify-content:center;
align-items:center;
margin-bottom:20px;
}

.contact-icon i{
font-size:28px;
color:white;
}

.contact-card h4{
font-size:22px;
margin-bottom:10px;
}

.contact-card p{
color:#BFC7DA;
margin:0;
}

/* Contact Form */

.form-box{
background:#161B2E;
padding:40px;
border-radius:25px;
border:1px solid rgba(255,255,255,.08);
}

.form-box h3{
margin-bottom:30px;
}

.form-control{
background:#10182D;
border:1px solid #2C3552;
padding:15px;
color:white;
border-radius:14px;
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

textarea{
resize:none;
height:180px;
}

.send-btn{
width:100%;
padding:15px;
background:linear-gradient(135deg,#7C3AED,#4F46E5);
border:none;
border-radius:14px;
font-weight:600;
font-size:18px;
color:white;
transition:.3s;
}

.send-btn:hover{
transform:translateY(-4px);
box-shadow:0 15px 30px rgba(203, 63, 168, 0.3);
}

.section-title{
text-align:center;
margin-bottom:60px;
}

.section-title h2{
font-size:45px;
font-weight:700;
}

.section-title p{
color:#BFC7DA;
max-width:650px;
margin:auto;
margin-top:15px;
}

.map-section{
padding:80px 0;
}

.map{
overflow:hidden;
border-radius:25px;
border:2px solid rgba(255,255,255,.08);
}

</style>

</head>

<body>

<section class="hero">

<div class="container">

<div class="section-title">

<div class="badge-title">
CONTACT US
</div>

<h1>
Let's <span>Connect</span>
</h1>

<p>
Have an idea? Looking for startup guidance, investment opportunities,
or collaboration? We'd love to hear from you.
</p>

</div>

<div class="row">

<div class="col-lg-4">

<div class="contact-card">

<div class="contact-icon">
<i class="bi bi-envelope-fill"></i>
</div>

<h4>Email</h4>

<p>support@jarnexus.com</p>

</div>

<div class="contact-card">

<div class="contact-icon">
<i class="bi bi-telephone-fill"></i>
</div>

<h4>Phone</h4>

<p>+91 98765 43210</p>

</div>

<div class="contact-card">

<div class="contact-icon">
<i class="bi bi-geo-alt-fill"></i>
</div>

<h4>Address</h4>

<p>JAR Nexus Innovation Hub,<br>New Delhi, India</p>

</div>

<div class="contact-card">

<div class="contact-icon">
<i class="bi bi-clock-fill"></i>
</div>

<h4>Working Hours</h4>

<p>Monday - Saturday<br>9:00 AM - 6:00 PM</p>

</div>

</div>

<div class="col-lg-8">

<div class="form-box">

<h3>Send us a Message</h3>

<form>

<div class="row">

<div class="col-md-6">
<input type="text" class="form-control" placeholder="Full Name">
</div>

<div class="col-md-6">
<input type="email" class="form-control" placeholder="Email Address">
</div>

</div>

<input type="text" class="form-control" placeholder="Subject">

<textarea class="form-control" placeholder="Write your Message"></textarea>

<button class="send-btn">
Send Message
</button>

</form>

</div>

</div>

</div>

</div>

</section>
<!-- Google Map -->

<section class="map-section">

<div class="container">

<div class="section-title">

<h2>Visit Our Office</h2>

<p>
Meet our team and explore how JAR Nexus can help transform your startup idea into reality.
</p>

</div>

<div class="map">

<iframe
src="https://www.google.com/maps?q=New+Delhi&output=embed"
width="100%"
height="450"
style="border:0;"
allowfullscreen=""
loading="lazy">
</iframe>

</div>

</div>

</section>


<!-- FAQ -->

<section class="py-5">

<div class="container">

<div class="section-title">

<h2>Frequently Asked Questions</h2>

<p>
Everything you need to know before reaching out to us.
</p>

</div>

<div class="accordion accordion-flush" id="faq">

<div class="accordion-item bg-dark text-white border-secondary">

<h2 class="accordion-header">

<button class="accordion-button collapsed bg-dark text-white"
type="button"
data-bs-toggle="collapse"
data-bs-target="#one">

Who can join JAR Nexus?

</button>

</h2>

<div id="one" class="accordion-collapse collapse"
data-bs-parent="#faq">

<div class="accordion-body">

Students, entrepreneurs and early-stage startups are welcome to join our incubation programs.

</div>

</div>

</div>

<div class="accordion-item bg-dark text-white border-secondary">

<h2 class="accordion-header">

<button class="accordion-button collapsed bg-dark text-white"
type="button"
data-bs-toggle="collapse"
data-bs-target="#two">

How do I apply?

</button>

</h2>

<div id="two" class="accordion-collapse collapse"
data-bs-parent="#faq">

<div class="accordion-body">

Simply register on our platform and submit your startup idea for review.

</div>

</div>

</div>

<div class="accordion-item bg-dark text-white border-secondary">

<h2 class="accordion-header">

<button class="accordion-button collapsed bg-dark text-white"
type="button"
data-bs-toggle="collapse"
data-bs-target="#three">

Do you provide funding?

</button>

</h2>

<div id="three" class="accordion-collapse collapse"
data-bs-parent="#faq">

<div class="accordion-body">

We connect selected startups with mentors, investors and funding opportunities.

</div>

</div>

</div>

</div>

</div>

</section>


<!-- Call To Action -->

<section class="py-5">

<div class="container">

<div class="contact-card text-center">

<h2 class="mb-3">
Ready to Build Your Startup?
</h2>

<p class="mb-4">
Join JAR Nexus today and take the next step toward innovation and success.
</p>

<a href="register.php" class="btn btn-lg send-btn">
Get Started
</a>

</div>

</div>

</section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>