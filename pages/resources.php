<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources | JAR Nexus</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<style>
body{
    background:#0B1020;
    font-family:'Poppins',sans-serif;
    color:white;
    overflow-x:hidden;
}

/* Hero Section */

.hero{
    padding:100px 0;
}

.badge-custom{
    background:rgba(124,58,237,.20);
    border:1px solid #7C3AED;
    color:#C084FC;
    border-radius:30px;
    padding:10px 22px;
    display:inline-block;
    margin-bottom:20px;
}

.hero h1{
    font-size:58px;
    font-weight:700;
    line-height:1.2;
}

.hero h1 span{
    color:#8B5CF6;
}

.hero p{
    color:#BFC7DA;
    font-size:18px;
    margin-top:20px;
    line-height:1.8;
}

.btn-purple{
    background:linear-gradient(135deg,#7C3AED,#4F46E5);
    color:white;
    border:none;
    padding:13px 30px;
    border-radius:12px;
    font-weight:500;
    transition:.3s;
}

.btn-purple:hover{
    color:white;
    transform:translateY(-3px);
}

.btn-outline-custom{
    border:1px solid #7C3AED;
    color:white;
    padding:13px 30px;
    border-radius:12px;
    margin-left:12px;
    transition:.3s;
}

.btn-outline-custom:hover{
    background:#7C3AED;
    color:white;
}

.resource-card{
    background:#161B2E;
    border:1px solid rgba(255,255,255,.08);
    border-radius:20px;
    padding:25px;
    margin-bottom:20px;
    transition:.3s;
}

.resource-card:hover{
    transform:translateY(-6px);
    border-color:#7C3AED;
    box-shadow:0 15px 30px rgba(124,58,237,.25);
}

.resource-card h5{
    color:white;
    margin-bottom:10px;
}

.resource-card p{
    color:#BFC7DA;
    margin:0;
}

/* Browse Categories */

.category-card{
    background:#161B2E;
    border:1px solid rgba(255,255,255,.08);
    border-radius:20px;
    padding:30px;
    text-align:center;
    transition:.4s;
    cursor:pointer;
}

.category-card:hover{
    transform:translateY(-8px);
    border-color:#7C3AED;
    box-shadow:0 20px 35px rgba(124,58,237,.25);
}

.category-card i{
    font-size:38px;
    color:#8B5CF6;
    margin-bottom:18px;
}

.category-card h5{
    margin:0;
    color:white;
}

/* Featured Resources */

.feature-card{
    background:linear-gradient(145deg,#161B2E,#1E2746);
    border:1px solid rgba(255,255,255,.08);
    border-radius:24px;
    padding:35px;
    height:100%;
    transition:.4s;
    position:relative;
    overflow:hidden;
}

.feature-card::before{
    content:'';
    position:absolute;
    width:140px;
    height:140px;
    background:rgba(124,58,237,.15);
    border-radius:50%;
    top:-50px;
    right:-50px;
}

.feature-card:hover{
    transform:translateY(-10px);
    border-color:#7C3AED;
    box-shadow:0 20px 40px rgba(124,58,237,.30);
}

.icon-circle{
    width:70px;
    height:70px;
    border-radius:18px;
    background:linear-gradient(135deg,#7C3AED,#4F46E5);
    display:flex;
    justify-content:center;
    align-items:center;
    margin-bottom:25px;
}

.icon-circle i{
    color:white;
    font-size:30px;
}

.feature-card h3{
    font-size:26px;
    margin-bottom:15px;
    font-weight:600;
}

.feature-card p{
    color:#BFC7DA;
    line-height:1.8;
}

.resource-count{
    display:inline-block;
    margin-top:20px;
    background:#272F4A;
    color:#C084FC;
    padding:8px 18px;
    border-radius:30px;
    font-size:14px;
}

.explore-btn{
    display:inline-block;
    margin-top:25px;
    color:#A78BFA;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.explore-btn:hover{
    color:white;
    transform:translateX(8px);
}

/* Section Headings */

section h2{
    font-size:42px;
    font-weight:700;
    margin-bottom:15px;
}

section p{
    color:#BFC7DA;
}

/* Responsive */

@media(max-width:992px){

.hero{
    padding:70px 0;
}

.hero h1{
    font-size:42px;
}

.btn-outline-custom{
    margin-left:0;
    margin-top:15px;
}

section h2{
    font-size:34px;
}

}

@media(max-width:576px){

.hero h1{
    font-size:34px;
}

.hero p{
    font-size:16px;
}

section h2{
    font-size:28px;
}

}
</style>
<div class="container hero">

    <div class="row align-items-center">

        <!-- Left -->
        <div class="col-lg-6">

            <div class="badge-custom">
                📚 Startup Learning Hub
            </div>

            <h1>
                Resources to <span>Grow</span><br>
                Your Startup
            </h1>

            <p>
                Explore startup guides, templates, funding resources,
                legal documents and practical tools curated for founders.
            </p>

            <div class="mt-4">
                <button class="btn btn-purple">
                    Explore Resources
                </button>

                <button class="btn btn-outline-custom">
                    Watch Tutorials
                </button>
            </div>

        </div>

        <!-- Right -->
        <div class="col-lg-6">

            <div class="resource-card">
                <h5>📄 Business Plan Template</h5>
                <p>Download ready-to-use startup business plans.</p>
            </div>

            <div class="resource-card">
                <h5>💰 Funding Guide</h5>
                <p>Learn how to raise funds from investors.</p>
            </div>

            <div class="resource-card">
                <h5>🎥 Startup Video Tutorials</h5>
                <p>Watch practical startup learning videos.</p>
            </div>

        </div>

    </div>

</div>
<!-- Featured Resources -->

<section class="container py-5">

    <div class="text-center mb-5">
        <span class="badge bg-primary px-3 py-2 rounded-pill mb-3">
            FEATURED
        </span>

        <h2 class="fw-bold display-5">
            Featured Resources
        </h2>

        <p class="text-secondary">
            Everything you need to launch, scale and grow your startup.
        </p>
    </div>

    <div class="row g-4">

        <!-- Card 1 -->
        <div class="col-lg-4">

            <div class="feature-card">

                <div class="feature-icon">
                    <i class="bi bi-briefcase-fill"></i>
                </div>

                <h4>Business Planning</h4>

                <p>
                    Business model canvas, startup roadmap,
                    strategy templates and execution guides.
                </p>

                <div class="d-flex justify-content-between align-items-center mt-4">

                    <span class="resource-count">
                        12 Resources
                    </span>

                    <a href="#" class="arrow-btn">
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

        <!-- Card 2 -->

        <div class="col-lg-4">

            <div class="feature-card">

                <div class="feature-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <h4>Funding Guide</h4>

                <p>
                    Learn fundraising, investor outreach,
                    valuation and pitching strategies.
                </p>

                <div class="d-flex justify-content-between align-items-center mt-4">

                    <span class="resource-count">
                        18 Resources
                    </span>

                    <a href="#" class="arrow-btn">
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

        <!-- Card 3 -->

        <div class="col-lg-4">

            <div class="feature-card">

                <div class="feature-icon">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>

                <h4>Marketing Toolkit</h4>

                <p>
                    Branding, SEO, social media,
                    customer acquisition and growth hacks.
                </p>

                <div class="d-flex justify-content-between align-items-center mt-4">

                    <span class="resource-count">
                        20 Resources
                    </span>

                    <a href="#" class="arrow-btn">
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>
</section>
<!-- Popular Templates -->

<section class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Popular Templates</h2>
        <p class="text-secondary">
            Download ready-to-use templates for your startup journey.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                </div>

                <h4>Business Plan</h4>

                <p>Create a professional business plan using our template.</p>

                <span class="resource-count">PDF • 2.4 MB</span>

                <br>

                <a href="#" class="explore-btn">
                    Download →
                </a>

            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="bi bi-easel-fill"></i>
                </div>

                <h4>Pitch Deck</h4>

                <p>Investor-ready presentation template for startup founders.</p>

                <span class="resource-count">PPT • 4.1 MB</span>

                <br>

                <a href="#" class="explore-btn">
                    Download →
                </a>

            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="bi bi-table"></i>
                </div>

                <h4>Financial Sheet</h4>

                <p>Track revenue, expenses and startup growth efficiently.</p>

                <span class="resource-count">Excel • 1.8 MB</span>

                <br>

                <a href="#" class="explore-btn">
                    Download →
                </a>

            </div>
        </div>

    </div>

</section>
<!-- Video Learning -->

<section class="container py-5">
<a href="coming.php" class="btn btn-primary">
    Watch Videos
</a>
    <div class="text-center mb-5">
        <h2 class="fw-bold">Video Learning</h2>
        <p class="text-secondary">
            Learn from expert-led startup tutorials and masterclasses.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="bi bi-play-circle-fill"></i>
                </div>

                <h4>Startup Basics</h4>

                <p>Understand the fundamentals of launching a successful startup.</p>

                <a href="#" class="explore-btn">Watch Now →</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="bi bi-camera-video-fill"></i>
                </div>

                <h4>Pitch Like a Pro</h4>

                <p>Learn how to confidently present your startup to investors.</p>

                <a href="#" class="explore-btn">Watch Now →</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="icon-circle">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <h4>Scaling Your Business</h4>

                <p>Discover practical strategies to grow and scale your startup.</p>

                <a href="#" class="explore-btn">Watch Now →</a>
            </div>
        </div>

    </div>

</section>
<!-- Newsletter -->

<section class="container py-5">

    <div class="feature-card text-center">

        <h2 class="fw-bold mb-3">
            Stay Updated 🚀
        </h2>

        <p class="text-secondary mb-4">
            Subscribe to receive startup resources, funding opportunities,
            and the latest incubator updates.
        </p>

        <div class="row justify-content-center">

            <div class="col-md-6">
                <input type="email"
                       class="form-control form-control-lg"
                       placeholder="Enter your email">
            </div>

            <div class="col-md-2 mt-3 mt-md-0">
                <button class="btn btn-purple w-100 btn-lg">
                    Subscribe
                </button>
            </div>

        </div>

    </div>

</section>
</body>
</html>