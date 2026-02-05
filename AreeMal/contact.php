<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | AreeMal Cafe & Bakery</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <script src="assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Inter:wght@300;400;500;600&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary-gold: #D4AF37;
            --whatsapp-green: #25D366;
            --phone-blue: #007BFF;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            color: #fff;
        }

        /* HEADER */
        .header {
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(20px);
            padding: 20px 0;
            border-bottom: 1px solid rgba(212,175,55,0.2);
            position: sticky;
            top: 0;
            z-index: 100;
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
            padding: 80px 20px 60px;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.8)),
                        url('assets/images/hero-bg.jpg') center/cover;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 64px);
            font-weight: 900;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #FFD700, #D4AF37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 18px;
            color: rgba(255,255,255,0.8);
            letter-spacing: 2px;
        }

        /* MAIN CONTENT */
        .container {
            max-width: 1200px;
            margin: -40px auto 80px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        /* QUICK CONTACT */
        .quick-contact {
            background: rgba(255,255,255,0.95);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
            border: 1px solid rgba(212,175,55,0.3);
            animation: slideInLeft 0.8s ease-out;
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #1a1a1a;
            margin-bottom: 30px;
        }

        /* BUTTON GRID LAYOUT */
        .contact-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Two buttons per row */
            gap: 15px;
            margin-bottom: 30px;
        }

        .contact-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px 10px;
            text-decoration: none;
            border-radius: 16px;
            transition: all 0.4s;
            color: #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            height: 100%;
        }

        .contact-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        }

        .whatsapp-btn { background: linear-gradient(135deg, #25D366, #128C7E); }
        .phone-btn { background: linear-gradient(135deg, #007BFF, #0056b3); }

        .btn-icon { font-size: 28px; margin-bottom: 8px; }
        
        .btn-content h3 { 
            margin: 0 0 5px 0; 
            font-size: 14px; 
            font-weight: 600; 
            letter-spacing: 0.5px;
        }
        
        .btn-content p { 
            font-size: 12px; 
            margin: 0;
            opacity: 0.95; 
            font-weight: 400; 
        }

        /* CONTACT INFO BOXES */
        .info-boxes {
            display: grid;
            gap: 15px;
        }

        .info-box {
            background: linear-gradient(135deg, rgba(212,175,55,0.1), rgba(212,175,55,0.05));
            padding: 15px 20px;
            border-radius: 12px;
            border: 1px solid rgba(212,175,55,0.2);
            color: #333;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .info-box h4 {
            color: var(--primary-gold);
            font-size: 16px;
            margin: 0;
            min-width: 110px; /* Aligns content */
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-box div {
            font-size: 14px;
            color: #444;
            line-height: 1.5;
        }

        .info-box a {
            color: #333;
            text-decoration: none;
            transition: 0.3s;
            display: block;
        }
        
        .info-box a:hover {
            color: var(--primary-gold);
            text-decoration: underline;
        }

        /* MESSAGE FORM */
        .message-form {
            background: rgba(255,255,255,0.95);
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
            border: 1px solid rgba(212,175,55,0.3);
            animation: slideInRight 0.8s ease-out;
            height: fit-content;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .form-group { margin-bottom: 25px; }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            transition: all 0.3s;
            background: #fff;
            color: #333;
        }

        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 4px rgba(212,175,55,0.1);
        }

        .form-group textarea { min-height: 150px; resize: vertical; }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.4s;
            box-shadow: 0 10px 30px rgba(212,175,55,0.3);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(212,175,55,0.5);
        }

        .success-message {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 15px;
            border-radius: 12px;
            margin-top: 20px;
            text-align: center;
            font-weight: 600;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* RESPONSIVE */
        @media (max-width: 968px) {
            .container { grid-template-columns: 1fr; }
            .quick-contact, .message-form { padding: 30px; }
        }

        @media (max-width: 480px) {
            .contact-buttons { grid-template-columns: 1fr; } /* Stack buttons on mobile */
            .info-box { flex-direction: column; align-items: flex-start; }
            .info-box h4 { min-width: auto; margin-bottom: 5px; }
        }
    </style>
</head>
<body>

    <header class="header">
        <div class="header-content">
            <div style="display: flex; align-items: center; gap: 15px;">
                <img src="assets/images/logo.jpeg" alt="Logo" class="logo-small">
                <span class="brand-header">AreeMal</span>
            </div>
            <a href="index.php" class="back-link">← Back to Home</a>
        </div>
    </header>

    <section class="hero">
        <h1 class="hero-title">Get in Touch</h1>
        <p class="hero-subtitle">We'd love to hear from you</p>
    </section>

    <main class="container">
        
        <div class="quick-contact">
            <h2 class="section-title">Quick Contact</h2>
            
            <div class="contact-buttons">
                
                <a href="https://wa.me/923121571200" target="_blank" class="contact-btn whatsapp-btn">
                    <span class="btn-icon">💬</span>
                    <div class="btn-content">
                        <h3>WhatsApp I</h3>
                        <p>+92 312 1571200</p>
                    </div>
                </a>

                <a href="https://wa.me/923410006627" target="_blank" class="contact-btn whatsapp-btn">
                    <span class="btn-icon">💬</span>
                    <div class="btn-content">
                        <h3>WhatsApp II</h3>
                        <p>+92 341 0006627</p>
                    </div>
                </a>

                <a href="tel:+923121571200" class="contact-btn phone-btn">
                    <span class="btn-icon">📞</span>
                    <div class="btn-content">
                        <h3>Call Line I</h3>
                        <p>+92 312 1571200</p>
                    </div>
                </a>

                <a href="tel:+923410006627" class="contact-btn phone-btn">
                    <span class="btn-icon">📞</span>
                    <div class="btn-content">
                        <h3>Call Line II</h3>
                        <p>+92 341 0006627</p>
                    </div>
                </a>

            </div>

            <div class="info-boxes">
                <div class="info-box">
                    <h4>📍 Visit Us</h4>
                    <div>IIT--QAU, Islamabad, Pakistan</div>
                </div>

                <div class="info-box">
                    <h4>🕒 Hours</h4>
                    <div>Mon - Sun: 8:00 AM - 10:00 PM</div>
                </div>

                <div class="info-box">
                    <h4>📧 Emails</h4>
                    <div>
                        <a href="mailto:areebatahirit@gmail.com">areebatahirit@gmail.com</a>
                        <a href="mailto:malyikariasat@gmail.com">malyikariasat@gmail.com</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="message-form">
            <h2 class="section-title">Send a Message</h2>
            
            <form method="post" id="contactForm">
                <div class="form-group">
                    <label for="name">Your Name *</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your full name">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+92, Start with country code">
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" required placeholder="Tell us how we can help you..."></textarea>
                </div>

                <button type="submit" name="send" class="submit-btn">Send Message</button>
            </form>

            <div id="successMsg" style="display: none;" class="success-message">
                ✓ Message sent successfully! We'll get back to you soon.
            </div>
        </div>

    </main>

    <script>
        // Show success message if form was submitted
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success') === 'true') {
            document.getElementById('successMsg').style.display = 'block';
            setTimeout(() => {
                document.getElementById('successMsg').style.display = 'none';
            }, 5000);
        }
    </script>

</body>
</html>