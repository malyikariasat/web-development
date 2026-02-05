<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal | AreeMal Cafe & Bakery</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
	<script src="assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Inter:wght@400;500;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gold: #D4AF37;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            color: #fff;
        }

        /* HEADER */
        .header {
            background: rgba(0,0,0,0.9);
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

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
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
            padding: 10px 20px;
            border: 1px solid var(--primary-gold);
            border-radius: 8px;
            transition: all 0.3s;
        }

        .back-link:hover {
            background: var(--primary-gold);
            color: #000;
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 100px 20px;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)),
                        url('assets/images/hero-bg.jpg') center/cover;
            position: relative;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 64px);
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #FFD700, #D4AF37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 20px;
            color: rgba(255,255,255,0.8);
            margin-bottom: 50px;
        }

        /* CARDS */
        .cards-container {
            max-width: 800px;
            margin: -60px auto 80px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            position: relative;
            z-index: 10;
        }

        .action-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            padding: 50px 40px;
            border-radius: 24px;
            text-align: center;
            text-decoration: none;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
            border: 1px solid rgba(212,175,55,0.3);
            animation: slideUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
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

        .action-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(212,175,55,0.1), transparent);
            opacity: 0;
            transition: opacity 0.5s;
        }

        .action-card:hover::before {
            opacity: 1;
        }

        .action-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 40px 100px rgba(212,175,55,0.4);
            border-color: var(--primary-gold);
        }

        .card-icon {
            font-size: 72px;
            margin-bottom: 25px;
            display: block;
            filter: drop-shadow(0 8px 16px rgba(212,175,55,0.3));
            animation: iconBounce 2s ease-in-out infinite;
        }

        @keyframes iconBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .action-card:hover .card-icon {
            animation: iconSpin 0.6s ease;
        }

        @keyframes iconSpin {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.15); }
            100% { transform: rotate(360deg) scale(1); }
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #1a1a1a;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .card-description {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .card-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            color: #fff;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 12px rgba(212,175,55,0.3);
        }

        /* FEATURES */
        .features-section {
            max-width: 1000px;
            margin: 0 auto 80px;
            padding: 0 20px;
        }

        .features-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            text-align: center;
            margin-bottom: 50px;
            color: var(--primary-gold);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .feature-box {
            text-align: center;
            padding: 30px 20px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid rgba(212,175,55,0.2);
            transition: all 0.4s;
        }

        .feature-box:hover {
            transform: translateY(-10px);
            border-color: var(--primary-gold);
            box-shadow: 0 15px 40px rgba(212,175,55,0.2);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .feature-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .feature-text {
            font-size: 14px;
            color: rgba(255,255,255,0.7);
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 40px 20px;
            background: rgba(0,0,0,0.5);
            color: rgba(255,255,255,0.6);
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .cards-container {
                grid-template-columns: 1fr;
            }

            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .action-card {
                padding: 40px 30px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
            }
        }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <img src="assets/images/logo.jpeg" alt="Logo" class="logo-small">
                <span class="brand-header">AreeMal</span>
            </div>
            <a href="index.php" class="back-link">← Back to Home</a>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <h1 class="hero-title">Welcome</h1>
        <p class="hero-subtitle">Choose how you'd like to continue</p>
    </section>

    <!-- ACTION CARDS -->
    <main class="cards-container">
        
        <a href="auth/login.php" class="action-card">
            <span class="card-icon">🔐</span>
            <h2 class="card-title">Login</h2>
            <p class="card-description">
                Access your account to view order history, saved favorites, and special offers
            </p>
            <span class="card-badge">Existing Customer</span>
        </a>

        <a href="auth/register.php" class="action-card">
            <span class="card-icon">✨</span>
            <h2 class="card-title">Register</h2>
            <p class="card-description">
                Create a new account to unlock exclusive benefits and faster checkout
            </p>
            <span class="card-badge">New Customer</span>
        </a>

    </main>

    <!-- FEATURES -->
    <section class="features-section">
        <h2 class="features-title">Why Join AreeMal?</h2>
        
        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon">🎁</div>
                <h3 class="feature-title">Rewards</h3>
                <p class="feature-text">Earn points on every order</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">⚡</div>
                <h3 class="feature-title">Fast Checkout</h3>
                <p class="feature-text">Save time with quick ordering</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">📱</div>
                <h3 class="feature-title">Order Tracking</h3>
                <p class="feature-text">Track your orders in real-time</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">💝</div>
                <h3 class="feature-title">Favorites</h3>
                <p class="feature-text">Save your favorite items</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>© <span id="year"></span> AreeMal Cafe & Bakery. Crafted with ♥ in QAU, Islamabad </p>
    </footer>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

</body>
</html>