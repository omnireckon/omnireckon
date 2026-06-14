<?php
session_start();

$username = "Guest";

if(isset($_SESSION['user'])){
    $username = $_SESSION['user'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>


<meta charset="UTF-8">

<title>Dashboard</title>

<meta name="viewport"
content="width=device-width, initial-scale=1">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>
section{
    scroll-margin-top:50px;
}
body{
margin:0;
padding-top:75px;
color:white;
}

video{
position:fixed;
right:0;
bottom:0;
min-width:100%;
min-height:100%;
object-fit:cover;
z-index:-2;
}

.overlay{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,.60);
z-index:-1;
}

.card{
background:rgba(255,255,255,.08);
backdrop-filter:blur(10px);
border:none;
color:white;
border-radius:15px;
}

.navbar{
background:rgba(0,0,0,.85);
backdrop-filter:blur(8px);
}

.form-control{
background:rgba(255,255,255,.10);
border:none;
color:white;
}

.form-control:focus{
background:rgba(255,255,255,.15);
color:white;
box-shadow:none;
}

.form-control::placeholder{
color:#ddd;
}


.nav-link{
    font-weight:500;
    transition:0.3s;
}

.nav-link:hover{
    color:#0dcaf0 !important;
}

.navbar-brand{
    letter-spacing:1px;
}

.user-icon{
    width:35px;
    height:35px;
    border-radius:50%;
}
html{
    scroll-behavior:smooth;
}
@media (max-width:991px){

    .navbar .container{
        display:flex;
        align-items:center;
    }

    .navbar-toggler{
        margin-left:auto;
    }

}
.dropdown-menu{
    background:#1a1a1a;
    border:1px solid rgba(255,255,255,.1);
}

.dropdown-item{
    color:white;
}

.dropdown-item:hover{
    background:#0d6efd;
    color:white;
}
.success-alert{
    position: fixed;
    top: 20px;
    left: 20px;
    width: 400px;
    hight: 5px;      /* Increase box length */
    z-index: 9999;
    border-radius: 15px;
}


.welcome-container{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:15px;
}

.typing-title{
    overflow:hidden;
    white-space:nowrap;

    font-size:clamp(1.3rem, 5vw, 3rem);
    font-weight:800;
    letter-spacing:1px;

    color:#fff;
    border-right:3px solid #fff;

    width:22ch;
    max-width:100%;

    animation:
        typing 5s steps(22,end) infinite,
        cursorBlink .8s infinite,
        whiteGlow 3s ease-in-out infinite;
}

@keyframes typing{
    0%{
        width:0;
    }
    45%{
        width:22ch;
    }
    75%{
        width:22ch;
    }
    100%{
        width:0;
    }
}

@keyframes cursorBlink{
    50%{
        border-color:transparent;
    }
}

@keyframes whiteGlow{
    0%,100%{
        text-shadow:
            0 0 5px rgba(255,255,255,.5),
            0 0 10px rgba(255,255,255,.3);
    }

    50%{
        text-shadow:
            0 0 10px rgba(255,255,255,.8),
            0 0 20px rgba(255,255,255,.5);
    }
}

/* Mobile */

@media (max-width:576px){
    .typing-title{
        width:50ch;
        font: size 5rem;
    }
    
@keyframes typing{
    0%{
        width:0;
    }
    45%{
        width:22ch;
    }
    75%{
        width:25ch;
    }
    100%{
        width:0;
    }
}
}
/* feature */
.feature-heading{
    color:#fff;
    letter-spacing:4px;
    text-shadow:
    0 0 10px rgba(255,255,255,.7),
    0 0 20px rgba(255,255,255,.4);
}

.feature-box{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.15);
    border-radius:20px;
    padding:35px 25px;
    text-align:center;
    backdrop-filter:blur(10px);
    transition:.4s;
}

.feature-box:hover{
    transform:translateY(-10px);
    box-shadow:
    0 0 20px rgba(255,255,255,.25),
    0 0 40px rgba(255,255,255,.10);
}

.feature-icon{
    width:90px;
    height:90px;
    margin:auto;
    margin-bottom:20px;
    border-radius:50%;
    border:2px solid rgba(255,255,255,.5);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:38px;
    color:white;
    box-shadow:0 0 20px rgba(255,255,255,.3);
}

.feature-box h4{
    color:#fff;
    font-weight:700;
    margin-bottom:15px;
}

.feature-box p{
    color:#d8d8d8;
    margin-bottom:0;
}



/* how it works */

.how-title{
    color:#fff;
    letter-spacing:4px;
    text-shadow:
    0 0 10px rgba(255,255,255,.7),
    0 0 20px rgba(255,255,255,.4);
}

.timeline{
    max-width:900px;
    margin:auto;
    position:relative;
}

