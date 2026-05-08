<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>KOKO </title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #6F4E37;
    --gold: #D4AF37;
}

/* BACKGROUND */
body {
    background: linear-gradient(270deg,#fff,#f8f5f1,#f3ece4);
    background-size: 400% 400%;
    animation: bgMove 12s ease infinite;
    overflow-x: hidden;
}
@keyframes bgMove {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* NAVBAR */
.navbar {
    backdrop-filter: blur(12px);
    background: rgba(255,255,255,0.6);
}

/* NAV LINK ANIMATION */
.navbar a {
    position: relative;
}
.navbar a::after {
    content:"";
    position:absolute;
    bottom:-3px;
    left:0;
    width:0%;
    height:2px;
    background: var(--gold);
    transition:0.3s;
}
.navbar a:hover::after {
    width:100%;
}

/* BRAND */
.navbar-brand {
    font-weight: bold;
    background: linear-gradient(135deg,#6F4E37,#D4AF37);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* HERO */
.hero-title {
    font-family: 'Playfair Display';
    font-size: 3rem;
    text-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.hero-title span {
    background: linear-gradient(90deg,#6F4E37,#D4AF37);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* HERO GLOW */
.hero-glow {
    position:absolute;
    width:500px;
    height:500px;
    background: radial-gradient(circle,rgba(212,175,55,0.2),transparent);
    filter: blur(80px);
    top:50%;
    left:50%;
    transform: translate(-50%,-50%);
}

/* AUTH BUTTON (MATCH YOUR DESIGN) */
.btn-auth {
    position: relative;
    padding: 6px 18px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    transition: 0.4s;
    overflow: hidden;
}

/* LOGIN STYLE (GLASS LOOK) */
.btn-login {
    color: #6F4E37;
    background: rgba(255,255,255,0.6);
    border: 1px solid rgba(111,78,55,0.3);
}

.btn-login:hover {
    color: #fff;
    background: linear-gradient(135deg,#6F4E37,#D4AF37);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* REGISTER STYLE (GOLD) */
.btn-register {
    background: linear-gradient(135deg,#6F4E37,#A68966,#D4AF37);
    color: white;
    border: none;
}

.btn-register:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

/* USER NAME */
.user-name {
    font-weight: 500;
    color: #6F4E37;
}

/* BUTTON */
.btn-coffee {
    background: linear-gradient(135deg,#6F4E37,#A68966,#D4AF37);
    color: white;
    border: none;
    transition: 0.4s;
}
.btn-coffee:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* CARD */
.card-premium {
    position: relative;
    padding: 25px;
    border-radius: 20px;
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(12px);
    transition: 0.4s;
    overflow: hidden;
    animation: floatCard 6s ease-in-out infinite;
}

/* SHINE */
.card-premium::before {
    content:"";
    position:absolute;
    inset:0;
    background: linear-gradient(120deg,transparent,rgba(255,255,255,0.6),transparent);
    opacity:0;
}
.card-premium:hover::before {
    opacity:1;
    animation: shine 1s;
}

@keyframes shine {
    from {transform: translateX(-100%);}
    to {transform: translateX(100%);}
}

.card-premium:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

@keyframes floatCard {
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-5px);}
}

/* ===== FOOTER ===== */
.footer-premium {
    background: linear-gradient(to top,#f3ece4,#ffffff);
    border-top: 1px solid rgba(0,0,0,0.05);
}

/* brand */
.footer-brand {
    font-weight: bold;
    background: linear-gradient(135deg,#6F4E37,#D4AF37);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* title */
.footer-title {
    font-weight: 600;
    margin-bottom: 10px;
}

/* links */
.footer-links a {
    text-decoration: none;
    color: #555;
    display: inline-block;
    margin-bottom: 6px;
    transition: 0.3s;
}

.footer-links a:hover {
    color: var(--primary);
    transform: translateX(5px);
}

/* socials */
.footer-socials a {
    font-size: 20px;
    text-decoration: none;
    transition: 0.3s;
}

.footer-socials a:hover {
    transform: scale(1.2) translateY(-3px);
}

/* bottom */
.footer-bottom {
    font-size: 14px;
    color: #777;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">KOKO</a>

        <div class="ms-auto d-flex align-items-center gap-2">

            @auth
                <span class="user-name">{{ Auth::user()->name }}</span>

                <a href="/dashboard" class="btn btn-outline-dark btn-sm">
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-coffee btn-sm">Logout</button>
                </form>

            @else
                <!-- 🔥 UPGRADED LOGIN -->
                <a href="{{ route('login') }}" class="btn btn-auth btn-login btn-sm">
                    Login
                </a>

                <!-- 🔥 UPGRADED REGISTER -->
                <a href="{{ route('register') }}" class="btn btn-auth btn-register btn-sm">
                    Register
                </a>
            @endauth

        </div>
    </div>
</nav>

<!-- HERO -->
<section class="text-center py-5 position-relative overflow-hidden">

    <div class="hero-glow"></div>

    <div class="container position-relative">
        <h1 class="hero-title fw-bold">
            Inventory Management <br>
            <span>Refined for KOKO</span>
        </h1>

        <p class="text-muted mt-3 mx-auto" style="max-width:600px;">
            Beautifully manage products, suppliers, and orders with a modern system.
        </p>

        <div class="mt-4 d-flex justify-content-center gap-3">
            <a href="/products" class="btn btn-coffee btn-lg">Manage Stock</a>
            <a href="/dashboard" class="btn btn-outline-dark btn-lg">Dashboard</a>
        </div>
    </div>
</section>

<!-- CARDS -->
<div class="container mb-5">
    <div class="row g-4 text-center">

        <div class="col-md-4">
            <div class="card-premium">
                <h6 class="text-muted"> Products</h6>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-premium">
                <h6 class="text-muted"> Categories</h6>
                
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-premium">
                <h6 class="text-muted"> Sales</h6>
              
            </div>
        </div>

    </div>
</div>

<footer class="footer-premium mt-5">

    <div class="container py-5">
        <div class="row text-center text-md-start g-4">

            <!-- BRAND -->
            <div class="col-md-4">
                <h4 class="footer-brand">KOKO</h4>
                <p class="text-muted">
                    Smart inventory management system designed for modern businesses.
                </p>
            </div>

            <!-- LINKS -->
            <div class="col-md-4">
                <h6 class="footer-title">Navigation</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="/products">Products</a></li>
                    <li><a href="/dashboard">Dashboard</a></li>
                </ul>
            </div>

            <!-- SOCIAL -->
            <div class="col-md-4">
                <h6 class="footer-title">Connect</h6>
                <div class="footer-socials d-flex gap-3 justify-content-center justify-content-md-start">
                    <a href="#">Facebook</a>
                    <a href="#">IG</a>
                    <a href="#">X</a>
                </div>
            </div>

        </div>

        <!-- BOTTOM -->
        <div class="footer-bottom text-center mt-4 pt-3">
            © 2026 Artisan IMS • All rights reserved
        </div>
    </div>

</footer>
</body>
</html>