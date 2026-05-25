<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GlobeTrek Sri Lanka</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Animations -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#0b1220;
    color:#e5e7eb;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 60px;
    background:rgba(10,15,25,0.75);
    backdrop-filter:blur(14px);
    border-bottom:1px solid rgba(255,255,255,0.05);

    position:sticky;
    top:0;
    z-index:9999;
}

.logo{
    font-weight:600;
    color:#7dd3fc;
    font-size:18px;
}

.navbar a{
    color:#cbd5e1;
    margin-left:22px;
    text-decoration:none;
    font-size:13px;
}

.navbar a:hover{
    color:#7dd3fc;
}

/* HERO */
.hero{
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    position:relative;
    background:url('https://images.unsplash.com/photo-1501785888041-af3ef285b470') center/cover no-repeat;
}

.hero::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.55);
}

.hero-content{
    position:relative;
    z-index:2;
    max-width:700px;
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:8px 14px;
    background:rgba(125,211,252,0.1);
    border:1px solid rgba(125,211,252,0.3);
    border-radius:999px;
    font-size:12px;
    color:#7dd3fc;
    margin-bottom:15px;
}

.hero h1{
    font-size:56px;
    font-weight:600;
}

.hero p{
    margin-top:14px;
    color:#cbd5e1;
}

.btn{
    margin-top:28px;
    display:inline-block;
    padding:14px 32px;
    background: linear-gradient(135deg, #0c0839, #296581);
    color:#fff !important;
    border-radius:999px;
    font-weight:600;
    text-decoration:none;
    box-shadow:0 10px 25px rgba(56,189,248,0.25);
    transition:0.3s;
}

/* glow effect */
.btn::before{
    content:"";
    position:absolute;
    width:120px;
    height:120px;
    left:50%;
    top:50%;
    transform:translate(-50%, -50%);
    background:radial-gradient(circle, rgba(125,211,252,0.45), transparent 70%);
    border-radius:50%;
    opacity:0;
    transition:0.35s ease;
    filter:blur(10px);
    pointer-events:none;
}

.btn:hover::before{
    opacity:1;
    width:200px;
    height:200px;
}

/* small hover lift fallback */
.btn:hover{
    transform:translateY(-3px);
}

/* SECTIONS */
.section{
    padding:90px 20px;
    max-width:1200px;
    margin:auto;
    text-align:center;
}

.section h2{
    font-size:30px;
    margin-bottom:40px;
    letter-spacing:0.5px;
}

/* ========================= */
/* 🌍 DESTINATION UPGRADE + POLISH */
/* ========================= */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

/* CARD */
.card{
    background:#111827;
    border-radius:16px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.06);
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
    transition:0.4s ease;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 25px 60px rgba(0,0,0,0.4);
}

/* IMAGE FIX */
.card img{
    width:100%;
    height:180px;
    object-fit:cover;
    transition:0.5s ease;
}

.card:hover img{
    transform:scale(1.08);
}

/* TAG */
.card .tag{
    position:absolute;
    top:12px;
    left:12px;
    background:rgba(0,0,0,0.6);
    color:#7dd3fc;
    font-size:11px;
    padding:5px 10px;
    border-radius:999px;
    backdrop-filter:blur(8px);
}

/* CONTENT */
.card-content{
    padding:15px;
    text-align:left;
}

.card h3{
    font-size:16px;
    margin-bottom:6px;
    display:flex;
    align-items:center;
    gap:8px;
    color:#f1f5f9;
}

.card p{
    font-size:13px;
    color:#94a3b8;
    line-height:1.4;
}

/* ICON STYLE IMPROVEMENT */
.card h3 i{
    color:#7dd3fc;
}

/* ABOUT */
.about{
    display:flex;
    gap:40px;
    align-items:center;
    justify-content:center;
    flex-wrap:wrap;
    max-width:1100px;
    margin:auto;
}

.about-slider{
    width:420px;
    height:320px;
    position:relative;
    border-radius:22px;
    overflow:hidden;

    /* soft floating look */
    box-shadow:0 25px 60px rgba(0,0,0,0.6);
}

