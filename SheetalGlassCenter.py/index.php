<?php
// Sheetal Glass - Premium Home Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sheetal Glass | Premium Glass Solutions</title>

    <meta name="description"
          content="Sheetal Glass - Premium glass solutions, custom glass cutting, toughened glass, mirrors, glass partitions and more.">

    <style>

        /* =========================
           RESET
        ========================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #071018;
            color: #ffffff;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        textarea,
        select {
            font: inherit;
        }

        /* =========================
           VARIABLES
        ========================== */

        :root {
            --bg: #071018;
            --bg2: #0b151e;
            --card: rgba(255,255,255,0.055);
            --border: rgba(255,255,255,0.12);
            --text: #ffffff;
            --muted: #aab6c2;
            --silver: #dfe7ee;
            --blue: #77b9df;
            --cyan: #8ee7ff;
        }

        /* =========================
           BACKGROUND
        ========================== */

        .page-bg {
            position: fixed;
            inset: 0;
            z-index: -5;
            background:
                radial-gradient(circle at 10% 15%, rgba(72,155,201,0.15), transparent 30%),
                radial-gradient(circle at 90% 25%, rgba(95,193,227,0.12), transparent 28%),
                radial-gradient(circle at 50% 90%, rgba(255,255,255,0.06), transparent 30%),
                #071018;
        }

        .orb {
            position: fixed;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.13;
            z-index: -4;
            pointer-events: none;
        }

        .orb.one {
            background: #66c7f2;
            top: 10%;
            left: -180px;
        }

        .orb.two {
            background: #b7eaff;
            right: -180px;
            top: 55%;
        }

        /* =========================
           NAVBAR
        ========================== */

        .navbar {
            position: fixed;
            top: 18px;
            left: 50%;
            transform: translateX(-50%);
            width: min(1180px, calc(100% - 32px));
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            background: rgba(8, 18, 27, 0.68);
            border: 1px solid var(--border);
            border-radius: 22px;
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            z-index: 1000;
            transition: 0.3s ease;
        }

        .navbar.scrolled {
            top: 10px;
            background: rgba(5, 13, 20, 0.9);
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            font-size: 18px;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background:
                linear-gradient(135deg,
                rgba(255,255,255,0.24),
                rgba(117,205,244,0.08));
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: inset 0 1px rgba(255,255,255,0.2);
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: #c5d0d9;
            font-size: 14px;
            transition: 0.25s ease;
        }

        .nav-links a:hover {
            color: white;
        }

        .nav-quote {
            padding: 12px 18px;
            border-radius: 13px;
            background: rgba(255,255,255,0.95);
            color: #081018 !important;
            font-weight: 700;
        }

        .menu-btn {
            display: none;
            width: 44px;
            height: 44px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.05);
            color: white;
            border-radius: 12px;
            cursor: pointer;
            font-size: 20px;
        }

        /* =========================
           HERO
        ========================== */

        .hero {
            min-height: 100vh;
            padding: 150px 6% 70px;
            display: flex;
            align-items: center;
            position: relative;
        }

        .hero-container {
            width: min(1200px, 100%);
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 0.95fr;
            gap: 70px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 13px;
            border-radius: 50px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.045);
            color: #cbd7df;
            font-size: 12px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #8ee7ff;
            box-shadow: 0 0 15px #8ee7ff;
        }

        .hero h1 {
            font-size: clamp(48px, 6vw, 82px);
            line-height: 0.98;
            letter-spacing: -4px;
            max-width: 760px;
        }

        .hero h1 .gradient {
            background: linear-gradient(
                100deg,
                #ffffff,
                #b7eaff,
                #7bb9d8
            );
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-description {
            max-width: 600px;
            color: var(--muted);
            line-height: 1.8;
            font-size: 16px;
            margin-top: 25px;
        }

        .hero-buttons {
            display: flex;
            gap: 13px;
            margin-top: 32px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 22px;
            border-radius: 15px;
            border: 1px solid var(--border);
            transition: 0.3s ease;
            font-weight: 700;
            font-size: 14px;
        }

        .btn-primary {
            background: #ffffff;
            color: #071018;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(150,220,255,0.2);
        }

        .btn-outline {
            background: rgba(255,255,255,0.04);
            color: white;
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-3px);
        }

        .hero-stats {
            display: flex;
            gap: 35px;
            margin-top: 55px;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .stat strong {
            display: block;
            font-size: 25px;
            margin-bottom: 4px;
        }

        .stat span {
            color: #8797a4;
            font-size: 12px;
        }

        /* =========================
           HERO VISUAL
        ========================== */

        .hero-visual {
            position: relative;
            min-height: 570px;
        }

        .glass-frame {
            position: absolute;
            inset: 20px 0 20px 30px;
            border-radius: 38px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.18);
            background:
                linear-gradient(
                    145deg,
                    rgba(255,255,255,0.12),
                    rgba(255,255,255,0.025)
                );
            box-shadow:
                0 40px 100px rgba(0,0,0,0.45),
                inset 0 1px rgba(255,255,255,0.2);
        }

        .glass-frame::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    125deg,
                    transparent 25%,
                    rgba(255,255,255,0.16) 45%,
                    transparent 55%
                );
            transform: translateX(-100%);
            animation: shine 6s infinite;
            z-index: 2;
        }

        @keyframes shine {
            0% {
                transform: translateX(-100%);
            }
            35%,100% {
                transform: translateX(100%);
            }
        }

        .hero-image {
            width: 100%;
            height: 100%;
            min-height: 570px;
            object-fit: cover;
            opacity: 0.72;
            filter: saturate(0.75) contrast(1.05);
        }

        .image-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    to top,
                    rgba(5,12,18,0.88),
                    transparent 60%
                );
        }

        .floating-card {
            position: absolute;
            bottom: 50px;
            left: -10px;
            width: 220px;
            padding: 20px;
            border-radius: 20px;
            background: rgba(7,17,25,0.72);
            border: 1px solid rgba(255,255,255,0.16);
            backdrop-filter: blur(18px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        }

        .floating-card small {
            color: #9cacb8;
            font-size: 11px;
        }

        .floating-card h3 {
            margin-top: 7px;
            font-size: 17px;
        }

        .quality {
            margin-top: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #c8d5dd;
            font-size: 11px;
        }

        .quality-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #8ee7ff;
            box-shadow: 0 0 15px #8ee7ff;
        }

        /* =========================
           SECTIONS
        ========================== */

        section {
            padding: 110px 6%;
        }

        .section-container {
            width: min(1200px, 100%);
            margin: auto;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 30px;
            margin-bottom: 45px;
        }

        .section-label {
            color: #8fb8ce;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: clamp(34px, 4vw, 54px);
            letter-spacing: -2px;
        }

        .section-description {
            max-width: 450px;
            color: var(--muted);
            line-height: 1.7;
            font-size: 14px;
        }

        /* =========================
           PRODUCTS
        ========================== */

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .product-card {
            min-height: 370px;
            position: relative;
            overflow: hidden;
            border-radius: 25px;
            border: 1px solid var(--border);
            background: var(--card);
            transition: 0.45s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
            border-color: rgba(170,225,250,0.35);
            box-shadow: 0 30px 70px rgba(0,0,0,0.3);
        }

        .product-card img {
            width: 100%;
            height: 100%;
            position: absolute;
            inset: 0;
            object-fit: cover;
            opacity: 0.65;
            transition: 0.5s ease;
        }

        .product-card:hover img {
            transform: scale(1.07);
            opacity: 0.8;
        }

        .product-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                rgba(4,12,18,0.95),
                rgba(4,12,18,0.05)
            );
        }

        .product-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 25px;
        }

        .product-number {
            color: #91cde8;
            font-size: 11px;
            letter-spacing: 2px;
        }

        .product-content h3 {
            margin-top: 8px;
            font-size: 22px;
        }

        .product-content p {
            margin-top: 8px;
            color: #a8b5bf;
            font-size: 12px;
            line-height: 1.6;
        }

        /* =========================
           SERVICES
        ========================== */

        .services {
            background: rgba(255,255,255,0.018);
            border-top: 1px solid rgba(255,255,255,0.05);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .service-card {
            padding: 28px;
            border: 1px solid var(--border);
            border-radius: 22px;
            background: rgba(255,255,255,0.035);
            transition: 0.35s ease;
        }

        .service-card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.065);
        }

        .service-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: rgba(150,220,245,0.08);
            border: 1px solid rgba(150,220,245,0.15);
            font-size: 20px;
            margin-bottom: 24px;
        }

        .service-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .service-card p {
            color: #91a0ac;
            font-size: 13px;
            line-height: 1.7;
        }

        /* =========================
           PROJECTS
        ========================== */

        .projects-grid {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr 0.8fr;
            grid-template-rows: 250px 250px;
            gap: 15px;
        }

        .project {
            position: relative;
            overflow: hidden;
            border-radius: 23px;
            border: 1px solid var(--border);
        }

        .project:first-child {
            grid-row: span 2;
        }

        .project img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s ease;
        }

        .project:hover img {
            transform: scale(1.06);
        }

        .project-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 25px;
            background: linear-gradient(
                transparent,
                rgba(4,10,15,0.9)
            );
        }

        .project-info span {
            color: #9acde5;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .project-info h3 {
            margin-top: 6px;
            font-size: 19px;
        }

        /* =========================
           WHY US
        ========================== */

        .why-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
        }

        .why-image {
            min-height: 500px;
            border-radius: 30px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .why-image img {
            width: 100%;
            height: 100%;
            min-height: 500px;
            object-fit: cover;
        }

        .features {
            margin-top: 35px;
            display: grid;
            gap: 18px;
        }

        .feature {
            display: flex;
            gap: 18px;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .feature-icon {
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
        }

        .feature h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .feature p {
            color: #8f9da8;
            font-size: 13px;
            line-height: 1.6;
        }

        /* =========================
           QUOTE CTA
        ========================== */

        .quote-box {
            position: relative;
            overflow: hidden;
            padding: 75px;
            border-radius: 35px;
            border: 1px solid rgba(255,255,255,0.14);
            background:
                linear-gradient(
                    135deg,
                    rgba(150,220,245,0.12),
                    rgba(255,255,255,0.035)
                );
            text-align: center;
        }

        .quote-box::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(116,204,239,0.08);
            filter: blur(70px);
            top: -180px;
            right: -100px;
        }

        .quote-box h2 {
            position: relative;
            z-index: 2;
            font-size: clamp(34px, 5vw, 60px);
            letter-spacing: -2px;
        }

        .quote-box p {
            position: relative;
            z-index: 2;
            max-width: 600px;
            margin: 20px auto 30px;
            color: #aab8c2;
            line-height: 1.7;
        }

        .quote-box .btn {
            position: relative;
            z-index: 2;
        }

        /* =========================
           FOOTER
        ========================== */

        footer {
            padding: 65px 6% 30px;
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.18);
        }

        .footer-grid {
            width: min(1200px, 100%);
            margin: auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 50px;
        }

        .footer-brand p {
            color: #85939e;
            font-size: 13px;
            line-height: 1.8;
            max-width: 330px;
            margin-top: 15px;
        }

        .footer-col h4 {
            font-size: 13px;
            margin-bottom: 18px;
        }

        .footer-col a {
            display: block;
            color: #85939e;
            font-size: 13px;
            margin-bottom: 12px;
            transition: 0.2s;
        }

        .footer-col a:hover {
            color: white;
        }

        .copyright {
            width: min(1200px, 100%);
            margin: 50px auto 0;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.07);
            color: #687681;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        /* =========================
           SCROLL REVEAL
        ========================== */

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: 0.8s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* =========================
           RESPONSIVE
        ========================== */

        @media (max-width: 1000px) {

            .hero-container {
                grid-template-columns: 1fr;
            }

            .hero-visual {
                min-height: 500px;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .why-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

        }

        @media (max-width: 750px) {

            .navbar {
                height: 64px;
                padding: 0 15px;
            }

            .nav-links {
                position: absolute;
                top: 75px;
                left: 0;
                right: 0;
                padding: 20px;
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 5px;
                border-radius: 20px;
                background: rgba(5,14,21,0.96);
                border: 1px solid var(--border);
                backdrop-filter: blur(20px);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links a {
                padding: 14px;
            }

            .menu-btn {
                display: block;
            }

            .nav-quote {
                text-align: center;
            }

            .hero {
                padding: 130px 20px 60px;
            }

            .hero h1 {
                letter-spacing: -2px;
                font-size: 48px;
            }

            .hero-stats {
                gap: 20px;
            }

            section {
                padding: 75px 20px;
            }

            .section-head {
                display: block;
            }

            .section-description {
                margin-top: 15px;
            }

            .products-grid,
            .services-grid {
                grid-template-columns: 1fr;
            }

            .product-card {
                min-height: 340px;
            }

            .projects-grid {
                display: grid;
                grid-template-columns: 1fr;
                grid-template-rows: repeat(3, 280px);
            }

            .project:first-child {
                grid-row: auto;
            }

            .why-grid {
                gap: 40px;
            }

            .why-image,
            .why-image img {
                min-height: 350px;
            }

            .quote-box {
                padding: 50px 25px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .copyright {
                display: block;
                line-height: 1.8;
            }

            .copyright span:last-child {
                display: block;
                margin-top: 10px;
            }

        }

    </style>
</head>

<body>

<div class="page-bg"></div>
<div class="orb one"></div>
<div class="orb two"></div>


<!-- =========================
     NAVBAR
========================== -->

<nav class="navbar" id="navbar">

    <a href="#home" class="brand">
        <div class="brand-logo">◇</div>
        <span>SHEETAL GLASS</span>
    </a>

    <div class="nav-links" id="navLinks">
        <a href="#home">Home</a>
        <a href="#products">Products</a>
        <a href="#services">Services</a>
        <a href="#projects">Projects</a>
        <a href="#about">About</a>
        <a href="#contact" class="nav-quote">Get a Quote →</a>
    </div>

    <button class="menu-btn" id="menuBtn">☰</button>

</nav>


<!-- =========================
     HERO
========================== -->

<main>

<section class="hero" id="home">

    <div class="hero-container">

        <div class="hero-content reveal">

            <div class="eyebrow">
                <span></span>
                Premium Glass Solutions
            </div>

            <h1>
                Glass that
                <span class="gradient">defines</span>
                modern spaces.
            </h1>

            <p class="hero-description">
                Premium glass solutions crafted with precision,
                quality and attention to detail — from custom
                cutting to complete glass installations.
            </p>

            <div class="hero-buttons">
                <a href="#products" class="btn btn-primary">
                    Explore Products →
                </a>

                <a href="#contact" class="btn btn-outline">
                    Contact Us
                </a>
            </div>

            <div class="hero-stats">

                <div class="stat">
                    <strong>10+</strong>
                    <span>Years Experience</span>
                </div>

                <div class="stat">
                    <strong>500+</strong>
                    <span>Projects</span>
                </div>

                <div class="stat">
                    <strong>100%</strong>
                    <span>Quality Focus</span>
                </div>

            </div>

        </div>


        <div class="hero-visual reveal">

            <div class="glass-frame">

                <!-- Replace this image later with your real shop/product image -->
                <img
                    class="hero-image"
                    src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=85"
                    alt="Premium modern glass interior"
                >

                <div class="image-overlay"></div>

            </div>

            <div class="floating-card">

                <small>FEATURED SOLUTION</small>

                <h3>Custom Glass</h3>

                <div class="quality">
                    <span class="quality-dot"></span>
                    Precision crafted
                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================
     PRODUCTS
========================== -->

<section id="products">

    <div class="section-container">

        <div class="section-head reveal">

            <div>
                <div class="section-label">Our Products</div>
                <h2 class="section-title">
                    Built for modern spaces.
                </h2>
            </div>

            <p class="section-description">
                Explore our range of premium glass products
                designed for residential, commercial and
                architectural applications.
            </p>

        </div>


        <div class="products-grid">

            <div class="product-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=800&q=80"
                    alt="Toughened glass"
                >

                <div class="product-overlay"></div>

                <div class="product-content">
                    <div class="product-number">01 / GLASS</div>
                    <h3>Toughened Glass</h3>
                    <p>Strong, safe and engineered for modern applications.</p>
                </div>

            </div>


            <div class="product-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=800&q=80"
                    alt="Premium mirror"
                >

                <div class="product-overlay"></div>

                <div class="product-content">
                    <div class="product-number">02 / MIRROR</div>
                    <h3>Premium Mirrors</h3>
                    <p>Elegant mirror solutions for contemporary interiors.</p>
                </div>

            </div>


            <div class="product-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=800&q=80"
                    alt="Glass partition"
                >

                <div class="product-overlay"></div>

                <div class="product-content">
                    <div class="product-number">03 / DESIGN</div>
                    <h3>Decorative Glass</h3>
                    <p>Bring style, light and character into your spaces.</p>
                </div>

            </div>


            <div class="product-card reveal">

                <img
                    src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80"
                    alt="Architectural glass"
                >

                <div class="product-overlay"></div>

                <div class="product-content">
                    <div class="product-number">04 / HARDWARE</div>
                    <h3>Glass Hardware</h3>
                    <p>Reliable hardware for clean and professional finishing.</p>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================
     SERVICES
========================== -->

<section class="services" id="services">

    <div class="section-container">

        <div class="section-head reveal">

            <div>
                <div class="section-label">What We Do</div>
                <h2 class="section-title">
                    Precision at every step.
                </h2>
            </div>

            <p class="section-description">
                From accurate measurements to final installation,
                we focus on delivering a clean and professional
                result.
            </p>

        </div>


        <div class="services-grid">

            <div class="service-card reveal">
                <div class="service-icon">▱</div>
                <h3>Custom Glass Cutting</h3>
                <p>
                    Glass cut according to your required
                    dimensions with precision.
                </p>
            </div>

            <div class="service-card reveal">
                <div class="service-icon">⌗</div>
                <h3>Hole Drilling</h3>
                <p>
                    Accurate holes and custom drilling for
                    different applications.
                </p>
            </div>

            <div class="service-card reveal">
                <div class="service-icon">◇</div>
                <h3>Toughened Glass</h3>
                <p>
                    Durable and safety-focused glass solutions
                    for modern spaces.
                </p>
            </div>

            <div class="service-card reveal">
                <div class="service-icon">▣</div>
                <h3>Glass Installation</h3>
                <p>
                    Professional installation with attention
                    to finishing and detail.
                </p>
            </div>

            <div class="service-card reveal">
                <div class="service-icon">◈</div>
                <h3>Custom Solutions</h3>
                <p>
                    Solutions designed around your exact
                    project requirements.
                </p>
            </div>

            <div class="service-card reveal">
                <div class="service-icon">✓</div>
                <h3>Quality Support</h3>
                <p>
                    Reliable service from requirement to
                    project completion.
                </p>
            </div>

        </div>

    </div>

</section>


<!-- =========================
     PROJECTS
========================== -->

<section id="projects">

    <div class="section-container">

        <div class="section-head reveal">

            <div>
                <div class="section-label">Selected Work</div>
                <h2 class="section-title">
                    Projects that speak for themselves.
                </h2>
            </div>

            <p class="section-description">
                A glimpse of the type of modern spaces and
                architectural solutions we work with.
            </p>

        </div>


        <div class="projects-grid">

            <div class="project reveal">

                <img
                    src="https://images.unsplash.com/photo-1600607688969-a5bfcd646154?auto=format&fit=crop&w=1200&q=85"
                    alt="Modern residential glass project"
                >

                <div class="project-info">
                    <span>Residential</span>
                    <h3>Modern Glass Interior</h3>
                </div>

            </div>


            <div class="project reveal">

                <img
                    src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=800&q=80"
                    alt="Office glass project"
                >

                <div class="project-info">
                    <span>Commercial</span>
                    <h3>Office Glass Partition</h3>
                </div>

            </div>


            <div class="project reveal">

                <img
                    src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=800&q=80"
                    alt="Luxury interior"
                >

                <div class="project-info">
                    <span>Interior</span>
                    <h3>Luxury Glass Design</h3>
                </div>

            </div>


            <div class="project reveal">

                <img
                    src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=800&q=80"
                    alt="Glass architecture"
                >

                <div class="project-info">
                    <span>Architecture</span>
                    <h3>Premium Glass Finish</h3>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================
     WHY US
========================== -->

<section id="about">

    <div class="section-container">

        <div class="why-grid">

            <div class="why-image reveal">

                <img
                    src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1100&q=85"
                    alt="Modern glass interior"
                >

            </div>


            <div class="reveal">

                <div class="section-label">
                    Why Sheetal Glass
                </div>

                <h2 class="section-title">
                    Quality is not an option.
                    It's our standard.
                </h2>

                <p class="section-description" style="margin-top:20px;">
                    We combine quality materials, precise
                    workmanship and professional service to
                    create glass solutions that look beautiful
                    and perform reliably.
                </p>


                <div class="features">

                    <div class="feature">

                        <div class="feature-icon">✓</div>

                        <div>
                            <h3>Precision Work</h3>
                            <p>
                                Accurate sizes, clean cutting
                                and professional finishing.
                            </p>
                        </div>

                    </div>


                    <div class="feature">

                        <div class="feature-icon">◇</div>

                        <div>
                            <h3>Premium Quality</h3>
                            <p>
                                Quality-focused products for
                                long-lasting applications.
                            </p>
                        </div>

                    </div>


                    <div class="feature">

                        <div class="feature-icon">↗</div>

                        <div>
                            <h3>Customer Focus</h3>
                            <p>
                                Solutions based on your exact
                                project requirements.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================
     QUOTE CTA
========================== -->

<section id="contact">

    <div class="section-container">

        <div class="quote-box reveal">

            <h2>
                Let's build something
                <span class="gradient">beautiful.</span>
            </h2>

            <p>
                Have a glass requirement? Tell us what you need
                and we'll help you find the right solution.
            </p>

            <a href="quotation.php" class="btn btn-primary">
                Request a Quote →
            </a>

        </div>

    </div>

</section>

</main>


<!-- =========================
     FOOTER
========================== -->

<footer>

    <div class="footer-grid">

        <div class="footer-brand">

            <a href="#home" class="brand">
                <div class="brand-logo">◇</div>
                <span>SHEETAL GLASS</span>
            </a>

            <p>
                Premium glass solutions for modern homes,
                offices and architectural spaces.
            </p>

        </div>


        <div class="footer-col">

            <h4>Explore</h4>

            <a href="#home">Home</a>
            <a href="#products">Products</a>
            <a href="#services">Services</a>
            <a href="#projects">Projects</a>

        </div>


        <div class="footer-col">

            <h4>Company</h4>

            <a href="#about">About Us</a>
            <a href="quotation.php">Get a Quote</a>
            <a href="#contact">Contact</a>

        </div>


        <div class="footer-col">

            <h4>Contact</h4>

            <a href="#">+91 XXXXX XXXXX</a>
            <a href="#">WhatsApp</a>
            <a href="#">Your Shop Address</a>

        </div>

    </div>


    <div class="copyright">

        <span>
            © <?php echo date("Y"); ?> Sheetal Glass. All rights reserved.
        </span>

        <span>
            Premium Glass Solutions
        </span>

    </div>

</footer>


<script>

    /* =========================
       NAVBAR SCROLL
    ========================== */

    const navbar = document.getElementById("navbar");

    window.addEventListener("scroll", function () {

        if (window.scrollY > 40) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }

    });


    /* =========================
       MOBILE MENU
    ========================== */

    const menuBtn = document.getElementById("menuBtn");
    const navLinks = document.getElementById("navLinks");

    menuBtn.addEventListener("click", function () {

        navLinks.classList.toggle("active");

        if (navLinks.classList.contains("active")) {
            menuBtn.textContent = "✕";
        } else {
            menuBtn.textContent = "☰";
        }

    });


    /* Close mobile menu after clicking */

    document.querySelectorAll(".nav-links a").forEach(function(link) {

        link.addEventListener("click", function() {

            navLinks.classList.remove("active");
            menuBtn.textContent = "☰";

        });

    });


    /* =========================
       SCROLL REVEAL
    ========================== */

    const revealElements =
        document.querySelectorAll(".reveal");

    const observer = new IntersectionObserver(
        function(entries) {

            entries.forEach(function(entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add("show");

                    observer.unobserve(entry.target);

                }

            });

        },
        {
            threshold: 0.12
        }
    );


    revealElements.forEach(function(element) {

        observer.observe(element);

    });


    /* =========================
       MOUSE PARALLAX HERO
    ========================== */

    const heroVisual =
        document.querySelector(".hero-visual");

    if (heroVisual && window.innerWidth > 800) {

        document.addEventListener("mousemove", function(e) {

            const x =
                (window.innerWidth / 2 - e.clientX) / 100;

            const y =
                (window.innerHeight / 2 - e.clientY) / 100;

            heroVisual.style.transform =
                `translate(${x}px, ${y}px)`;

        });

    }

</script>

</body>
</html>