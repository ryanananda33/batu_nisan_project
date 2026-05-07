<?php
session_start();
require_once 'config/database.php';
require_once 'models/Product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);
$stmt = $product->readAll();
$num = $stmt->rowCount();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berkah Alam — Katalog Batu Nisan Premium</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        /* ── TOKENS ─────────────────────────────────────────────── */
        :root {
            --black:   #0a0a0a;
            --off-black: #111111;
            --dark:    #1a1a1a;
            --gold:    #c9a84c;
            --gold-light: #e2c97e;
            --gold-dim: rgba(201,168,76,0.15);
            --white:   #ffffff;
            --off-white: #f7f5f0;
            --grey-100: #f0ede6;
            --grey-400: #888880;
            --grey-600: #555550;
            --serif: 'Cormorant Garamond', Georgia, serif;
            --sans:  'DM Sans', sans-serif;
            --ease: cubic-bezier(.4,0,.2,1);
        }

        /* ── RESET / BASE ────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--sans);
            background: var(--off-white);
            color: var(--dark);
            overflow-x: hidden;
        }
        img { display: block; max-width: 100%; }
        a { text-decoration: none; color: inherit; }

        /* ── NAVBAR ──────────────────────────────────────────────── */
        .site-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            padding: 0 40px;
            height: 68px;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(10,10,10,0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(201,168,76,0.12);
            transition: background .3s var(--ease);
        }
        .nav-brand {
            font-family: var(--serif);
            font-size: 1.45rem;
            font-weight: 600;
            letter-spacing: .04em;
            color: var(--white);
        }
        .nav-brand span { color: var(--gold); }
        .nav-links {
            display: flex; align-items: center; gap: 32px;
            list-style: none;
        }
        .nav-links a {
            font-size: .8rem; font-weight: 400;
            letter-spacing: .12em; text-transform: uppercase;
            color: rgba(255,255,255,.7);
            transition: color .25s;
        }
        .nav-links a:hover { color: var(--gold); }
        .nav-links .nav-cta {
            padding: 8px 22px;
            border: 1px solid var(--gold);
            border-radius: 2px;
            color: var(--gold);
            font-size: .75rem; letter-spacing: .14em; text-transform: uppercase;
            transition: background .25s, color .25s;
        }
        .nav-links .nav-cta:hover {
            background: var(--gold); color: var(--black);
        }
        /* Mobile toggler */
        .nav-toggler {
            display: none; background: none; border: none;
            cursor: pointer; padding: 4px;
        }
        .nav-toggler span {
            display: block; width: 24px; height: 1.5px;
            background: var(--white); margin: 5px 0;
            transition: transform .3s, opacity .3s;
        }

        /* ── HERO ────────────────────────────────────────────────── */
        .hero {
            min-height: 100vh;
            display: grid; place-items: center;
            position: relative;
            overflow: hidden;
            background: var(--black);
        }
        .hero-bg {
            position: absolute; inset: 0;
            background: url('https://images.unsplash.com/photo-1598255959981-2292f72dc6ce?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            opacity: .25;
            transform: scale(1.05);
            animation: heroZoom 18s ease-in-out infinite alternate;
        }
        @keyframes heroZoom {
            from { transform: scale(1.05); }
            to   { transform: scale(1.12); }
        }
        /* Grain overlay */
        .hero-bg::after {
            content: '';
            position: absolute; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            opacity: .5;
        }
        .hero-content {
            position: relative; z-index: 2;
            text-align: center;
            padding: 0 24px;
            animation: fadeUp .9s var(--ease) .2s both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .hero-eyebrow {
            display: inline-block;
            font-size: .7rem; letter-spacing: .25em; text-transform: uppercase;
            color: var(--gold);
            border: 1px solid rgba(201,168,76,.35);
            padding: 6px 18px; border-radius: 2px;
            margin-bottom: 32px;
        }
        .hero-title {
            font-family: var(--serif);
            font-size: clamp(2.6rem, 6vw, 5.2rem);
            font-weight: 300;
            line-height: 1.1;
            color: var(--white);
            margin-bottom: 24px;
        }
        .hero-title em {
            font-style: italic;
            color: var(--gold-light);
        }
        .hero-sub {
            font-size: .95rem; font-weight: 300;
            color: rgba(255,255,255,.55);
            max-width: 560px; margin: 0 auto 48px;
            line-height: 1.8;
        }
        .hero-cta {
            display: inline-flex; align-items: center; gap: 12px;
            background: var(--gold);
            color: var(--black);
            font-size: .75rem; font-weight: 500;
            letter-spacing: .18em; text-transform: uppercase;
            padding: 16px 40px; border-radius: 2px;
            transition: background .25s, transform .25s;
        }
        .hero-cta:hover {
            background: var(--gold-light);
            color: var(--black);
            transform: translateY(-2px);
        }
        .hero-cta i { font-size: .85rem; }
        /* Scroll indicator */
        .scroll-hint {
            position: absolute; bottom: 36px; left: 50%; transform: translateX(-50%);
            z-index: 2; display: flex; flex-direction: column; align-items: center; gap: 8px;
        }
        .scroll-hint span {
            font-size: .62rem; letter-spacing: .2em; text-transform: uppercase;
            color: rgba(255,255,255,.3);
        }
        .scroll-line {
            width: 1px; height: 48px;
            background: linear-gradient(to bottom, rgba(201,168,76,.6), transparent);
            animation: scrollPulse 2s ease-in-out infinite;
        }
        @keyframes scrollPulse {
            0%,100% { opacity: .5; transform: scaleY(1); }
            50%      { opacity: 1; transform: scaleY(.8); }
        }

        /* ── DIVIDER / SECTION LABELS ────────────────────────────── */
        .section-label {
            font-size: .68rem; letter-spacing: .28em; text-transform: uppercase;
            color: var(--gold);
            display: flex; align-items: center; gap: 16px;
        }
        .section-label::after {
            content: ''; flex: 1; max-width: 80px;
            height: 1px; background: var(--gold);
        }

        /* ── CATALOG SECTION ─────────────────────────────────────── */
        #katalog { padding: 120px 0 100px; background: var(--off-white); }

        .catalog-header { margin-bottom: 72px; }
        .catalog-title {
            font-family: var(--serif);
            font-size: clamp(2rem, 4vw, 3.4rem);
            font-weight: 300;
            line-height: 1.15;
            color: var(--black);
            margin-top: 16px;
        }
        .catalog-title em { font-style: italic; color: var(--grey-400); }
        .catalog-desc {
            font-size: .9rem; color: var(--grey-600);
            max-width: 420px; line-height: 1.8; margin-top: 16px;
        }

        /* ── PRODUCT CARD ─────────────────────────────────────────── */
        .product-card {
            background: var(--white);
            border: 1px solid rgba(0,0,0,.06);
            border-radius: 4px;
            overflow: hidden;
            transition: transform .4s var(--ease), box-shadow .4s var(--ease), border-color .4s;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 56px rgba(0,0,0,.1);
            border-color: rgba(201,168,76,.3);
        }
        .card-img-wrap {
            position: relative;
            height: 300px;
            overflow: hidden;
            background: var(--grey-100);
        }
        .card-img-wrap img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform .6s var(--ease);
        }
        .product-card:hover .card-img-wrap img {
            transform: scale(1.06);
        }
        /* Gold line accent top */
        .card-img-wrap::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: var(--gold);
            z-index: 1;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .4s var(--ease);
        }
        .product-card:hover .card-img-wrap::before { transform: scaleX(1); }

        .card-body-inner { padding: 28px 28px 32px; }
        .card-cat {
            font-size: .62rem; letter-spacing: .2em; text-transform: uppercase;
            color: var(--gold); margin-bottom: 10px;
        }
        .card-name {
            font-family: var(--serif);
            font-size: 1.5rem; font-weight: 400;
            color: var(--black);
            line-height: 1.2; margin-bottom: 12px;
        }
        .card-desc {
            font-size: .85rem; color: var(--grey-600);
            line-height: 1.75;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .card-footer-inner {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 28px;
            border-top: 1px solid rgba(0,0,0,.06);
            background: var(--off-white);
        }
        .card-price {
            font-family: var(--serif);
            font-size: 1.3rem; font-weight: 600;
            color: var(--black);
        }
        .card-price small {
            font-family: var(--sans);
            font-size: .7rem; font-weight: 400;
            color: var(--grey-400);
            display: block;
            letter-spacing: .05em;
        }
        .btn-card {
            font-size: .68rem; font-weight: 500;
            letter-spacing: .16em; text-transform: uppercase;
            padding: 10px 22px;
            border: 1px solid var(--black);
            border-radius: 2px;
            color: var(--black);
            background: transparent;
            transition: background .25s, color .25s, border-color .25s;
            white-space: nowrap;
        }
        .btn-card:hover {
            background: var(--black);
            color: var(--gold);
            border-color: var(--black);
        }
        .btn-card-gold {
            border-color: var(--gold);
            color: var(--gold);
        }
        .btn-card-gold:hover {
            background: var(--gold);
            color: var(--black);
            border-color: var(--gold);
        }

        /* Empty state */
        .empty-state {
            padding: 80px 0; text-align: center;
        }
        .empty-state i { font-size: 3rem; color: var(--grey-400); margin-bottom: 16px; }
        .empty-state p { color: var(--grey-600); font-size: .9rem; }

        /* ── FEATURES STRIP ──────────────────────────────────────── */
        .features-strip {
            background: var(--black);
            padding: 64px 0;
        }
        .feature-item { text-align: center; padding: 24px; }
        .feature-icon {
            width: 52px; height: 52px;
            border: 1px solid rgba(201,168,76,.3);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            color: var(--gold); font-size: 1.3rem;
        }
        .feature-title {
            font-family: var(--serif);
            font-size: 1.1rem; font-weight: 400;
            color: var(--white); margin-bottom: 8px;
        }
        .feature-desc {
            font-size: .8rem; color: rgba(255,255,255,.4);
            line-height: 1.7;
        }
        .feature-sep {
            width: 1px; background: rgba(255,255,255,.08);
            align-self: stretch;
        }

        /* ── FOOTER ──────────────────────────────────────────────── */
        .site-footer {
            background: var(--off-black);
            color: var(--white);
            padding: 80px 0 0;
        }
        .footer-brand {
            font-family: var(--serif);
            font-size: 1.8rem; font-weight: 300;
            color: var(--white);
            margin-bottom: 16px;
        }
        .footer-brand span { color: var(--gold); }
        .footer-tagline {
            font-size: .8rem; color: rgba(255,255,255,.4);
            line-height: 1.8; max-width: 260px;
        }
        .footer-heading {
            font-size: .68rem; letter-spacing: .22em; text-transform: uppercase;
            color: var(--gold); margin-bottom: 24px;
        }
        .footer-list { list-style: none; }
        .footer-list li {
            font-size: .85rem; color: rgba(255,255,255,.55);
            margin-bottom: 12px; line-height: 1.6;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .footer-list li i { color: var(--gold); margin-top: 2px; flex-shrink: 0; }
        .footer-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,.07);
            margin: 48px 0 0;
        }
        .footer-bottom {
            padding: 20px 0;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
        }
        .footer-bottom p {
            font-size: .75rem; color: rgba(255,255,255,.25);
        }
        .social-row { display: flex; gap: 16px; }
        .social-row a {
            width: 36px; height: 36px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,.4);
            font-size: .95rem;
            transition: border-color .25s, color .25s;
        }
        .social-row a:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        /* ── RESPONSIVE ──────────────────────────────────────────── */
        @media (max-width: 991px) {
            .site-nav { padding: 0 24px; }
            .nav-links { display: none; flex-direction: column; gap: 0;
                position: absolute; top: 68px; left: 0; right: 0;
                background: rgba(10,10,10,.97);
                padding: 16px 24px 24px;
                border-bottom: 1px solid rgba(201,168,76,.12);
            }
            .nav-links.open { display: flex; }
            .nav-links li { padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,.05); }
            .nav-links li:last-child { border: none; }
            .nav-links .nav-cta { border: none; padding: 0; }
            .nav-toggler { display: block; }
            .feature-sep { display: none; }
            #katalog { padding: 80px 0 60px; }
        }
        @media (max-width: 575px) {
            .hero-title { font-size: 2.4rem; }
            .catalog-title { font-size: 2rem; }
            .card-body-inner { padding: 20px; }
            .card-footer-inner { padding: 16px 20px; flex-direction: column; align-items: flex-start; gap: 14px; }
        }
    </style>