.timeline-item{
    display:grid;
    grid-template-columns:100px 80px 1fr;
    align-items:center;
    gap:20px;
    margin-bottom:35px;
    position:relative;
}

.timeline-number{
    width:60px;
    height:60px;
    border-radius:50%;
    border:2px solid #fff;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:bold;
    font-size:24px;
    color:#fff;
    background:rgba(255,255,255,.08);
    margin:auto;
    position:relative;
    z-index:2;
    box-shadow:0 0 15px rgba(255,255,255,.4);
}
.timeline-number::after{
    content:'';
    position:absolute;
    top:60px;
    left:50%;
    transform:translateX(-50%);
    width:2px;
    height:55px;
    background:rgba(255,255,255,.4);
}

.timeline-item:last-child .timeline-number::after{
    display:none;
}
.timeline-icon{
    width:100px;
    height:100px;

    border:2px solid rgba(255,255,255,.5);
    border-radius:18px;

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:50px;   /* icon size */

    color:#fff;

    background:rgba(255,255,255,.03);

    backdrop-filter:blur(10px);

    box-shadow:
    0 0 15px rgba(255,255,255,.25),
    inset 0 0 10px rgba(255,255,255,.08);

    transition:.4s;
}
.timeline-icon i{
    font-size:50px;
}

.timeline-item:hover .timeline-icon{
    transform:scale(1.12);
    box-shadow:
    0 0 25px rgba(255,255,255,.5),
    0 0 50px rgba(255,255,255,.2);
}
.about-label{
    color:white;
    letter-spacing:4px;
    font-size:18px;
}

.about-main-title{
    font-size:clamp(3rem,8vw,6rem);
    font-weight:900;
    color:white;
    letter-spacing:4px;
    text-shadow:0 0 15px rgba(255,255,255,.4);
}

.about-subtitle{
    color:#ddd;
    letter-spacing:2px;
}

.about-text{
    color:#eee;
    line-height:2;
    font-size:18px;
}

.process-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
}

.process-item{
    text-align:center;
    flex:1;
    min-width:100px;
}

.process-item i{
    width:90px;
    height:90px;
    border:2px solid rgba(255,255,255,.4);
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto;
    font-size:42px;
    color:white;
    box-shadow:0 0 15px rgba(255,255,255,.25);
}

.process-item span{
    display:block;
    margin-top:15px;
    color:white;
    font-weight:700;
    font-size:14px;
}

.about-divider{
    border-color:rgba(255,255,255,.25);
    margin:50px 0;
}

.info-block{
    color:white;
}

.info-block i{
    font-size:55px;
    margin-bottom:20px;
}

.info-block h4{
    font-weight:700;
    margin-bottom:15px;
}
</style>

</head>

<body>

<!-- VIDEO -->

<video autoplay muted loop>
<source src="../images/effect.mp4"
type="video/mp4">
</video>

<div class="overlay"></div>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

<div class="container">


<a class="navbar-brand fw-bold"
href="#home">

⚙MNIRECKON

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto align-items-lg-center">

    <li class="nav-item">
        <a class="nav-link" href="#home">
            <i class="bi bi-house-door me-1"></i> Home
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#features">
            <i class="bi bi-grid me-1"></i> Features
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#howworks">
            <i class="bi bi-gear me-1"></i> How it Works
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#about">
            <i class="bi bi-info-circle me-1"></i> About
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#footer-contact">
            <i class="bi bi-envelope me-1"></i> Contact
        </a>
    </li>

    <?php if(isset($_SESSION['user'])){ ?>

<li class="nav-item ms-lg-2">
    <a class="nav-link text-danger" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</li>

<?php } else { ?>

<li class="nav-item ms-lg-2">
    <a class="nav-link" href="login.html">
        <i class="bi bi-box-arrow-in-right"></i> Login
    </a>
</li>

<?php } ?>


<a class="nav-link  d-flex align-items-center"
   href="#"
  >

    <span class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center"
          style="width:35px;height:35px;">
        <i class="bi bi-person-fill text-white"></i>
    </span>

    <span class="ms-2 fw-semibold">
        <?php echo htmlspecialchars($username); ?>
    </span>

</a>



</ul>

</div>

</div>

</nav>

<!-- HOME -->

<section
id="home"
class="container py-5">






<?php if(isset($_GET['msg']) && $_GET['msg']=="login_success"){ ?>

    <div class="alert alert-success alert-dismissible fade show shadow success-alert" role="alert">

<div class="d-flex align-items-center">
    <span style="font-size:32px;margin-right:12px;">✅</span>

    <div>
        <h5 class="mb-1">
            Welcome Back, <?php echo htmlspecialchars($username); ?>!
        </h5>

        <small>
            Login successful. You are now connected to your OmniReckon dashboard.
        </small>
    </div>
</div>

<button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>

<?php } ?>
<br>