/* ALL IMAGES STACKED */
.about-slider img{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:cover;

    opacity:0;
    transform:scale(1.08);

    animation:fadeZoom 12s infinite;
}

/* delay each image */
.about-slider .s1{ animation-delay:0s; }
.about-slider .s2{ animation-delay:4s; }
.about-slider .s3{ animation-delay:8s; }

/* 🔥 MAIN FADE + ZOOM EFFECT */
@keyframes fadeZoom{
    0%   { opacity:0; transform:scale(1.08); }
    10%  { opacity:1; transform:scale(1.03); }
    35%  { opacity:1; transform:scale(1.00); }
    50%  { opacity:0; transform:scale(1.08); }
    100% { opacity:0; }
}

/* =========================
   PREMIUM IMAGE BOX STYLE
========================= */


/* =========================
   IMAGE BOX + SLIDER FADE
========================= */

.about-img-box{
    width:420px;
    height:420px; 
    position:relative;
    border-radius:24px;
    overflow:hidden;

    background:#0b1220;
    box-shadow:0 25px 70px rgba(0,0,0,0.6);
}

/* slider container */
.slider{
    width:100%;
    height:100%;
    position:relative;
}

/* images stacked */
.slider img{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:cover;

    opacity:0;
    transition:opacity 1s ease, transform 1s ease;

    animation:fadeSlide 12s infinite;
}

/* delays */
.slider .s1{ animation-delay:0s; }
.slider .s2{ animation-delay:4s; }
.slider .s3{ animation-delay:8s; }

/* smooth fade effect */
@keyframes fadeSlide{
    0%   { opacity:0; transform:scale(1.08); }
    10%  { opacity:1; transform:scale(1.02); }
    33%  { opacity:1; transform:scale(1); }
    50%  { opacity:0; transform:scale(1.08); }
    100% { opacity:0; }
}

/* hover effect on box */
.about-img-box:hover{
    transform:translateY(-8px) scale(1.02);
    box-shadow:0 35px 90px rgba(125,211,252,0.25);
    transition:0.4s ease;
}
.about-text{
    max-width:520px;
    text-align:left;
}

.about-text p{
    color:#94a3b8;
    line-height:1.6;
}

/* ICON SPACING FIX */
.about-text i{
    color:#7dd3fc;
    margin-right:6px;
}

/* TESTIMONIAL */
.testimonial{
    background:#111827;
    border-radius:16px;
    padding:22px;
    transition:0.3s;
    border:1px solid rgba(255,255,255,0.05);
}

.testimonial:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.3);
}

.testimonial i{
    font-size:26px;
    color:#7dd3fc;
    margin-bottom:10px;
}

.testimonial h3{
    margin-bottom:6px;
}

.testimonial p{
    font-size:13px;
    color:#94a3b8;
}

/* FOOTER */
footer{
    background:#0f172a;
    padding:50px 20px;
    color:#94a3b8;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:30px;
    max-width:1100px;
    margin:auto;
}

footer h3{
    color:#fff;
    margin-bottom:10px;
}

footer a{
    display:block;
    color:#94a3b8;
    text-decoration:none;
    font-size:13px;
    margin:5px 0;
}

.footer-bottom{
    text-align:center;
    margin-top:30px;
    border-top:1px solid rgba(255,255,255,0.05);
    padding-top:15px;
    font-size:12px;
}

.social-icons{
    margin-top:12px;
    display:flex;
    gap:12px;
}

.social-icons a{
    width:36px;
    height:36px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    background:rgba(255,255,255,0.05);
    color:#7dd3fc;
    transition:0.3s ease;
    text-decoration:none;
}

.social-icons a:hover{
    background:#7dd3fc;
    color:#0b1220;
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(125,211,252,0.3);
}
</style>
</head>

<body>