</head>
<body>

<!-- ── NAVBAR ─────────────────────────────────────────────────────── -->
<nav class="site-nav">
    <a class="nav-brand" href="index.php">Berkah Alam <span>Memorial</span></a>

    <button class="nav-toggler" id="navToggler" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>

    <ul class="nav-links" id="navLinks">
        <li><a href="index.php">Katalog</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <li><a href="admin/index.php">Dashboard Admin</a></li>
            <?php else: ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="riwayat.php">Pesanan Saya</a></li>
            <?php endif; ?>
            <li><a class="nav-cta" href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a class="nav-cta" href="login.php">Login / Register</a></li>
        <?php endif; ?>
    </ul>
</nav>


<!-- ── HERO ───────────────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero-bg"></div>

    <div class="hero-content">
        <div class="hero-eyebrow">Sejak 2000</div>
        <h1 class="hero-title">
            Penghormatan <em>Berkah Alam</em><br>untuk yang Tercinta
        </h1>
        <p class="hero-sub">
            Batu nisan berkualitas tinggi dengan material pilihan dan ukiran presisi —
            sebuah kenangan yang layak untuk mereka.
        </p>
        <a href="#katalog" class="hero-cta">
            Lihat Koleksi <i class="bi bi-arrow-down"></i>
        </a>
    </div>

    <div class="scroll-hint">
        <div class="scroll-line"></div>
        <span>Scroll</span>
    </div>