<div class="welcome-container">
    <h1 class="typing-title">
        Welcome to OmniReckon
    </h1>
</div>
<div>
    <p class="lead mt-3">

       <b> Engineering Safer Roads Through Intelligent Accident Detection :</b>

        CrashVault is a real-time accident detection and event recording
         system designed to capture impact, tilt, vibration, and time-stamped
          evidence for vehicle safety, fleet monitoring, and insurance verification.    </p>
        </div>


</section>

<!-- FEATURES -->
<!-- FEATURES -->

<section id="features" class="container py-5">

<div class="text-center mb-5">

    <i class=" fs-1 text-light"></i>

    <h1 class="display-3 fw-bold feature-heading">
        FEATURES
    </h1>

    <p class="text-light">
        Engineering Intelligence for Tomorrow's Challenges
    </p>

</div>

<div class="row g-4">

    <div class="col-md-4">
        <div class="feature-box h-100">
            <div class="feature-icon">
                <i class="bi bi-rocket-takeoff-fill"></i>
            </div>

            <h4>Innovation Driven</h4>

            <p>
                Developing next-generation engineering solutions.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-box h-100">
            <div class="feature-icon">
<i class="fa-solid fa-brain"></i>            </div>

            <h4>Smart Engineering</h4>

            <p>
                Combining technology, data and automation.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-box h-100">
            <div class="feature-icon">
                <i class="bi bi-speedometer2"></i>
            </div>

            <h4>Rapid Development</h4>

            <p>
                Faster concept-to-prototype execution.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-box h-100">
            <div class="feature-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <h4>Safety & Reliability</h4>

            <p>
                Built for real-world performance and durability.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-box h-100">
            <div class="feature-icon">
                <i class="bi bi-boxes"></i>
            </div>

            <h4>Scalable Architecture</h4>

            <p>
                Ready for future growth and integration.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-box h-100">
            <div class="feature-icon">
                <i class="bi bi-building"></i>
            </div>

            <h4>Industry Ready</h4>

            <p>
                Designed for practical commercial deployment.
            </p>
        </div>
    </div>

</div>


</section>

<!-- how it works -->
<section id="howworks" class="container py-5">

<div class="text-center mb-5">

    <i class=" display-5 text-light"></i>

    <h1 class="display-3 fw-bold how-title">
        HOW IT WORKS
    </h1>

    <h4 class="text-light">
        From Vision to Reality
    </h4>

    <p class="text-light">
        Engineering Intelligent Solutions Through Research, Design, and Innovation.
    </p>

</div>

<div class="timeline">

    <div class="timeline-item">
        <div class="timeline-icon">
<i class="bi bi-search-heart"></i>
        </div>

        <div class="timeline-number">01</div>

        <div class="timeline-content">
            <h4>Identify</h4>
            <p>
                Understanding real-world engineering challenges and opportunities.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-icon">
<i class="bi bi-lightbulb-fill"></i>
        </div>

        <div class="timeline-number">02</div>

        <div class="timeline-content">
            <h4>Innovate</h4>
            <p>
                Developing intelligent and practical solutions.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-icon">
            <i class="bi bi-gear-wide-connected"></i>
        </div>

        <div class="timeline-number">03</div>

        <div class="timeline-content">
            <h4>Engineer</h4>
            <p>
                Designing robust systems and architectures.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-icon">
<i class="bi bi-box-seam-fill"></i>
        </div>

        <div class="timeline-number">04</div>

        <div class="timeline-content">
            <h4>Prototype</h4>
            <p>
                Transforming concepts into functional products.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-icon">
            <i class="bi bi-shield-check"></i>
        </div>

        <div class="timeline-number">05</div>

        <div class="timeline-content">
            <h4>Validate</h4>
            <p>
                Testing for safety, reliability and performance.
            </p>
        </div>
    </div>

    <div class="timeline-item">
        <div class="timeline-icon">
            <i class="bi bi-rocket-takeoff"></i>
        </div>

        <div class="timeline-number">06</div>

        <div class="timeline-content">
            <h4>Deliver</h4>
            <p>
                Deploying scalable, industry-ready solutions.
            </p>
        </div>
    </div>

</div>

</section>


<!-- ABOUT -->
<section id="about" class="container py-5">

<div class="text-center mb-5">

    <small class="about-label">ABOUT</small>

    <h1 class="about-main-title">
        OMNIRECKON
    </h1>

    <h4 class="about-subtitle">
        ENGINEERING INTELLIGENCE FOR TOMORROW'S CHALLENGES
    </h4>

</div>

