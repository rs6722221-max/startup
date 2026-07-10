<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Investors | JAR Nexus</title>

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

background:#0B1020;

color:white;

overflow-x:hidden;

}

/* Background Glow */

body::before{

content:"";

position:fixed;

width:400px;

height:400px;

background:#7C3AED;

filter:blur(180px);

top:-150px;

left:-150px;

opacity:.35;

z-index:-1;

}

body::after{

content:"";

position:fixed;

width:400px;

height:400px;

background:#4F46E5;

filter:blur(180px);

bottom:-150px;

right:-150px;

opacity:.35;

z-index:-1;

}

/* Hero */

.hero{

padding:110px 0;

text-align:center;

}

.hero h1{

font-size:65px;

font-weight:700;

margin-bottom:20px;

}

.hero span{

color:#8B5CF6;

}

.hero p{

max-width:700px;

margin:auto;

font-size:18px;

color:#C5C7D0;

line-height:1.8;

}

.hero-btn{

margin-top:35px;

}

.btn-purple{

background:linear-gradient(135deg,#7C3AED,#4F46E5);

color:white;

padding:15px 35px;

border-radius:12px;

text-decoration:none;

margin-right:15px;

display:inline-block;

font-weight:600;

transition:.3s;

}

.btn-purple:hover{

transform:translateY(-4px);

color:white;

}

.btn-outline{

border:1px solid #7C3AED;

padding:15px 35px;

border-radius:12px;

text-decoration:none;

color:white;

transition:.3s;

display:inline-block;

}

.btn-outline:hover{

background:#7C3AED;

color:white;

}

/* Section */

.section{

padding:80px 0;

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

margin-top:15px;

}

/* Investor Card */

.investor-card{

background:#161B2E;

padding:35px;

border-radius:25px;

border:1px solid rgba(255,255,255,.08);

transition:.4s;

text-align:center;

height:100%;

}

.investor-card:hover{

transform:translateY(-10px);

border-color:#7C3AED;

box-shadow:0 20px 40px rgba(124,58,237,.30);

}

.investor-img{

width:90px;

height:90px;

border-radius:50%;

background:linear-gradient(135deg,#7C3AED,#4F46E5);

display:flex;

align-items:center;

justify-content:center;

margin:auto;

margin-bottom:20px;

}

.investor-img i{

font-size:45px;

}

.investor-card h4{

margin-bottom:8px;

}

.investor-card span{

color:#A78BFA;

font-size:15px;

}

.investor-card p{

margin-top:18px;

color:#BFC7DA;

line-height:1.8;

}

</style>

</head>

<body>

<!-- HERO -->

<section class="hero">

<div class="container">

<h1>

Meet Our <span>Investors</span>

</h1>

<p>

Connect with leading angel investors, venture capitalists and industry experts who are ready to fund innovative startup ideas.

</p>

<div class="hero-btn">

<a href="#" class="btn-purple">

Explore Investors

</a>

<a href="#" class="btn-outline">

Become an Investor

</a>

</div>

</div>

</section>

<!-- Featured Investors -->

<section class="section">

<div class="container">

<div class="section-title">

<h2>Featured Investors</h2>

<p>

Meet our trusted investment partners.

</p>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="investor-card">

<div class="investor-img">

<i class="bi bi-person-fill"></i>

</div>

<h4>Rohit Sharma</h4>

<span>Angel Investor</span>

<p>

Invested in 35+ successful startups across fintech and AI.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="investor-card">

<div class="investor-img">

<i class="bi bi-person-fill"></i>

</div>

<h4>Priya Mehta</h4>

<span>Venture Capitalist</span>

<p>

Helping early-stage startups scale through strategic investments.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="investor-card">

<div class="investor-img">

<i class="bi bi-person-fill"></i>

</div>

<h4>Arjun Kapoor</h4>

<span>Startup Mentor</span>

<p>

Focused on SaaS, Healthcare and EdTech startup investments.

</p>

</div>

</div>

</div>

</div>

</section><!-- Investment Categories -->

<section class="section">

<div class="container">

<div class="section-title">

<h2>Investment Categories</h2>

<p>
Find the right type of funding for your startup journey.
</p>

</div>

<div class="row g-4">

<div class="col-md-3">

<div class="investor-card">

<div class="investor-img">
<i class="bi bi-lightbulb-fill"></i>
</div>

<h4>Seed Funding</h4>

<p>Early-stage funding to validate and launch your startup idea.</p>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<div class="investor-img">
<i class="bi bi-cash-stack"></i>
</div>

<h4>Angel Investment</h4>

<p>Experienced investors supporting innovative startups.</p>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<div class="investor-img">
<i class="bi bi-graph-up-arrow"></i>
</div>

<h4>Venture Capital</h4>

<p>Scale your business with institutional investments.</p>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<div class="investor-img">
<i class="bi bi-building"></i>
</div>

<h4>Corporate Funds</h4>

<p>Strategic partnerships with leading organizations.</p>

</div>

</div>

</div>

</div>

</section>

<!-- Funding Process -->

<section class="section">

<div class="container">

<div class="section-title">

<h2>Funding Process</h2>

<p>
A simple process to connect startups with investors.
</p>

</div>

<div class="row text-center g-4">

<div class="col-md-3">

<div class="investor-card">

<h1 style="color:#8B5CF6;">1</h1>

<h4>Submit Idea</h4>

<p>Register your startup and submit your business idea.</p>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<h1 style="color:#8B5CF6;">2</h1>

<h4>Review</h4>

<p>Our experts review your startup application.</p>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<h1 style="color:#8B5CF6;">3</h1>

<h4>Investor Meet</h4>

<p>Pitch your startup to our trusted investors.</p>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<h1 style="color:#8B5CF6;">4</h1>

<h4>Get Funded</h4>

<p>Receive investment and accelerate your growth.</p>

</div>

</div>

</div>

</div>

</section>

<!-- Statistics -->

<section class="section">

<div class="container">

<div class="row text-center g-4">

<div class="col-md-3">

<div class="investor-card">

<h1 style="color:#8B5CF6;">500+</h1>

<h5>Investors</h5>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<h1 style="color:#8B5CF6;">1200+</h1>

<h5>Startups</h5>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<h1 style="color:#8B5CF6;">₹50Cr+</h1>

<h5>Funding Raised</h5>

</div>

</div>

<div class="col-md-3">

<div class="investor-card">

<h1 style="color:#8B5CF6;">95%</h1>

<h5>Success Rate</h5>

</div>

</div>

</div>

</div>

</section>

<!-- CTA -->

<section class="section">

<div class="container">

<div class="investor-card text-center">

<h2>Become a JAR Nexus Investor</h2>

<p class="mt-3">

Support innovative startups, discover emerging talent, and invest in the next generation of entrepreneurs.

</p>

<a href="contact.php" class="btn-purple mt-3">

Join as Investor

</a>

</div>

</div>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>