</section>


<!-- ── FEATURES STRIP ─────────────────────────────────────────────── -->
<div class="features-strip">
    <div class="container">
        <div class="row align-items-stretch g-0">
            <div class="col-md feature-item">
                <div class="feature-icon"><i class="bi bi-gem"></i></div>
                <div class="feature-title">Material Premium</div>
                <div class="feature-desc">Marmer, granit, dan batu alam pilihan<br>dengan kualitas terjamin</div>
            </div>
            <div class="feature-sep d-none d-md-block"></div>
            <div class="col-md feature-item">
                <div class="feature-icon"><i class="bi bi-pencil-square"></i></div>
                <div class="feature-title">Ukiran Presisi</div>
                <div class="feature-desc">Dikerjakan oleh pengrajin berpengalaman<br>dengan ketelitian tinggi</div>
            </div>
            <div class="feature-sep d-none d-md-block"></div>
            <div class="col-md feature-item">
                <div class="feature-icon"><i class="bi bi-truck"></i></div>
                <div class="feature-title">Pengiriman Terpercaya</div>
                <div class="feature-desc">Pemasangan langsung ke lokasi<br>oleh tim profesional kami</div>
            </div>
            <div class="feature-sep d-none d-md-block"></div>
            <div class="col-md feature-item">
                <div class="feature-icon"><i class="bi bi-headset"></i></div>
                <div class="feature-title">Konsultasi Gratis</div>
                <div class="feature-desc">Bantuan memilih desain dan material<br>sesuai kebutuhan Anda</div>
            </div>
        </div>
    </div>