<!-- NAV -->
<div class="navbar">
    <div class="logo"><i class="fa-solid fa-earth-asia"></i> GlobeTrek Sri Lanka</div>
    <div>
        <a href="#dest">Destinations</a>
        <a href="#about">About</a>

        <?php if(!$isLoggedIn): ?>
            <a href="index.php">Login</a>
        <?php else: ?>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <div class="hero-content" data-aos="fade-up">

        <div class="hero-badge" data-aos="fade-up" data-aos-delay="100">
            <i class="fa-solid fa-location-dot"></i>
            Premium Sri Lanka Travel
        </div>

        <h1 data-aos="fade-up" data-aos-delay="200">Explore Sri Lanka</h1>

        <p data-aos="fade-up" data-aos-delay="300">
            Discover beaches, mountains, and cultural wonders with curated travel experiences designed for comfort and adventure.
        </p>

        <a class="btn" href="index.php" data-aos="fade-up" data-aos-delay="400">
            <i class="fa-solid fa-suitcase-rolling"></i> Book Now
        </a>

    </div>
</div>

<!-- DESTINATIONS -->
<div class="section" id="dest">
    <h2 data-aos="fade-up">Featured Destinations</h2>

    <div class="cards">

        <div class="card" data-aos="zoom-in">
            <div style="position:relative;">
                <img src="https://i.imgur.com/vv7qtUK.jpeg">
                <div class="tag">Beach</div>
            </div>
            <div class="card-content">
                <h3><i class="fa-solid fa-umbrella-beach"></i> Mirissa</h3>
                <p>Whale watching, golden beaches & sunset vibes</p>
            </div>
        </div>

        <div class="card" data-aos="zoom-in" data-aos-delay="100">
            <div style="position:relative;">
                <img src="https://i.imgur.com/SRTgHYM.jpeg">
                <div class="tag">Mountain</div>
            </div>
            <div class="card-content">
                <h3><i class="fa-solid fa-mountain"></i> Ella</h3>
                <p>Train rides, misty hills & nature escapes</p>
            </div>
        </div>

        <div class="card" data-aos="zoom-in" data-aos-delay="200">
            <div style="position:relative;">
                <img src="https://i.imgur.com/mhMRoLd.jpeg">
                <div class="tag">Heritage</div>
            </div>
            <div class="card-content">
                <h3><i class="fa-solid fa-landmark"></i> Sigiriya</h3>
                <p>Ancient rock fortress & cultural wonder</p>
            </div>
        </div>

    </div>
</div>

<!-- ABOUT -->
<div class="section" id="about">
    <div class="about">

       <div class="about-img-box" data-aos="fade-right">

            <div class="slider">
                <img src="https://i.imgur.com/CdYG2up.jpeg" class="s1">
                <img src="https://i.imgur.com/KjNakS8.jpeg" class="s2">
                <img src="https://i.imgur.com/tZ92hSP.jpeg" class="s3">
            </div>

       </div>

        <div class="about-text" data-aos="fade-left">
            <h2>Why Travel With Us</h2>

            <p>
                GlobeTrek designs premium Sri Lanka travel experiences focused on comfort, safety, and unforgettable journeys.
            </p>

            <p>
                <i class="fa-solid fa-shield"></i> Trusted Travel Planning <br>
                <i class="fa-solid fa-headset"></i> 24/7 Support <br>
                <i class="fa-solid fa-star"></i> Premium Experiences <br>
                <i class="fa-solid fa-route"></i> Custom Travel Routes <br>
                <i class="fa-solid fa-hotel"></i> Luxury Stay Options
            </p>

            <p>
                From golden beaches in the south to misty mountains in the central highlands, we craft every journey
                to match your travel style. Whether you want adventure, relaxation, or cultural discovery — we handle everything.
            </p>

            <p>
                Our goal is simple: <b>make your Sri Lanka trip smooth, safe, and unforgettable.</b>
            </p>

        </div>

    </div>
</div>

