<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AreeMal Cafe & Bakery - Experience decadent baked goods, premium coffee, and unforgettable moments. Freshly crafted with love.">
    <title>AreeMal Cafe & Bakery | Freshly Baked Happiness</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;900&family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gold: #D4AF37;
            --primary-dark: #1a1a1a;
            --secondary-cream: #F5F1E8;
            --accent-brown: #8B4513;
            --text-light: #ffffff;
            --text-muted: rgba(255,255,255,0.8);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #000;
            color: var(--text-light);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ANIMATED BACKGROUND */
        .hero-section {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .bg-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(135deg, rgba(212,175,55,0.15) 0%, transparent 50%),
                linear-gradient(225deg, rgba(139,69,19,0.15) 0%, transparent 50%),
                linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)),
                url('assets/images/hero-bg.jpg') center/cover no-repeat fixed;
            animation: bgPulse 20s ease-in-out infinite;
        }

        @keyframes bgPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* FLOATING PARTICLES */
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary-gold);
            border-radius: 50%;
            opacity: 0.3;
            animation: float 15s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); opacity: 0.3; }
            50% { transform: translateY(-100px) translateX(50px); opacity: 0.6; }
        }

        .particle:nth-child(1) { top: 20%; left: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { top: 40%; left: 80%; animation-delay: 3s; }
        .particle:nth-child(3) { top: 60%; left: 30%; animation-delay: 6s; }
        .particle:nth-child(4) { top: 80%; left: 70%; animation-delay: 9s; }
        .particle:nth-child(5) { top: 30%; left: 50%; animation-delay: 12s; }

        /* CONTENT CONTAINER */
        .container {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 60px 20px;
            max-width: 1400px;
            margin: 0 auto;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* LOGO */
        .logo-wrapper {
            margin-bottom: 30px;
            animation: logoFloat 3s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .logo {
            width: 140px;
            height: 140px;
            object-fit: contain;
            filter: drop-shadow(0 10px 30px rgba(212,175,55,0.4));
            border-radius: 50%;
            border: 3px solid var(--primary-gold);
            padding: 10px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
        }

        /* TITLE SECTION */
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 72px);
            font-weight: 900;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #FFD700, #D4AF37, #B8860B);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 2px;
            text-shadow: 0 0 40px rgba(212,175,55,0.5);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { filter: brightness(1); }
            50% { filter: brightness(1.2); }
        }

        .tagline {
            font-size: clamp(16px, 2vw, 22px);
            color: var(--text-muted);
            margin-bottom: 20px;
            font-weight: 300;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .divider {
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);
            margin: 30px auto 50px;
        }

        /* CARDS SECTION */
        .cards-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            position: relative;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(212,175,55,0.2);
            text-decoration: none;
            color: var(--text-light);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            cursor: pointer;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(212,175,55,0.1), transparent);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .card::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(212,175,55,0.2), transparent);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .card:hover {
            transform: translateY(-15px) scale(1.02);
            border-color: var(--primary-gold);
            box-shadow: 
                0 20px 60px rgba(212,175,55,0.3),
                0 0 80px rgba(212,175,55,0.15),
                inset 0 0 40px rgba(212,175,55,0.05);
        }

        .card:hover::before {
            opacity: 1;
        }

        .card:hover::after {
            width: 300px;
            height: 300px;
        }

        .card-icon {
            font-size: 48px;
            margin-bottom: 20px;
            display: block;
            filter: drop-shadow(0 4px 12px rgba(212,175,55,0.4));
            animation: iconBounce 2s ease-in-out infinite;
        }

        @keyframes iconBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .card:hover .card-icon {
            animation: iconSpin 0.6s ease;
        }

        @keyframes iconSpin {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.1); }
            100% { transform: rotate(360deg) scale(1); }
        }

        .card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 12px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .card p {
            font-size: 15px;
            opacity: 0.85;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        /* SPECIAL HIGHLIGHT SECTION */
        .highlight-section {
            margin-top: 80px;
            padding: 60px 20px;
            background: linear-gradient(135deg, rgba(212,175,55,0.05), rgba(139,69,19,0.05));
            border-top: 1px solid rgba(212,175,55,0.2);
            border-bottom: 1px solid rgba(212,175,55,0.2);
        }

        .highlight-text {
            font-family: 'Playfair Display', serif;
            font-size: clamp(20px, 3vw, 32px);
            font-style: italic;
            color: var(--primary-gold);
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* FOOTER */
        .footer {
            padding: 40px 20px;
            text-align: center;
            font-size: 14px;
            color: var(--text-muted);
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .footer-link {
            color: var(--primary-gold);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .footer-link:hover {
            color: var(--text-light);
            text-shadow: 0 0 20px rgba(212,175,55,0.6);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .cards-wrapper {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .highlight-section {
                margin-top: 40px;
                padding: 40px 20px;
            }
        }

        /* ACCESSIBILITY */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        .skip-link {
            position: absolute;
            top: -100px;
            left: 20px;
            background: var(--primary-gold);
            color: #000;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            z-index: 1000;
            transition: top 0.3s;
        }

        .skip-link:focus {
            top: 20px;
        }

        /* LOADING ANIMATION */
        .fade-in {
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }

        .fade-in:nth-child(1) { animation-delay: 0.2s; }
        .fade-in:nth-child(2) { animation-delay: 0.4s; }
        .fade-in:nth-child(3) { animation-delay: 0.6s; }
        .fade-in:nth-child(4) { animation-delay: 0.8s; }

        @keyframes fadeIn {
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to content</a>

    <div class="hero-section">
        <div class="bg-overlay"></div>
        
        <!-- Floating Particles -->
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>

        <div class="container" id="main-content">
            <div class="logo-wrapper">
                <img src="assets/images/logo.jpeg" 
                     alt="Areemal Cafe and Bakery Logo" 
                     class="logo"
                     width="140" 
                     height="140">
            </div>

            <h1 class="brand-name">AreeMal</h1>
            <p class="tagline">Cafe & Bakery</p>
            <div class="divider"></div>

            <nav aria-label="Main navigation">
                <div class="cards-wrapper">
                    <a href="customer.php" class="card fade-in" aria-label="Customer portal">
                        <span class="card-icon">🍰</span>
                        <h2>Customer</h2>
                        <p>Explore our menu, place orders, and enjoy seamless self-checkout experience</p>
                    </a>

                    <a href="auth/login.php" class="card fade-in" aria-label="Admin portal">
                        <span class="card-icon">👨‍🍳</span>
                        <h2>Admin</h2>
                        <p>Manage operations, track orders, and oversee your bakery with ease</p>
                    </a>

                    <a href="contact.php" class="card fade-in" aria-label="Contact us">
                        <span class="card-icon">📞</span>
                        <h2>Contact Us</h2>
                        <p>Reach out via message, WhatsApp, or phone for any inquiries</p>
                    </a>

                    <a href="about.php" class="card fade-in" aria-label="About us">
                        <span class="card-icon">✨</span>
                        <h2>About Us</h2>
                        <p>Discover our story, values, and what makes us special</p>
                    </a>
                </div>
            </nav>

            <div class="highlight-section">
                <p class="highlight-text">
                    "Where every bite tells a story of tradition, craftsmanship, and freshly baked happiness"
                </p>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-links">
            <a href="#" class="footer-link">Privacy Policy</a>
            <a href="#" class="footer-link">Terms of Service</a>
            <a href="#" class="footer-link">Careers</a>
        </div>
        <p style="margin-top: 20px;">© <span id="year"></span> AreeMal Cafe & Bakery. All rights reserved.</p>
        <p style="margin-top: 10px; font-size: 12px; opacity: 0.6;">Crafted with ♥ in QAU, Islamabad </p>
    </footer>

    <script>
        // Dynamic year
        document.getElementById('year').textContent = new Date().getFullYear();

        // Smooth scroll for skip link
        document.querySelector('.skip-link').addEventListener('click', (e) => {
            e.preventDefault();
            document.getElementById('main-content').scrollIntoView({ behavior: 'smooth' });
        });

        // Optional: Add cursor trail effect
        document.addEventListener('mousemove', (e) => {
            if (window.innerWidth > 768) {
                const trail = document.createElement('div');
                trail.style.cssText = `
                    position: fixed;
                    width: 6px;
                    height: 6px;
                    background: radial-gradient(circle, rgba(212,175,55,0.6), transparent);
                    border-radius: 50%;
                    pointer-events: none;
                    left: ${e.clientX}px;
                    top: ${e.clientY}px;
                    transform: translate(-50%, -50%);
                    z-index: 9999;
                    animation: trailFade 0.8s ease-out forwards;
                `;
                document.body.appendChild(trail);
                setTimeout(() => trail.remove(), 800);
            }
        });

        const style = document.createElement('style');
        style.textContent = `
            @keyframes trailFade {
                to {
                    opacity: 0;
                    transform: translate(-50%, -50%) scale(2);
                }
            }
        `;
        document.head.appendChild(style);

        // Preload background image
        const bgImage = new Image();
        bgImage.src = 'assets/images/hero-bg.jpg';
    </script>
</body>
</html>