</div>


<!-- ── CATALOG ────────────────────────────────────────────────────── -->
<section id="katalog">
    <div class="container">

        <div class="catalog-header">
            <div class="section-label">Koleksi Kami</div>
            <h2 class="catalog-title">
                Pilih yang <em>Terbaik</em><br>untuk Kenangan Terindah
            </h2>
            <p class="catalog-desc">
                Setiap produk dikerjakan dengan standar keahlian tinggi, menggunakan material berkualitas terpilih dari berbagai penjuru nusantara.
            </p>
        </div>

        <div class="row g-4">
            <?php
            if($num > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                    extract($row);
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="product-card h-100 d-flex flex-column">
                    <div class="card-img-wrap">
                        <img
                            src="uploads/<?php echo htmlspecialchars($image); ?>"
                            onerror="this.src='https://images.unsplash.com/photo-1558500200-e17f0ec68b1a?auto=format&fit=crop&w=800&q=80'"
                            alt="<?php echo htmlspecialchars($name); ?>"
                            loading="lazy"
                        >
                    </div>
                    <div class="card-body-inner flex-grow-1">
                        <div class="card-cat">Batu Nisan Premium</div>
                        <h3 class="card-name"><?php echo htmlspecialchars($name); ?></h3>
                        <p class="card-desc"><?php echo htmlspecialchars($description); ?></p>
                    </div>
                    <div class="card-footer-inner">
                        <div class="card-price">
                            <small>Harga mulai dari</small>
                            Rp <?php echo number_format($price, 0, ',', '.'); ?>
                        </div>
                        <?php if(!isset($_SESSION['user_id'])): ?>
                            <a href="login.php" class="btn-card btn-card-gold">Login untuk Pesan</a>
                        <?php else: ?>
                            <a href="katalog_pesanan.php" class="btn-card">Pesan Sekarang</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
            ?>
            <div class="col-12 empty-state">
                <i class="bi bi-box-seam d-block text-center"></i>
                <p>Belum ada produk tersedia. Pastikan database telah di-import.</p>
            </div>
            <?php } ?>
        </div>

    </div>
