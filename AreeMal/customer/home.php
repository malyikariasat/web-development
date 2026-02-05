<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | AreeMal</title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=Inter:wght@400;500;600&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --primary-gold: #D4AF37; --dark-bg: #1a1a1a; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
            min-height: 100vh;
            color: #fff;
        }

        /* HEADER STYLE */
        .header {
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(20px);
            padding: 15px 40px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(212,175,55,0.2);
        }

        .logo-small { width: 45px; height: 45px; border-radius: 50%; border: 2px solid var(--primary-gold); object-fit: cover; }
        .brand-header { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--primary-gold); font-weight: 700; margin-left: 10px; }
        
        .logout-link { color: #aaa; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .logout-link:hover { color: #fff; }

        /* DASHBOARD CONTENT */
        .container { max-width: 900px; width: 90%; margin: 60px auto; text-align: center; }

        .welcome-text {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            background: linear-gradient(135deg, #FFD700, #D4AF37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            animation: fadeIn 1s ease-out;
        }

        .subtitle { color: rgba(255,255,255,0.7); margin-bottom: 50px; font-size: 1.2rem; }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
        }

        .dash-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            padding: 35px 20px;
            border-radius: 24px;
            border: 1px solid rgba(212,175,55,0.2);
            text-decoration: none;
            color: #fff;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }

        .dash-card:hover {
            transform: translateY(-10px);
            background: rgba(212,175,55,0.1);
            border-color: var(--primary-gold);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }

        .card-icon { font-size: 42px; margin-bottom: 15px; display: block; }
        .card-title { font-weight: 600; font-size: 1.1rem; }
        .card-desc { font-size: 0.85rem; color: #aaa; margin-top: 5px; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <header class="header">
        <div style="display: flex; align-items: center;">
            <img src="../assets/images/logo.jpeg" alt="Logo" class="logo-small">
            <span class="brand-header">AreeMal</span>
        </div>
        <a href="../auth/logout.php" class="logout-link">Logout</a>
    </header>

    <div class="container">
        <h1 class="welcome-text">Welcome, <?php echo $_SESSION['name']; ?></h1>
        <p class="subtitle">What would you like to do today?</p>

        <div class="dashboard-grid">
            <a href="menu.php" class="dash-card">
                <span class="card-icon">🍔</span>
                <span class="card-title">Order Food</span>
                <p class="card-desc">Browse our delicious menu</p>
            </a>
            
            <a href="view_cart.php" class="dash-card">
                <span class="card-icon">🛒</span>
                <span class="card-title">My Cart</span>
                <p class="card-desc">Check your items</p>
            </a>

            <a href="history.php" class="dash-card">
                <span class="card-icon">📜</span>
                <span class="card-title">Order History</span>
                <p class="card-desc">Track past orders</p>
            </a>
        </div>
    </div>

    <script src="../assets/cursor.js"></script>
</body>
</html>