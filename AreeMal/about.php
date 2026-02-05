<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | AreeMal Cafe & Bakery</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
	<script src="assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Inter:wght@300;400;500;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gold: #D4AF37;
            --text-dark: #1a1a1a;
            --text-light: #ffffff;
            --bg-cream: #F5F1E8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            color: var(--text-light);
            line-height: 1.8;
        }

        /* HEADER */
        .header {
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(20px);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(212,175,55,0.2);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-small {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid var(--primary-gold);
        }

        .brand-header {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--primary-gold);
            font-weight: 700;
        }

        .back-link {
            color: var(--primary-gold);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            padding: 10px 20px;
            border: 1px solid var(--primary-gold);
            border-radius: 8px;
        }

        .back-link:hover {
            background: var(--primary-gold);
            color: #000;
            transform: translateX(-5px);
        }

        /* HERO SECTION */
        .hero {
            text-align: center;
            padding: 80px 20px 60px;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.8)),
                        url('assets/images/hero-bg.jpg') center/cover;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 50% 50%, rgba(212,175,55,0.1), transparent);
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 64px);
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #FFD700, #D4AF37, #B8860B);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 1;
        }

        .hero-subtitle {
            font-size: 20px;
            color: rgba(255,255,255,0.8);
            letter-spacing: 3px;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }

        /* CONTENT SECTION */
        .content-wrapper {
            max-width: 1000px;
            margin: -60px auto 80px;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .content-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            padding: 60px;
            border-radius: 24px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
            border: 1px solid rgba(212,175,55,0.3);
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .story-section {
            margin-bottom: 50px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: var(--text-dark);
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--primary-gold);
        }

        .story-text {
            font-size: 18px;
            color: #555;
            line-height: 2;
            margin-bottom: 25px;
        }

        .highlight {
            color: var(--primary-gold);
            font-weight: 600;
        }

        /* FEATURES GRID */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .feature-box {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, rgba(212,175,55,0.05), transparent);
            border-radius: 16px;
            border: 1px solid rgba(212,175,55,0.2);
            transition: all 0.4s;
        }

        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(212,175,55,0.2);
            border-color: var(--primary-gold);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 8px rgba(212,175,55,0.3));
        }

        .feature-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--text-dark);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .feature-desc {
            font-size: 14px;
            color: #666;
        }

        /* QUOTE SECTION */
        .quote-section {
            text-align: center;
            padding: 60px 40px;
            background: linear-gradient(135deg, rgba(212,175,55,0.1), rgba(139,69,19,0.05));
            border-radius: 20px;
            margin-top: 50px;
            border: 1px solid rgba(212,175,55,0.2);
        }

        .quote-text {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-style: italic;
            color: var(--primary-gold);
            line-height: 1.8;
        }

        /* CTA BUTTON */
        .cta-section {
            text-align: center;
            margin-top: 50px;
        }

        .cta-button {
            display: inline-block;
            padding: 18px 40px;
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            color: #fff;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.4s;
            box-shadow: 0 10px 30px rgba(212,175,55,0.3);
        }

        .cta-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(212,175,55,0.5);
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 40px 20px;
            color: rgba(255,255,255,0.6);
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .content-card {
                padding: 40px 30px;
            }

            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="header-content">
            <div style="display: flex; align-items: center; gap: 15px;">
                <img src="assets/images/logo.jpeg" alt="Logo" class="logo-small">
                <span class="brand-header">AreeMal</span>
            </div>
            <a href="index.php" class="back-link">← Back to Home</a>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <h1 class="hero-title">Our Story</h1>
        <p class="hero-subtitle">Where Tradition Meets Excellence</p>
    </section>

    <!-- CONTENT -->
    <main class="content-wrapper">
        <article class="content-card">
            
            <div class="story-section">
                <h2 class="section-title">About AreeMal Cafe & Bakery</h2>
                
                <p class="story-text">
                    Welcome to <span class="highlight">AreeMal Cafe & Bakery</span>, where every bite tells a story of passion, craftsmanship, and dedication. We're not just a café—we're a celebration of <span class="highlight">freshly baked happiness</span> and culinary artistry.
                </p>

                <p class="story-text">
                    Founded with a vision to blend tradition with innovation, Areemal has become a beloved destination for food enthusiasts who appreciate quality ingredients, authentic flavors, and warm hospitality. Our bakery items are crafted daily using time-honored recipes passed down through generations.
                </p>

                <p class="story-text">
                    We believe that great food brings people together. Whether you're here for our signature pastries, aromatic coffee, or savory delights, we ensure every experience is memorable. Our commitment goes beyond serving meals—we're creating moments of joy.
                </p>
            </div>

            <!-- FEATURES -->
            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">🥐</div>
                    <h3 class="feature-title">Fresh Daily</h3>
                    <p class="feature-desc">Everything baked fresh every morning using premium ingredients</p>
                </div>

                <div class="feature-box">
                    <div class="feature-icon">💳</div>
                    <h3 class="feature-title">Self-Checkout</h3>
                    <p class="feature-desc">Modern ordering system for seamless customer experience</p>
                </div>

                <div class="feature-box">
                    <div class="feature-icon">🌟</div>
                    <h3 class="feature-title">Quality First</h3>
                    <p class="feature-desc">We never compromise on taste, quality, or service</p>
                </div>

                <div class="feature-box">
                    <div class="feature-icon">🤝</div>
                    <h3 class="feature-title">Community</h3>
                    <p class="feature-desc">Proudly serving QAU area with love and dedication</p>
                </div>
            </div>

            <!-- QUOTE -->
            <div class="quote-section">
                <p class="quote-text">
                    "We combine technology and taste to deliver an unforgettable café experience that keeps you coming back for more."
                </p>
            </div>

            <!-- CTA -->
            <div class="quote-section">
                <p class="quote-text">
                    "Thanks for coming..!"
                </p>
            </div>

        </article>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>© <span id="year"></span> Areemal Cafe & Bakery. Crafted with ♥ in QAU, Islamabad </p>
    </footer>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>
</html>