<!-- WHY CHOOSE -->
<div class="section">
    <h2 data-aos="fade-up">Why Choose GlobeTrek</h2>

    <div class="cards">

        <div class="testimonial" data-aos="fade-up">
            <i class="fa-solid fa-map-location-dot"></i>
            <h3>Curated Trips</h3>
            <p>Hand-picked destinations across Sri Lanka</p>
        </div>

        <div class="testimonial" data-aos="fade-up" data-aos-delay="100">
            <i class="fa-solid fa-lock"></i>
            <h3>Safe Travel</h3>
            <p>Verified guides & secure planning</p>
        </div>

        <div class="testimonial" data-aos="fade-up" data-aos-delay="200">
            <i class="fa-solid fa-headset"></i>
            <h3>Support</h3>
            <p>Always available during your journey</p>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer>
    <div class="footer-grid">

        <!-- Brand -->
        <div>
            <h3>GlobeTrek Sri Lanka</h3>
            <p>Premium travel experiences across Sri Lanka. Explore, discover, and travel in style.</p>

            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

        <!-- Quick Links -->
        <div>
            <h3>Quick Links</h3>
            <a href="#dest">Destinations</a>
            <a href="#about">About Us</a>
            <a href="#" class="auth-required">Packages</a>
            <a href="#" class="auth-required">Tours</a>
            <a href="#" class="auth-required">Blog</a>
        </div>

        <!-- Support -->
        <div>
            <h3>Support</h3>
            <a href="#" class="auth-required">Help Center</a>
            <a href="#" class="auth-required">FAQs</a>
            <a href="#" class="auth-required">Booking Guide</a>
            <a href="#" class="auth-required">Cancellation Policy</a>
        </div>

        <!-- Contact -->
        <div>
            <h3>Contact</h3>
            <p>Email: AdminGlobeTrek@gmail.com</p>
            <p>Hotline: +94 77 378 8912</p>
            <p>Colombo, Sri Lanka</p>
        </div>

    </div>

    <div class="footer-bottom">
        © 2026 GlobeTrek Sri Lanka | All Rights Reserved
    </div>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({duration:900, once:true});
</script>

<script>
const btn = document.querySelector('.btn');

btn.addEventListener('mousemove', (e) => {
    const rect = btn.getBoundingClientRect();

    const x = e.clientX - rect.left - rect.width / 2;
    const y = e.clientY - rect.top - rect.height / 2;

    btn.style.transform = `translate(${x * 0.15}px, ${y * 0.15}px) scale(1.05)`;
});

btn.addEventListener('mouseleave', () => {
    btn.style.transform = "translate(0px,0px) scale(1)";
});
</script>

<script>
const isLoggedIn = <?= $isLoggedIn ? 'true' : 'false'; ?>;
</script>

<script>
document.querySelectorAll('.auth-required').forEach(link => {
    link.addEventListener('click', function(e){

        if(!isLoggedIn){
            e.preventDefault();
            showLoginPopup();
        }
    });
});

function showLoginPopup(){
    const popup = document.createElement('div');

    popup.innerHTML = `
        <div style="
            position:fixed;
            top:0; left:0;
            width:100%; height:100%;
            background:rgba(0,0,0,0.7);
            display:flex;
            align-items:center;
            justify-content:center;
            z-index:99999;
        ">
            <div style="
                background:#111827;
                padding:25px;
                border-radius:16px;
                text-align:center;
                width:300px;
                color:#fff;
                box-shadow:0 20px 60px rgba(0,0,0,0.5);
            ">
                <i class="fa-solid fa-lock" style="font-size:30px;color:#7dd3fc;"></i>
                <h3 style="margin:10px 0;">Login Required</h3>
                <p style="font-size:13px;color:#94a3b8;">
                    Please login first to access this feature.
                </p>

                <button onclick="window.location='index.php'" style="
                    margin-top:15px;
                    padding:10px 20px;
                    border:none;
                    border-radius:8px;
                    background:linear-gradient(135deg,#1f0d47,#2563eb);
                    color:#fff;
                    cursor:pointer;
                ">
                    Go to Login
                </button>

                <br><br>

                <button onclick="this.closest('div').parentElement.remove()" style="
                    background:none;
                    border:none;
                    color:#94a3b8;
                    cursor:pointer;
                    font-size:12px;
                ">
                    Close
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(popup);
}
</script>

</body>
</html>