<?php
// If session is not started in included files, start it here to check name
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | AreeMal</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <script src="../assets/cursor.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Inter:wght@400;500;600&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary-gold: #D4AF37; --dark-bg: #1a1a1a; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
            min-height: 100vh;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative; /* Important for absolute positioning of header */
        }

        /* HEADER STYLE - Fixed to Top Left */
        .header {
            position: absolute; /* Takes it out of the centered flow */
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            z-index: 100;
        }

        .logo-small { 
            width: 50px; 
            height: 50px; 
            border-radius: 50%; 
            border: 2px solid var(--primary-gold); 
            object-fit: cover; 
        }

        .brand-header { 
            font-family: 'Playfair Display', serif; 
            font-size: 24px; 
            color: var(--primary-gold); 
            font-weight: 700; 
            margin-left: 15px; 
        }

        .container { max-width: 1000px; width: 90%; text-align: center; }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            background: linear-gradient(135deg, #FFD700, #D4AF37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .subtitle { color: rgba(255,255,255,0.6); margin-bottom: 50px; font-size: 1.2rem; }

        .grid-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .menu-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            padding: 40px 20px;
            border-radius: 20px;
            border: 1px solid rgba(212,175,55,0.2);
            text-decoration: none;
            color: #fff;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-gold);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            background: rgba(212,175,55,0.1);
        }

        .icon { font-size: 40px; margin-bottom: 15px; display: block; }
        .label { font-size: 1.1rem; font-weight: 600; }
        
        .logout-btn {
            margin-top: 40px;
            display: inline-block;
            color: #ff6b6b;
            text-decoration: none;
            border: 1px solid #ff6b6b;
            padding: 10px 30px;
            border-radius: 50px;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #ff6b6b; color: #fff; }

    </style>
</head>
<body>

    <header class="header">
        <div style="display: flex; align-items: center;">
            <img src="../assets/images/logo.jpeg" alt="Logo" class="logo-small">
            <span class="brand-header">AreeMal</span>
        </div>
    </header>

    <div class="container">
        <h1 class="brand-title">Admin Panel</h1>
        <p class="subtitle">Manage your bakery operations</p>

        <div class="grid-menu">
            <a href="menu_manage.php" class="menu-card">
                <span class="icon">🍰</span>
                <span class="label">Manage Menu</span>
            </a>

            <a href="orders.php" class="menu-card">
                <span class="icon">📦</span>
                <span class="label">Orders</span>
            </a>

            <a href="users.php" class="menu-card">
                <span class="icon">👥</span>
                <span class="label">Users</span>
            </a>

            <a href="messages.php" class="menu-card">
                <span class="icon">💬</span>
                <span class="label">Messages</span>
            </a>
        </div>

        <a href="../auth/logout.php" class="logout-btn">Logout</a>
    </div>

</body>
</html>