</section>


<!-- ── FOOTER ─────────────────────────────────────────────────────── -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-5">

            <!-- Brand -->
            <div class="col-lg-4">
                <div class="footer-brand">Berkah Alam <span> Memorial</span></div>
                <p class="footer-tagline">
                    Mewujudkan penghormatan terindah untuk orang-orang yang Anda cintai, dengan keahlian dan dedikasi penuh.
                </p>
            </div>

            <!-- Info -->
            <div class="col-lg-4">
                <div class="footer-heading">Informasi</div>
                <ul class="footer-list">
                    <li><i class="bi bi-geo-alt"></i>Jl. Raya Desa Nanggerang , Kec. Jalaksana , Kabupaten Kuningan, Jawa Barat 45556</li>
                    <li><i class="bi bi-clock"></i>Weekday 08.00–17.00 · Weekend 09.00–15.00</li>
                    <li><i class="bi bi-telephone"></i>0814-6114-3708</li>
                    <li><i class="bi bi-envelope"></i>berkahalam@gmail.com</li>
                </ul>
            </div>

            <!-- Social -->
            <div class="col-lg-4">
                <div class="footer-heading">Ikuti Kami</div>
                <div class="social-row">
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

        </div>

        <hr class="footer-divider">
        <div class="footer-bottom">
            <p>&copy; 2026 Berkah Alam Memorial. All rights reserved.</p>
            <p>Crafted with care &amp; precision.</p>
        </div>
    </div>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mobile nav toggle
    const toggler = document.getElementById('navToggler');
    const navLinks = document.getElementById('navLinks');
    toggler.addEventListener('click', () => {
        navLinks.classList.toggle('open');
    });

    // Navbar bg on scroll
    const nav = document.querySelector('.site-nav');
    window.addEventListener('scroll', () => {
        nav.style.background = window.scrollY > 60
            ? 'rgba(10,10,10,0.98)'
            : 'rgba(10,10,10,0.92)';
    });

    // Animate cards on scroll (Intersection Observer)
    const cards = document.querySelectorAll('.product-card');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                entry.target.style.transition = `opacity .5s ease ${i * 80}ms, transform .5s ease ${i * 80}ms`;
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(24px)';
        observer.observe(card);
    });
</script>
</body>
</html>