<div class="row align-items-center mb-5">

    <div class="col-lg-5">

        <div class="about-text">

            <p>
                OmniReckon is an engineering and technology innovation company
                dedicated to transforming ambitious ideas into practical,
                industry-ready solutions.
            </p>

            <p>
                We specialize in research, product development,
                intelligent systems and advanced engineering technologies.
            </p>

            <p>
                From concept design and prototyping to testing and deployment,
                our mission is to create innovative, reliable and scalable solutions.
            </p>

        </div>

    </div>

    <div class="col-lg-7">

        <div class="process-row">

            <div class="process-item">
                <i class="bi bi-search"></i>
                <span>RESEARCH</span>
            </div>

            <div class="process-item">
                <i class="bi bi-lightbulb"></i>
                <span>INNOVATION</span>
            </div>

            <div class="process-item">
                <i class="bi bi-gear"></i>
                <span>ENGINEERING</span>
            </div>

            <div class="process-item">
                <i class="bi bi-box-seam"></i>
                <span>DEVELOPMENT</span>
            </div>

            <div class="process-item">
                <i class="bi bi-rocket-takeoff"></i>
                <span>DEPLOYMENT</span>
            </div>

        </div>

    </div>

</div>

<hr class="about-divider">

<div class="row text-center gy-4">

    <div class="col-md-4">
        <div class="info-block">
            <i class="bi bi-bullseye"></i>
            <h4>OUR MISSION</h4>
            <p>
                Develop intelligent engineering solutions that improve safety,
                efficiency and technological advancement.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-block">
            <i class="bi bi-eye"></i>
            <h4>OUR VISION</h4>
            <p>
                Transform bold ideas into impactful technologies.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-block">
            <i class="bi bi-gem"></i>
            <h4>OUR VALUES</h4>
            <ul class="list-unstyled">
                <li>Innovation First</li>
                <li>Engineering Excellence</li>
                <li>Integrity & Reliability</li>
                <li>Continuous Improvement</li>
            </ul>
        </div>
    </div>

</div>

</section>
<!-- HELP US -->

<section
class="container py-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card p-4">

<h4 class="mb-4">

Contact

</h4>

<?php

if(isset($_GET['msg'])){

if($_GET['msg']=="sent"){

echo '

<div class="alert alert-success alert-dismissible fade show"
role="alert">

Message sent successfully ✅

<button
type="button"
class="btn-close"
data-bs-dismiss="alert">

</button>

</div>

';

}

if($_GET['msg']=="error"){

echo '

<div class="alert alert-danger alert-dismissible fade show"
role="alert">

Message not sent ❌

<button
type="button"
class="btn-close"
data-bs-dismiss="alert">

</button>

</div>

';

}

}

?>

<form
action="contact.php"
method="POST">

<input
name="name"
class="form-control mb-3"
placeholder="Name"
required>

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<textarea
name="message"
class="form-control mb-3"
rows="5"
placeholder="Message"
required></textarea>

<button
class="btn btn-light w-100">

Send

</button>

</form>

</div>

</div>

</div>

</section>
<footer
id="footer-contact"
class="bg-dark text-white mt-5 border-top border-secondary">

<div class="container py-4">

<div class="row align-items-center text-center text-md-start">

<!-- LEFT -->

<div class="col-md-4 mb-3 mb-md-0">

<h5 class="fw-bold mb-2">

⚙MNIRECKON

</h5>

<p class="mb-0">

 Tamil Nadu-626001, India

</p>

<p class="mb-0">

omnireckon@gmail.com

</p>

</div>

<!-- CENTER -->

<div class="col-md-4 mb-3 mb-md-0">

<h6 class="fw-semibold">

Quick Links

</h6>

<a
href="#home"
class="text-white text-decoration-none me-3">

Home

</a>

<a
href="#features"
class="text-white text-decoration-none me-3">

Features

</a>

<a
href="#about"
class="text-white text-decoration-none">

About

</a>

</div>

<!-- RIGHT -->
<div class="col-md-4">

<h6 class="fw-semibold mb-3">

Follow Us

</h6>

<a
href="https://www.linkedin.com/in/omnireckon"
target="_blank"
class="text-white text-decoration-none me-4">

<i class="bi bi-linkedin fs-5 me-1"></i>



</a>

<a
href="https://www.youtube.com/@OMNIRECKON"
target="_blank"
class="text-white text-decoration-none me-4">

<i class="bi bi-youtube fs-5 me-1"></i>



</a>

<a
href="https://x.com/your-profile"
target="_blank"
class="text-white text-decoration-none">

<i class="bi bi-twitter-x fs-5 me-1"></i>



</a>

</div>
</div>
<!-- COPYRIGHT -->
<hr class="border-secondary my-4">

<div class="text-center text-secondary small">
    © 2026 OmniReckon | Designed & Developed by OmniReckon Team
</div>

</footer>
<script>
setTimeout(function(){
    let alert = document.querySelector('.success-alert');
    if(alert){
        alert.classList.remove('show');
        alert.style.display='none';
    }
},3000);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>